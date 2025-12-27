<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Auth Controller
 * Handle login, logout, register, forgot password
 * Tidak extend MY_Controller karena tidak butuh authentication
 */
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
    }

    /**
     * Halaman login
     * @return void
     */
    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('email')) {
            redirect('dashboard');
        }

        // Set validation rules
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            // Validasi gagal, tampilkan form login
            $data['title'] = 'Login';
            $this->load->view('templates/auth_header', $data);
            $this->load->view('auth/login');
            $this->load->view('templates/auth_footer');
        } else {
            // Validasi sukses, proses login
            $this->_login();
        }
    }

    /**
     * Proses login
     * @return void
     */
    private function _login()
    {
        $email = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE);

        // Cari user by email
        $user = $this->db->get_where('user', ['email' => $email])->row_array();

        if ($user) {
            // User ditemukan, cek password
            if (password_verify($password, $user['password'])) {
                // Password benar, cek apakah akun aktif
                if ($user['is_active'] == 1) {
                    // Set session
                    $session_data = [
                        'email' => $user['email'],
                        'role_id' => $user['role_id']
                    ];
                    $this->session->set_userdata($session_data);

                    // Redirect berdasarkan role
                    redirect('dashboard');
                } else {
                    // Akun tidak aktif
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">Akun belum diaktivasi!</div>');
                    redirect('auth');
                }
            } else {
                // Password salah
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Password salah!</div>');
                redirect('auth');
            }
        } else {
            // User tidak ditemukan
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Email tidak terdaftar!</div>');
            redirect('auth');
        }
    }

    /**
     * Halaman register
     * @return void
     */
    public function register()
    {
        if ($this->session->userdata('email')) {
            redirect('user');
        }

        $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[user.email]', [
            'is_unique' => 'This email has already registered!'
        ]);
        $this->form_validation->set_rules('password1', 'Password', 'required|trim|min_length[5]|matches[password2]', [
            'mathes' => 'Password dont match',
            'min_length' => 'Password too short!'
        ]);
        $this->form_validation->set_rules('password2', 'Password', 'required|trim|matches[password1]');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Form Register';
            $this->load->view('templates/auth_header', $data);
            $this->load->view('auth/register');
            $this->load->view('templates/auth_footer');
        } else {
            $email = $this->input->post('email', true);
            $data = [
                'name'          => htmlspecialchars($this->input->post('name', true)),
                'email'         => htmlspecialchars($this->input->post('email', true)),
                'image'         => 'default.jpg',
                'password'      => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
                'role_id'       => 2,
                'is_active'     => 0,
                'created_at'    => date('Y-m-d H:i:s')
            ];

            // Siapkan Token
            $token = base64_encode(random_bytes(32));
            $user_token = [
                'email'         => $email,
                'token'         => $token,
                'created_at'    => date('Y-m-d H:i:s')
            ];

            $this->db->trans_start();
            $this->db->insert('user', $data);
            $this->db->insert('user_token', $user_token);
            $this->db->trans_complete();

            $this->_sendEmail($email, $token);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Congratulation! your account has been created. Please activate your account!</div>');
            redirect('auth');
        }
    }

    private function _sendEmail($email, $token)
    {
        $this->load->library('mailer');

        $link = base_url(
            'auth/verify?email=' . urlencode($email) .
                '&token=' . urlencode($token)
        );

        $body = "
            <h3>Verifikasi Email</h3>
            <p>Klik link beriut untuk aktivasi akun:</p>
            <a href='{$link}'> Aktivasi Akun </a>
            ";

        if (!$this->mailer->send($email, 'Verifikasi Akun', $body)) {
            log_message('error', 'Email gagal dikirim ke ' . $email);
        }
    }


    public function verify()
    {
        $email = $this->input->get('email', true);
        $token = $this->input->get('token', true);

        $user = $this->db->get_where('user', [
            'email' => $email
        ])->row_array();

        if (!$user) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger" role="alert">Email tidak terdaftar.</div>',
            );
            redirect('auth');
            return;
        }

        $user_token = $this->db->get_where('user_token', [
            'email' => $email,
            'token' => $token,
        ])->row_array();

        if (!$user_token) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger" role="alert">Token tidak valid.</div>',
            );
            redirect('auth');
            return;
        }

        // Check expried (24 Jam)
        if (time() - strtotime($user_token['created_at']) > 86400) {
            $this->db->delete('user', ['email' => $email]);
            $this->db->delete('user_token', ['email' => $email]);

            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger" role="alert">Token expired. Silakan daftar ulang.</div>',
            );
            redirect('auth');
            return;
        }

        // Aktivasi Akun
        $this->db->update(
            'user',
            ['is_active' => 1],
            ['email' => $email]
        );
        // $this->db->set();
        // $this->db->where();

        $this->db->delete('user_token', ['email' => $email]);
        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success" role=alert>
            Akun berhasil diaktivasi, silakan login.
        </div>'
        );

        redirect('auth');
        // if ($user) {
        //     $user_token = $this->db->get_where('user_token', ['token' => $token])->row_array();

        //     if ($user_token) {
        //         if (time() - $user_token['created_at'] < (60 * 60 * 24)) {
        //             $this->db->set('is_active', 1);
        //             $this->db->where('email', $email);
        //             $this->db->update('user');

        //             $this->db->delete('user_token', ['email' => $email]);

        //             $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">' . $email . ' has been activated! Please login.</div>');
        //             redirect('auth');
        //         } else {
        //             $this->db->delete('user', ['email' => $email]);
        //             $this->db->delete('user_token', ['email' => $email]);

        //             $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Account activation failed! Token expired.</div>');
        //             redirect('auth');
        //         }
        //     } else {
        //         $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Account activation failed! Wrong token.</div>');
        //         redirect('auth');
        //     }
        // } else {
        //     $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Account activation failed! Wrong email.</div>');
        //     redirect('auth');
        // }
    }

    /**
     * Logout
     * @return void
     */
    public function logout()
    {
        // Hapus session
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role_id');

        $this->session->set_flashdata('message', '<div class="alert alert-success">Berhasil logout!</div>');
        redirect('auth');
    }

    /**
     * Halaman blocked (akses ditolak)
     * @return void
     */
    public function blocked()
    {
        $data['title'] = 'Access Denied';
        $data['user'] = get_user_data();

        $this->load->view('auth/blocked', $data);
    }

    public function forgotPassword()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Forgot Password';
            $this->load->view('templates/auth_header', $data);
            $this->load->view('auth/forgot-password');
            $this->load->view('templates/auth_footer');
        } else {
            $email = $this->input->post('email');
            $user = $this->db->get_where('user', ['email' => $email, 'is_active' => 1])->row_array();

            if ($user) {
                $token = base64_encode(random_bytes(32));
                $user_token = [
                    'email' => $email,
                    'token' => $token,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $this->db->insert('user_token', $user_token);
                $this->_sendEmail($email, $token, 'forgot');

                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Please check your email to reset your password!</div>');
                redirect('auth/forgotpassword');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email is not registered or activated!</div>');
                redirect('auth/forgotpassword');
            }
        }
    }

    public function resetPassword()
    {
        $email = $this->input->get('email');
        $token = $this->input->get('token');

        $user = $this->db->get_where('user', ['email' => $email])->row_array();

        if ($user) {
            $user_token = $this->db->get_where('user_token', ['token' => $token])->row_array();

            if ($user_token) {
                $this->session->set_userdata('reset_email', $email);
                $this->changePassword();
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Reset password failed! Wrong token.</div>');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Reset password failed! Wrong email.</div>');
            redirect('auth');
        }
    }

    public function changePassword()
    {
        if (!$this->session->userdata('reset_email')) {
            redirect('auth');
        }

        $this->form_validation->set_rules('password1', 'Password', 'trim|required|min_length[3]|matches[password2]');
        $this->form_validation->set_rules('password2', 'Repeat Password', 'trim|required|min_length[3]|matches[password1]');

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Change Password';
            $this->load->view('templates/auth_header', $data);
            $this->load->view('auth/change-password');
            $this->load->view('templates/auth_footer');
        } else {
            $password = password_hash($this->input->post('password1'), PASSWORD_DEFAULT);
            $email = $this->session->userdata('reset_email');

            $this->db->set('password', $password);
            $this->db->where('email', $email);
            $this->db->update('user');

            $this->session->unset_userdata('reset_email');

            $this->db->delete('user_token', ['email' => $email]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Password has been changed! Please login.</div>');
            redirect('auth');
        }
    }
}

