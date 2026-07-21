<?php $this->load->view('dashboard/sidemenu'); ?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0 align-items-center border bg-light text-white p-2 rounded">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url(); ?>dashboard">
                            <i class="fa-solid fa-house"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="javascript:;">
                            eCommerce
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="javascript:;">
                            <?= $title; ?>
                        </a>
                    </li>
                </ol>
            </nav>
            <div class="ms-auto">
                <a href="<?= base_url(); ?>direct-sales" class="btn btn-primary">New Invoice</a>
            </div>
        </div>
        <div class="container-fluid">
            <div class="card border-0 shadow-sm mb-4 rounded-4">
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary small mb-1">Order Status</label>
                            <select id="orderStatusFilter" class="form-select">
                                <option value="">-- Filter by Status --</option>
                                <?php
                                $statuses = [
                                    'Processing',
                                    'Confirmed',
                                    'Pickup Scheduled',
                                    'Shipped',
                                    'In Transit',
                                    'Out For Delivery',
                                    'Out For Pickup',
                                    'Delivered',
                                    'RTO Initiated',
                                    'RTO In Transit',
                                    'RTO Out For Delivery',
                                    'RTO Delivered',
                                    'Cancelled',
                                    'On Hold',
                                    'Delivery Failed'
                                ];
                                foreach ($statuses as $status) {
                                    echo "<option value=\"$status\">$status</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-secondary small mb-1">From Date</label>
                            <input type="date" id="fromDate" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-secondary small mb-1">To Date</label>
                            <input type="date" id="toDate" class="form-control">
                        </div>
                    </div>
                    <div class="mt-3 d-flex flex-wrap gap-2">
                        <button class="btn btn-sm btn-light border" onclick="quickFilter('today')">Today</button>
                        <button class="btn btn-sm btn-light border" onclick="quickFilter('last7')">Last 7 Days</button>
                        <button class="btn btn-sm btn-light border" onclick="quickFilter('last30')">Last 30 Days</button>
                    </div>
                </div>
            </div>
            <?php
            $total_orders = count($orders);
            $delivered_orders = 0;
            $in_transit_orders = 0;
            $processing_orders = 0;
            $total_sales = 0;
            foreach ($orders as $order) {
                $total_sales += isset($order->final_total) ? (float)$order->final_total : 0;

                if (isset($order->status)) {
                    switch (strtolower($order->status)) {
                        case 'delivered':
                        case 'completed':
                            $delivered_orders++;
                            break;
                        case 'in transit':
                            $in_transit_orders++;
                            break;
                        case 'processing':
                            $processing_orders++;
                            break;
                    }
                }
            }
            if ($total_sales >= 1000) {
                if ($total_sales >= 100000) {
                    $formatted_sales = '₹' . number_format($total_sales / 100000, 2) . ' L';
                } else {
                    $formatted_sales = '₹' . number_format($total_sales / 1000, 2) . ' K';
                }
            } else {
                $formatted_sales = '₹' . number_format($total_sales, 2);
            }
            $summary_cards = [
                ['label' => 'Total Orders', 'value' => $total_orders, 'desc' => 'All filtered orders'],
                ['label' => 'Completed Orders', 'value' => $delivered_orders, 'desc' => 'Successfully Delivered'],
                ['label' => 'In Transit', 'value' => $in_transit_orders, 'desc' => 'Currently in shipment'],
                ['label' => 'Processing', 'value' => $processing_orders, 'desc' => 'Awaiting shipment/pickup'],
                ['label' => 'Total Sales', 'value' => $formatted_sales, 'desc' => 'Total value of all sales'],
            ];
            ?>
            <div class="row g-3 mb-4 justify-content-center">
                <?php foreach ($summary_cards as $card): ?>
                    <div class="col-md-2 d-flex">
                        <div class="card shadow-sm border rounded-4 w-100 order-card">
                            <div class="card-body text-white d-flex flex-column justify-content-center">
                                <p class="small mb-1"><?= $card['label']; ?></p>
                                <h4 class="fw-bold mb-1 card-value-field"><?= $card['value']; ?></h4>
                                <p class="small mb-0"><?= $card['desc']; ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="card shadow">
                <div class="card-body rounded">
                    <div class="table-responsive">
                        <table id="example2" class="table align-middle mb-0 w-100">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 12%;">Order ID</th>
                                    <th style="width: 10%;">Payment ID</th>
                                    <th style="width: 20%;">Customer</th>
                                    <th style="width: 18%;">Cnotact</th>
                                    <th style="width: 18%;">Created On</th>
                                    <th style="width: 12%;">Amount</th>
                                    <th style="width: 15%;">Order Status</th>
                                    <th style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($orders) : ?>
                                    <?php foreach ($orders as $order) : ?>
                                        <tr>
                                            <td>#<?= $order->invoice_id; ?></td>
                                            <td>
                                                <?php
                                                if ($order->payment_method === 'Cash on Delivery') {
                                                    echo 'COD';
                                                } else {
                                                    echo $order->razorpay_payment_id ? $order->razorpay_payment_id : 'N/A';
                                                }
                                                ?>
                                            </td>
                                            <td class="text-truncate" style="max-width: 80px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                <?= $order->first_name . ' ' . $order->last_name; ?>
                                            </td>
                                            <td>
                                                <p class="text-truncate mb-1" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                    <i class="fa-solid fa-envelope text-black-50 me-1"></i><?= $order->email; ?>
                                                </p>
                                                <p class="mb-1">
                                                    <i class="fa-solid fa-phone-volume text-black-50 me-1"></i> <?= $order->phone; ?>
                                                </p>
                                            </td>
                                            <td>
                                                <?= date('D M j,', strtotime($order->created_at)); ?><br>
                                                <?= date('g:i a', strtotime($order->created_at)); ?>
                                            </td>
                                            <td>&#8377; <?= number_format($order->final_total, 2); ?></td>
                                            <td>
                                                <div class="dropdown">
                                                    <?php
                                                    // ... status badge logic ...
                                                    $badge_class = 'bg-light-secondary text-secondary';
                                                    switch ($order->status) {
                                                        case 'Processing':
                                                            $badge_class = 'bg-light-primary text-primary';
                                                            break;
                                                        case 'Confirmed':
                                                            $badge_class = 'bg-light-info text-info';
                                                            break;
                                                        case 'Pickup Scheduled':
                                                            $badge_class = 'bg-light-warning text-warning';
                                                            break;
                                                        case 'Shipped':
                                                            $badge_class = 'bg-light-secondary text-secondary';
                                                            break;
                                                        case 'In Transit':
                                                            $badge_class = 'bg-light-info text-info';
                                                            break;
                                                        case 'Out For Delivery':
                                                            $badge_class = 'bg-light-pink text-pink';
                                                            break;
                                                        case 'Out For Pickup':
                                                            $badge_class = 'bg-light-teal text-teal';
                                                            break;
                                                        case 'Delivered':
                                                            $badge_class = 'bg-light-success text-success';
                                                            break;
                                                        case 'RTO Initiated':
                                                            $badge_class = 'bg-light-warning text-warning';
                                                            break;
                                                        case 'RTO In Transit':
                                                            $badge_class = 'bg-light-info text-info';
                                                            break;
                                                        case 'RTO Out For Delivery':
                                                            $badge_class = 'bg-light-pink text-pink';
                                                            break;
                                                        case 'RTO Delivered':
                                                            $badge_class = 'bg-light-success text-success';
                                                            break;
                                                        case 'Cancelled':
                                                            $badge_class = 'bg-light-danger text-danger';
                                                            break;
                                                        case 'On Hold':
                                                            $badge_class = 'bg-light-secondary text-secondary';
                                                            break;
                                                        case 'Delivery Failed':
                                                            $badge_class = 'bg-light-danger text-danger';
                                                            break;
                                                    }
                                                    ?>
                                                    <button class="btn <?= $badge_class; ?> dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <?= $order->status; ?>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <?php
                                                        $statuses = [
                                                            'Processing',
                                                            'Confirmed',
                                                            'Pickup Scheduled',
                                                            'Shipped',
                                                            'In Transit',
                                                            'Out For Delivery',
                                                            'Out For Pickup',
                                                            'Delivered',
                                                            'RTO Initiated',
                                                            'RTO In Transit',
                                                            'RTO Out For Delivery',
                                                            'RTO Delivered',
                                                            'Cancelled',
                                                            'On Hold',
                                                            'Delivery Failed'
                                                        ];
                                                        foreach ($statuses as $status) {
                                                            echo '<li><a class="dropdown-item" href="javascript:void(0)" onclick="updateOrderStatus(' . $order->id . ', \'' . $status . '\')">' . $status . '</a></li>';
                                                        }
                                                        ?>
                                                    </ul>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-center d-flex justify-content-start align-items-center gap-2">
                                                    <a href="<?= base_url('ecommerce/invoice/' . $order->id); ?>" data-bs-toggle="tooltip" data-bs-placement="top" title="View Invoice">
                                                        <i class="fa-solid fa-eye text-black-50 fs-6"></i>
                                                    </a>
                                                    <a href="<?= base_url('view-shipping_label/' . $order->id); ?>" target="_blank" data-bs-toggle="tooltip" data-bs-placement="top" title="View Shipping Label">
                                                        <i class="fa-solid fa-receipt text-black-50 fs-6"></i>
                                                    </a>
                                                    <a href="<?= base_url('shipping-label/' . $order->id); ?>" data-bs-toggle="tooltip" data-bs-placement="top" title="Download Shipping Label">
                                                        <i class="fa-solid fa-download text-black-50 fs-6"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No orders found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function updateOrderStatus(orderId, newStatus) {
        if (!confirm('Are you sure you want to change the order status to ' + newStatus + '?')) {
            return;
        }

        const url = "<?= base_url('dashboard/update_order_status'); ?>";
        fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    order_id: orderId,
                    order_status: newStatus
                }),
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(error => {
                        throw new Error(error.message || 'Something went wrong.');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    console.log(data.message);
                    // Reload is a simple way to refresh data after an update
                    window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('AJAX Error:', error);
                alert('An error occurred during the update: ' + error.message);
            });
    }
</script>