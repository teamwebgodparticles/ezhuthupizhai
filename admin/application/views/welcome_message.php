<html lang="en">

<head>
	<title>EP Admin Dashboard</title>
	<link rel="icon" href="<?= base_url(); ?>admin/assets/images/favicon.ico" type="image/png" />
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="<?= base_url(); ?>assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet" />
	<link href="<?= base_url(); ?>assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
	<link href="<?= base_url(); ?>assets/plugins/metismenu/css/metisMenu.min.css" rel="stylesheet" />
	<link href="<?= base_url(); ?>assets/plugins/datatable/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
	<link href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.css" rel="stylesheet" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
	<link rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
	<link href="<?= base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="<?= base_url(); ?>assets/css/bootstrap-extended.css" rel="stylesheet">
	<link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
	<link href="<?= base_url(); ?>assets/css/custom.css" rel="stylesheet">
	<link href="<?= base_url(); ?>assets/css/icons.css" rel="stylesheet">
	<link href="<?= base_url(); ?>assets/css/dark-theme.css" rel="stylesheet" />
	<link href="<?= base_url(); ?>assets/css/semi-dark.css" rel="stylesheet" />
	<link href="<?= base_url(); ?>assets/css/header-colors.css" rel="stylesheet" />
	<link
		href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,200..800;1,6..72,200..800&display=swap"
		rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
</head>