// class Auth extends CI_Controller
// {
//     public function __construct()
//     {
//         parent::__construct();
//         $this->load->library('email', 'form_validation');
//     }

//     public function index()
//     {
//         if ($this->session->userdata('email')) {
//             redirect('user');
//         }

//         $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
//         $this->form_validation->set_rules('password', 'Password', 'required|trim');

//         if ($this->form_validation->run() == FALSE) {
//             $data['title'] = 'Login Page';
//             $this->load->view('templates/auth_header', $data);
//             $this->load->view('auth/login');
//             $this->load->view('templates/auth_footer');
//         } else {
//             // Validation Success
//             $this->_login();
//         }
//     }

//     private function _login()
//     {
//         $email      = $this->input->post('email');
//         $password   = $this->input->post('password');

//         $user = $this->db->get_where('user', ['email' => $email])->row_array();

//         // Jika usernya ada
//         if ($user) {
//             // Jika usernya aktif
//             if ($user['is_active'] == 1) {
//                 // cek password
//                 if (password_verify($password, $user['password'])) {
//                     $data = [
//                         'email'     => $user['email'],
//                         'role_id'   => $user['role_id']
//                     ];
//                     $this->session->set_userdata($data);
//                     if ($user['role_id'] == 1) {
//                         redirect('admin');
//                     } else {
//                         redirect('user');
//                     }
//                 } else {
//                     $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Wrong password!</div>');
//                     redirect('auth');
//                 }
//             } else {
//                 $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">This email has not been activated!</div>');
//                 redirect('auth');
//             }
//         } else {
//             $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email is not registered!</div>');
//             redirect('auth');
//         }
//     }

