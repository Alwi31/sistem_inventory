document.addEventListener("DOMContentLoaded", function () {
	if (typeof Chart === "undefined") {
		console.error("Chart.js belum ke-load");
		return;
	}

	if (!window.chartTransaksi) {
		console.error("Data chartTransaksi tidak ada");
		return;
	}

	var ctx = document.getElementById("transaksiChart");
	if (!ctx) return;

	Chart.defaults.global.defaultFontFamily =
		'Nunito, -apple-system, system-ui, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';
	Chart.defaults.global.defaultFontColor = "#858796";

	new Chart(ctx, {
		type: "bar",
		data: {
			labels: window.chartTransaksi.bulan,
			datasets: [
				{
					label: "Total Transaksi",
					backgroundColor: "#4e73df",
					hoverBackgroundColor: "#2e59d9",
					borderColor: "#4e73df",
					data: window.chartTransaksi.total,
				},
			],
		},
		options: {
			maintainAspectRatio: false,
			layout: {
				padding: { left: 10, right: 25, top: 25, bottom: 0 },
			},
			scales: {
				xAxes: [
					{
						gridLines: { display: false, drawBorder: false },
						ticks: { maxTicksLimit: 6 },
					},
				],
				yAxes: [
					{
						ticks: { beginAtZero: true, maxTicksLimit: 5, padding: 10 },
						gridLines: {
							color: "rgb(234,236,244)",
							zeroLineColor: "rgb(234,236,244)",
							drawBorder: false,
							borderDash: [2],
							zeroLineBorderDash: [2],
						},
					},
				],
			},
			legend: { display: false },
		},
	});
});
