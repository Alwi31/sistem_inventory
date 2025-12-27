<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon">
            <i class="fa-solid fa-fw fa-cubes rotate-n-15"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Admin Inventory</div>
    </a>


    <!-- Divider -->
    <hr class="sidebar-divider">

    <?php if (!empty($menu)): ?>
        <?php foreach ($menu as $index => $menus): ?>
            <?php if (!empty($menus['submenu'])): ?>

                <?php if ($index > 0): ?>
                    <hr class="sidebar-divider my-2">
                <?php endif; ?>

                <!-- Heading -->
                <div class="sidebar-heading">
                    <?= strtoupper($menus['menu']); ?>
                </div>

                <?php foreach ($menus['submenu'] as $sm): ?>

                    <?php if ($sm['title'] === 'Laporan'): ?>
                        <!-- Collapse Laporan -->
                        <li class="nav-item">
                            <a class="nav-link collapsed" href="#" data-toggle="collapse"
                                data-target="#collapseLaporan" aria-expanded="true" aria-controls="collapseLaporan">
                                <i class="<?= $sm['icon']; ?>"></i>
                                <span><?= $sm['title']; ?></span>
                            </a>
                            <div id="collapseLaporan" class="collapse" data-parent="#accordionSidebar">
                                <div class="bg-white py-2 collapse-inner rounded">
                                    <h6 class="collapse-header">Jenis Laporan:</h6>
                                    <a class="collapse-item" href="<?= base_url('laporan/stok'); ?>">Laporan Stok</a>
                                    <a class="collapse-item" href="<?= base_url('laporan/transaksi'); ?>">Laporan Transaksi</a>
                                    <a class="collapse-item" href="<?= base_url('laporan/chart'); ?>">Chart</a>
                                </div>
                            </div>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link py-2" href="<?= base_url($sm['url']); ?>">
                                <i class="<?= $sm['icon']; ?>"></i>
                                <span><?= $sm['title']; ?></span>
                            </a>
                        </li>
                    <?php endif; ?>

                <?php endforeach; ?>


            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <hr class="sidebar-divider mt-3">

    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('auth/logout'); ?>">
            <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->