//     public function register()
//     {
//         if ($this->session->userdata('email')) {
//             redirect('user');
//         }

//         $this->form_validation->set_rules('name', 'Name', 'required|trim');
//         $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[user.email]', [
//             'is_unique' => 'This email has already registered!'
//         ]);
//         $this->form_validation->set_rules('password1', 'Password', 'required|trim|min_length[5]|matches[password2]', [
//             'mathes' => 'Password dont match',
//             'min_length' => 'Password too short!'
//         ]);
//         $this->form_validation->set_rules('password2', 'Password', 'required|trim|matches[password1]');

//         if ($this->form_validation->run() == false) {
//             $data['title'] = 'Form User Register';
//             $this->load->view('templates/auth_header', $data);
//             $this->load->view('auth/register');
//             $this->load->view('templates/auth_footer');
//         } else {
//             $email = $this->input->post('email', true);
//             $data = [
//                 'name'          => htmlspecialchars($this->input->post('name', true)),
//                 'email'         => htmlspecialchars($this->input->post('email')),
//                 'image'         => 'default.jpg',
//                 'password'      => password_hash($this->input->post('password1'), PASSWORD_DEFAULT),
//                 'role_id'       => 1,
//                 'is_active'     => 0,
//                 'created_at'    => date('d-M-Y H:i:s')
//             ];

//             // Siapkan Token
//             $token = base64_encode(random_bytes(32));
//             $user_token = [
//                 'email'         => $email,
//                 'token'         => $token,
//                 'created_at'    => time()
//             ];

//             $this->db->insert('user', $data);
//             $this->db->insert('user_token', $user_token);

//             $this->_sendEmail($email, $token, 'verify');

//             $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Congratulation! your account has been created. Please activate your account!</div>');
//             redirect('auth');
//         }
//     }

//     public function _sendEmail($email, $token, $type)
//     {
//         $config = [
//             'protocol'      => 'smtp',
//             'smtp_host'     => 'ssl://smtp.googlemail.com',
//             'smtp_port'     => 465,
//             'smtp_user'     => 'nizaaralwi@gmail.com',
//             'smtp_pass'     => 'gwbksoqvsulnvnid',
//             'mailtype'      => 'html',
//             'charset'       => 'utf-8',
//             'newline'       => "\r\n",
//             'crlf'          => "\r\n",
//             'smtp_timeout'  => 10
//         ];

//         $this->email->initialize($config);
//         $this->email->clear(TRUE);

//         $this->email->from('nizaaralwi@gmail.com', 'Sistem Login Awingg Company');
//         // $this->_sendEmail($email, $token, 'verify');
//         $this->email->to($email);

//         if ($type == 'verify') {
//             $this->email->subject('Account Verification');
//             $this->email->message('Click this link to verify you account : <a href="' . base_url() . 'auth/verify?email=' . $this->input->post('email') . '&token=' . urlencode($token) . '">Activate</a>');
//         } else if ($type == 'forgot') {
//             $this->email->subject('Reset Password');
//             $this->email->message('Click this link to reset your password : <a href="' . base_url() . 'auth/resetpassword?email=' . $this->input->post('email') . '&token=' . urlencode($token) . '">Reset Password</a>');
//         }

