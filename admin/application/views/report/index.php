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
                            Item
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="javascript:;">
                            Date Wise Sales Report - 2026
                        </a>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-body rounded">
                            <div class="table-responsive">
                                <table id="example2" class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Details</th>
                                            <th>No of Sales</th>
                                            <th>Total Amount</th>
                                            <th>SC Paid</th>
                                            <th>Shiprocket Charges</th>
                                            <th>Net Total</th>
                                            <th>Payables</th>
                                            <th>razorpay settlements</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($report as $row): ?>
                                            <tr>
                                                <td><?= date('d-M', strtotime($row->report_date)); ?></td>
                                                <td><?= $row->details; ?></td>
                                                <td><?= $row->total_sales; ?></td>
                                                <td><?= number_format($row->total_amount, 2); ?></td>
                                                <td><?= number_format($row->shipping_paid, 2); ?></td>
                                                <td><?= number_format($row->actual_shipping_cost, 2); ?></td>
                                                <td><?= number_format($row->net_total, 2); ?></td>
                                                <td><?= !empty($row->payment_method) ? ucfirst(strtolower($row->payment_method)) : '-'; ?></td>
                                                <td><?= number_format($row->razorpay_payment, 2) ?></td>

                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-body rounded">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th colspan="5"
                                                style="text-align:center;
                                   background-color:green!important;
                                   color:white!important;
                                   ">
                                                Total Revenue (2026)
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Month</th>
                                            <th>Website Orders</th>
                                            <th>Direct Orders</th>
                                            <th>Vendor Orders</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($monthly_revenue)): ?>
                                            <?php foreach ($monthly_revenue as $row): ?>
                                                <tr>
                                                    <td><?= $row->month_name ?></td>
                                                    <td><?= number_format($row->website_orders, 2) ?></td>
                                                    <td><?= number_format($row->direct_orders, 2) ?></td>
                                                    <td><?= number_format($row->vendor_orders, 2) ?></td>
                                                    <td><strong><?= number_format($row->total_revenue, 2) ?></strong></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No data found</td>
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
    </div>
</div>