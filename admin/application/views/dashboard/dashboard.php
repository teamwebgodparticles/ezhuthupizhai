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
                </ol>
            </nav>
        </div>
        <?php
        // Determine the time of day for the greeting
        $hour = date('H');
        if ($hour < 12) {
            $greeting = "Good morning";
        } elseif ($hour < 18) {
            $greeting = "Good afternoon";
        } else {
            $greeting = "Good evening";
        }
        ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="welcome-banner p-4 rounded-3 text-white order-card" style="background-color: #4A90E2; background-image: linear-gradient(135deg, #4A90E2 0%, #3B7CDA 100%);">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h3 class="fw-bold mb-0"><?= $greeting ?>, <?= htmlspecialchars($company_name) ?>!</h3>
                            <p class="mb-0 fs-6"><?= date('D, M j') ?></p>
                        </div>
                    </div>

                    <div class="row mt-4 align-items-center bg-white rounded-3 p-3 shadow-sm text-black">
                        <div class="col-2 border-end pe-4">
                            <p class="text-secondary mb-1 fw-bold">Today Order Value</p>
                            <h2 class="mb-0 fw-bold text-success">₹<?= number_format((float)$today_total_order_value, 2) ?></h2>
                        </div>
                        <div class="col-10 d-flex flex-column justify-content-center ps-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fa-solid fa-circle-dot me-2 text-primary"></i>
                                <div>
                                    <p class="mb-0 fs-5 fw-bold">
                                        <?= date('M j', strtotime($yesterday_date)) ?> Order Value : ₹<?= number_format((float)$yesterday_total_sales_value, 2) ?>
                                    </p>
                                    <p class="text-secondary mb-0">
                                        Website Orders: <strong><?= $yesterday_website_orders_count ?></strong>, In-Store/Vendor Orders: <strong><?= $yesterday_instore_invoices_count ?></strong>
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-circle-check me-2 text-success"></i>
                                <p class="mb-0 fs-6 text-secondary">
                                    <span class="fw-medium">
                                        ₹<?= number_format((float)$day_before_yesterday_total_sales_value, 2) ?>
                                    </span>
                                    Total sales on <?= date('M j', strtotime($day_before_yesterday_date)) ?> from both websites, in-store, and dealer channels
                                    <strong>Total Orders:<?= $dby_website_orders_count + $dby_instore_invoices_count ?></strong>
                                    &bull; <a href="<?= base_url(); ?>orders" class="text-red">View all orders &rarr;</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="row">
            <div class="col">
                <div class="card radius-10 order-card">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2">
                            <div>
                                <p class="mb-0 fs-6 text-white">Total Combined Revenue</p>
                            </div>
                            <div class="ms-auto widget-icon-small bg-white text-black bg-black">
                                <ion-icon name="wallet-outline"></ion-icon>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <div>
                                <h4 class="mb-0 text-white">₹<?= number_format((float)$combined_total_revenue, 2) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 order-card">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2">
                            <div>
                                <p class="mb-0 fs-6 text-white">Current Month Total Revenue</p>
                            </div>
                            <div class="ms-auto widget-icon-small bg-white text-black bg-black">
                                <ion-icon name="trending-up-outline"></ion-icon>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <div>
                                <h4 class="mb-0 text-white">₹<?= number_format((float)$combined_current_month_revenue, 2) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 order-card">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2">
                            <div>
                                <p class="mb-0 fs-6 text-white">Current Week Total Revenue</p>
                            </div>
                            <div class="ms-auto widget-icon-small bg-white text-black bg-black">
                                <ion-icon name="trending-up-outline"></ion-icon>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <div>
                                <h4 class="mb-0 text-white">₹<?= number_format((float)$combined_current_week_revenue, 2) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <h5 class="mt-4">Website Sales</h5>
        <hr>
        <div class="row row-cols-1 row-cols-lg-2 row-cols-xxl-3">
            <div class="col">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2">
                            <div>
                                <p class="mb-0 fs-6">Total Website Revenue</p>
                            </div>
                            <div class="ms-auto widget-icon-small text-white bg-gradient-purple">
                                <ion-icon name="wallet-outline"></ion-icon>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <div>
                                <h4 class="mb-0">₹<?= number_format((float)$total_website_revenue, 2) ?></h4>
                            </div>
                            <div class="ms-auto">+6.32%</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2">
                            <div>
                                <p class="mb-0 fs-6">Current Month Website Sales</p>
                            </div>
                            <div class="ms-auto widget-icon-small text-white bg-gradient-info">
                                <ion-icon name="trending-up-outline"></ion-icon>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <div>
                                <h4 class="mb-0">₹<?= number_format((float)$current_month_website_revenue, 2) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2">
                            <div>
                                <p class="mb-0 fs-6">Current Week Website Sales</p>
                            </div>
                            <div class="ms-auto widget-icon-small text-white bg-gradient-success">
                                <ion-icon name="trending-up-outline"></ion-icon>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <div>
                                <h4 class="mb-0">₹<?= number_format((float)$current_week_website_revenue, 2) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <h5 class="mt-4">In-Store Sales</h5>
        <hr>
        <div class="row row-cols-1 row-cols-lg-2 row-cols-xxl-3">
            <div class="col">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2">
                            <div>
                                <p class="mb-0 fs-6">Total In-Store Revenue</p>
                            </div>
                            <div class="ms-auto widget-icon-small text-white bg-gradient-purple">
                                <ion-icon name="wallet-outline"></ion-icon>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <div>
                                <h4 class="mb-0">₹<?= number_format((float)$total_instore_revenue, 2) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2">
                            <div>
                                <p class="mb-0 fs-6">Current Month In-Store Sales</p>
                            </div>
                            <div class="ms-auto widget-icon-small text-white bg-gradient-info">
                                <ion-icon name="trending-up-outline"></ion-icon>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <div>
                                <h4 class="mb-0">₹<?= number_format((float)$current_month_instore_revenue, 2) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10">
                    <div class="card-body">
                        <div class="d-flex align-items-start gap-2">
                            <div>
                                <p class="mb-0 fs-6">Current Week In-Store Sales</p>
                            </div>
                            <div class="ms-auto widget-icon-small text-white bg-gradient-success">
                                <ion-icon name="trending-up-outline"></ion-icon>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mt-3">
                            <div>
                                <h4 class="mb-0">₹<?= number_format((float)$current_week_instore_revenue, 2) ?></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-6">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <h6 class="mb-0">Daily Revenue</h6>
                        <div id="dailyRevenueChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <h6 class="mb-0">Invoice Status Breakdown</h6>
                        <div id="invoiceStatusChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <h6 class="mb-0">Top 10 Selling Products</h6>
                        <div id="topProductsChart"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <div class="col-12">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-3">Daily Sales Data</h6>
                        </div>
                        <div class="table-responsive ">
                            <table id="websiteSalesTable" class="table align-middle mb-0 w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Total Orders</th>
                                        <th>Total Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($daily_sales)): ?>
                                        <?php foreach ($daily_sales as $row): ?>
                                            <tr>
                                                <td><?= date('M d, Y', strtotime($row['sales_date'])); ?></td>
                                                <td><?= $row['daily_orders']; ?></td>
                                                <td>₹<?= number_format((float)$row['daily_revenue'], 2); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center">No sales data available.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-3">Dealer Sales data</h6>
                        </div>
                        <div class="table-responsive">
                            <table id="vendorSalesTable" class="table align-middle mb-0 w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Dealer Name</th>
                                        <th>Total Invoices</th>
                                        <th>Total Revenue</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vendor_daily_sales as $row): ?>
                                        <tr>
                                            <td><?= date('M d, Y', strtotime($row['sales_date'])); ?></td>
                                            <td><?= $row['customer_name']; ?></td>
                                            <td><?= $row['daily_invoices']; ?></td>
                                            <td>₹<?= number_format($row['daily_revenue'], 2); ?></td>
                                            <td><?= $row['payment_status']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card radius-10 w-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-3">Daily Sales Data</h6>
                        </div>
                        <div class="table-responsive">
                            <table id="directSalesTable" class="table align-middle mb-0 w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Total Invoices</th>
                                        <th>Total Revenue</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($direct_daily_sales as $row): ?>
                                        <tr>
                                            <td><?= date('M d, Y', strtotime($row['sales_date'])); ?></td>
                                            <td><?= $row['daily_invoices']; ?></td>
                                            <td>₹<?= number_format($row['daily_revenue'], 2); ?></td>
                                            <td><?= $row['payment_status']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>