<body class="" style="background-image: url(https://www.oruteasapdalama.com/assets/images/pattern.png);">
	<div class="wrapper">
		<?php $this->load->view($viewpage); ?>
		<div class="overlay nav-toggle-icon"></div>
	</div>

	<script src="<?= base_url(); ?>assets/js/jquery.min.js"></script>
	<script src="<?= base_url(); ?>assets/plugins/simplebar/js/simplebar.min.js"></script>
	<script src="<?= base_url(); ?>assets/plugins/metismenu/js/metisMenu.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/bootstrap.bundle.min.js"></script>
	<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
	<script src="<?= base_url(); ?>assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script src="<?= base_url(); ?>assets/plugins/select2/js/select2-custom.js"></script>
	<script src="<?= base_url(); ?>assets/plugins/datatable/js/jquery.dataTables.min.js"></script>
	<script src="<?= base_url(); ?>assets/plugins/datatable/js/dataTables.bootstrap5.min.js"></script>
	<script src="<?= base_url(); ?>assets/js/table-datatable.js"></script>
	<script src="<?= base_url(); ?>assets/js/index.js"></script>
	<script src="<?= base_url(); ?>assets/js/main.js"></script>

	<script>
		var baseUrl = "<?= base_url(); ?>";
		var appBaseUrl = "<?= base_url(); ?>";
		var addVendorUrl = "<?= site_url("dashboard/add_vendor"); ?>";
		var updateStockUrl = "<?= site_url("dashboard/update_stock_ajax"); ?>";
		var checkVendorExistsUrl = "<?= site_url("dashboard/check_vendor_exists"); ?>";
	</script>
	<script src="<?= base_url('assets/js/vendor-management.js'); ?>" defer></script>
	<script src="<?= base_url('assets/js/invoice-management.js'); ?>"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/js/all.min.js"></script>

	<script>
		let table;
		$(document).ready(function() {
			const $statusFilter = $('#orderStatusFilter');
			const $fromDate = $('#fromDate');
			const $toDate = $('#toDate');
			const statusFilterVal = () => $statusFilter.val() ? $statusFilter.val().trim() : '';
			table = $('#example2').DataTable({
				destroy: true,
				paging: true,
				ordering: false,
				searching: true,
				info: true,
				order: [
					[0, 'desc']
				]
			});
			$.fn.dataTable.ext.search = [];

			function parseCreatedDateFromCellText(text) {
				if (!text) return null;
				const m = text.match(/[A-Za-z]{3}\s[A-Za-z]{3}\s\d{1,2},/);
				if (!m) return null;
				const dateStr = m[0] + ' ' + new Date().getFullYear();
				const d = new Date(dateStr);
				d.setHours(0, 0, 0, 0);
				return d;
			}

			function formatDateToYYYYMMDD(date) {
				const year = date.getFullYear();
				const month = String(date.getMonth() + 1).padStart(2, '0');
				const day = String(date.getDate()).padStart(2, '0');
				return `${year}-${month}-${day}`;
			}

			$.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
				if (settings.nTable.id !== 'example2') return true;
				const wantedStatus = statusFilterVal();
				const fromVal = $fromDate.val();
				const toVal = $toDate.val();

				let fromDate = fromVal ? new Date(fromVal) : null;
				let toDate = toVal ? new Date(toVal) : null;
				if (fromDate) {
					fromDate.setHours(0, 0, 0, 0);
				}
				if (toDate) {
					toDate.setHours(0, 0, 0, 0);
				}
				const rowNode = settings.aoData[dataIndex] && settings.aoData[dataIndex].nTr;
				let statusText = '';
				let createdOnText = '';

				if (rowNode) {
					const statusButton = rowNode.querySelector('td:nth-child(7) .dropdown-toggle');
					statusText = statusButton ? statusButton.textContent.trim() : (rowNode.querySelector('td:nth-child(7)')?.textContent.trim().split('\n')[0].trim() || '');
					const cell5 = rowNode.querySelector('td:nth-child(5)');
					createdOnText = cell5 ? cell5.textContent.trim() : '';
				} else {
					statusText = (data[6] || '').toString().trim().split('\n')[0].trim();
					createdOnText = (data[4] || '').toString().trim();
				}

				let statusOK = true;
				if (wantedStatus && statusText !== wantedStatus) {
					statusOK = false;
				}

				let dateOK = true;
				if (fromDate || toDate) {
					const rowDate = parseCreatedDateFromCellText(createdOnText);

					if (!rowDate) {
						dateOK = false;
					} else {
						if (fromDate && rowDate < fromDate) dateOK = false;
						if (toDate) {
							const toDateExclusiveBoundary = new Date(toDate.getTime());
							toDateExclusiveBoundary.setDate(toDateExclusiveBoundary.getDate() + 1);
							if (rowDate >= toDateExclusiveBoundary) dateOK = false;
						}
					}
				}

				return statusOK && dateOK;
			});

			function applyFilters() {
				table.draw();
				setTimeout(updateSummaryCards, 10);
			}
			$statusFilter.on('change', applyFilters);
			$fromDate.on('change', applyFilters);
			$toDate.on('change', applyFilters);
			window.quickFilter = function(type) {
				const today = new Date();
				today.setHours(0, 0, 0, 0);
				let from;
				if (type === 'today') {
					from = new Date(today);
				} else if (type === 'last7') {
					from = new Date(today);
					from.setDate(from.getDate() - 6);
				} else if (type === 'last30') {
					from = new Date(today);
					from.setDate(from.getDate() - 29);
				} else {
					from = null;
				}
				if (from) {
					$fromDate.val(formatDateToYYYYMMDD(from));
					$toDate.val(formatDateToYYYYMMDD(today));
				} else {
					$fromDate.val('');
					$toDate.val('');
				}
				applyFilters();
			};

			function updateSummaryCards() {
				const filteredRows = table.rows({
					search: 'applied',
					filter: 'applied'
				}).nodes();
				let total = 0,
					delivered = 0,
					inTransit = 0,
					processing = 0,
					totalSales = 0;

				$(filteredRows).each(function() {
					total++;
					const $row = $(this);
					const amountCell = $row.find('td:nth-child(6)');
					if (amountCell.length) {
						const rawText = amountCell.text().replace(/[₹,]/g, '').trim();
						const amount = parseFloat(rawText) || 0;
						totalSales += amount;
					}
					const statusBtn = $row.find('td:nth-child(7) .dropdown-toggle');
					const status = statusBtn.length ? statusBtn.text().trim() : '';

					if (status === 'Delivered' || status === 'RTO Delivered') {
						delivered++;
					} else if ([
							'Shipped',
							'In Transit',
							'Out For Delivery',
							'Out For Pickup',
							'Pickup Scheduled',
							'RTO Initiated',
							'RTO In Transit',
							'RTO Out For Delivery'
						].includes(status)) {
						inTransit++;
					} else if ([
							'Processing',
							'Confirmed',
							'On Hold'
						].includes(status)) {
						processing++;
					}
				});
				let formattedSales;
				if (totalSales >= 100000) {
					formattedSales = '₹' + (totalSales / 100000).toFixed(2) + ' L';
				} else if (totalSales >= 1000) {
					formattedSales = '₹' + (totalSales / 1000).toFixed(2) + ' K';
				} else {
					formattedSales = '₹' + totalSales.toFixed(2);
				}
				const $vals = $('.order-card .card-value-field');
				if ($vals.length >= 5) {
					$vals.eq(0).text(total); // Total Orders
					$vals.eq(1).text(delivered); // Delivered
					$vals.eq(2).text(inTransit); // In Transit
					$vals.eq(3).text(processing); // Processing
					$vals.eq(4).text(formattedSales); // 💰 Total Sales
				}
			}
			applyFilters();
		});
	</script>
</body>

</html>