//         if ($this->email->send()) {
//             return true;
//         } else {
//             echo $this->email->print_debugger();
//             die;
//         }
//     }

//     public function verify()
//     {
//         $email = $this->input->get('email');
//         $token = $this->input->get('token');

//         $user = $this->db->get_where('user', ['email' => $email])->row_array();
//         if ($user) {
//             $user_token = $this->db->get_where('user_token', ['token' => $token])->row_array();

//             if ($user_token) {
//                 if (time() - $user_token['created_at'] < (60 * 60 * 24)) {
//                     $this->db->set('is_active', 1);
//                     $this->db->where('email', $email);
//                     $this->db->update('user');

//                     $this->db->delete('user_token', ['email' => $email]);

//                     $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">' . $email . ' has been activated! Please login.</div>');
//                     redirect('auth');
//                 } else {
//                     $this->db->delete('user', ['email' => $email]);
//                     $this->db->delete('user_token', ['email' => $email]);

//                     $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Account activation failed! Token expired.</div>');
//                     redirect('auth');
//                 }
//             } else {
//                 $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Account activation failed! Wrong token.</div>');
//                 redirect('auth');
//             }
//         } else {
//             $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Account activation failed! Wrong email.</div>');
//             redirect('auth');
//         }
//     }

//     public function logout()
//     {
//         $this->session->unset_userdata('email');
//         $this->session->unset_userdata('role_id');
//         $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">You have been looged out!</div>');
//         redirect('auth');
//     }

//     public function blocked()
//     {
//         $this->load->view('auth/blocked');
//     }

//     public function forgotPassword()
//     {
//         $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');

//         if ($this->form_validation->run() == false) {
//             $data['title'] = 'Forgot Password';
//             $this->load->view('templates/auth_header', $data);
//             $this->load->view('auth/forgot-password');
//             $this->load->view('templates/auth_footer');
//         } else {
//             $email = $this->input->post('email');
//             $user = $this->db->get_where('user', ['email' => $email, 'is_active' => 1])->row_array();

//             if ($user) {
//                 $token = base64_encode(random_bytes(32));
//                 $user_token = [
//                     'email' => $email,
//                     'token' => $token,
//                     'created_at' => date('Y-m-d H:i:s')
//                 ];

//                 $this->db->insert('user_token', $user_token);
//                 $this->_sendEmail($email, $token, 'forgot');

//                 $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Please check your email to reset your password!</div>');
//                 redirect('auth/forgotpassword');
//             } else {
//                 $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email is not registered or activated!</div>');
//                 redirect('auth/forgotpassword');
//             }
//         }
//     }

//     public function resetPassword()
//     {
//         $email = $this->input->get('email');
//         $token = $this->input->get('token');

//         $user = $this->db->get_where('user', ['email' => $email])->row_array();

//         if ($user) {
//             $user_token = $this->db->get_where('user_token', ['token' => $token])->row_array();

//             if ($user_token) {
//                 $this->session->set_userdata('reset_email', $email);
//                 $this->changePassword();
//             } else {
//                 $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Reset password failed! Wrong token.</div>');
//                 redirect('auth');
//             }
//         } else {
//             $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Reset password failed! Wrong email.</div>');
//             redirect('auth');
//         }
//     }

//     public function changePassword()
//     {
//         if (!$this->session->userdata('reset_email')) {
//             redirect('auth');
//         }

//         $this->form_validation->set_rules('password1', 'Password', 'trim|required|min_length[3]|matches[password2]');
//         $this->form_validation->set_rules('password2', 'Repeat Password', 'trim|required|min_length[3]|matches[password1]');

//         if ($this->form_validation->run() == false) {
//             $data['title'] = 'Change Password';
//             $this->load->view('templates/auth_header', $data);
//             $this->load->view('auth/change-password');
//             $this->load->view('templates/auth_footer');
//         } else {
//             $password = password_hash($this->input->post('password1'), PASSWORD_DEFAULT);
//             $email = $this->session->userdata('reset_email');

//             $this->db->set('password', $password);
//             $this->db->where('email', $email);
//             $this->db->update('user');

//             $this->session->unset_userdata('reset_email');

//             $this->db->delete('user_token', ['email' => $email]);

//             $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Password has been changed! Please login.</div>');
//             redirect('auth');
//         }
//     }
// }
