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
                        <a href="<?= base_url(); ?>customers">
                            User's
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="javascript:;">
                            <?= $title; ?>
                        </a>
                    </li>
                </ol>
            </nav>
        </div>
        <h4 class="mb-4 text-primary fs-5 fw-bold">Customer Profile: <span class="text-secondary"><?= $user->first_name . ' ' . $user->last_name; ?></span></h4>
        <div class="container-fluid p-0">
            <div class="card shadow-lg border-0">
                <div class="card-body p-0">
                    <ul class="nav nav-pills nav-pills-primary p-3 border-bottom" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active rounded-pill px-4 me-2" id="general-tab" data-bs-toggle="tab" href="#general" role="tab" aria-controls="general" aria-selected="true">
                                <i class="fa-solid fa-user me-1"></i> General
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-4 me-2" id="history-tab" data-bs-toggle="tab" href="#history" role="tab" aria-controls="history" aria-selected="false">
                                <i class="fa-solid fa-basket-shopping me-1"></i> Order History (<?= !empty($orders) ? count($orders) : 0; ?>)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-4" id="address-tab" data-bs-toggle="tab" href="#address" role="tab" aria-controls="address" aria-selected="false">
                                <i class="fa-solid fa-map-location-dot me-1"></i> Addresses
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content p-4" id="myTabContent">
                        <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
                            <div class="row">
                                <div class="col-md-6 col-lg-6">
                                    <div class="card shadow-sm h-100 border-start border border-primary">
                                        <div class="card-body">
                                            <h5 class="card-title text-primary fw-bold mb-3"><i class="fa-solid fa-info-circle me-2"></i> Account Details</h5>
                                            <dl class="row mb-0">
                                                <dt class="col-sm-5 text-truncate">Full Name:</dt>
                                                <dd class="col-sm-7 text-truncate"><?= $user->first_name . ' ' . $user->last_name; ?></dd>

                                                <dt class="col-sm-5 text-truncate">Email:</dt>
                                                <dd class="col-sm-7 text-truncate"><a href="mailto:<?= $user->email; ?>"><?= $user->email; ?></a></dd>

                                                <dt class="col-sm-5 text-truncate">Phone:</dt>
                                                <dd class="col-sm-7 text-truncate"><?= $user->phone; ?></dd>

                                                <dt class="col-sm-5 text-truncate">Member Since:</dt>
                                                <dd class="col-sm-7 text-truncate"><?= date('F j, Y', strtotime($user->created_at)); ?></dd>
                                            </dl>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="card shadow-sm h-100 border-start border border-success">
                                        <div class="card-body">
                                            <h5 class="card-title text-success fw-bold mb-3"><i class="fa-solid fa-chart-line me-2"></i> Status & Activity</h5>
                                            <p class="mb-1">
                                                <strong>Account Status:</strong>
                                                <span class="badge bg-<?= $user->status === 'active' ? 'success' : 'danger'; ?>">
                                                    <?= ucfirst($user->status); ?>
                                                </span>
                                            </p>
                                            <p class="mb-3"><strong>Orders Placed:</strong> <span class="badge bg-secondary"><?= !empty($orders) ? count($orders) : 0; ?></span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="address" role="tabpanel" aria-labelledby="address-tab">
                            <h5 class="mb-4 text-secondary">
                                <i class="fa-solid fa-location-dot text-primary me-1"></i>
                                Stored Shipping & Billing Addresses
                            </h5>
                            <?php if (!empty($user->addresses)) : ?>
                                <div class="row">
                                    <?php foreach ($user->addresses as $address) : ?>
                                        <div class="col-md-6 mb-4">
                                            <div class="card shadow-sm h-100 border border-info">
                                                <div class="card-body">
                                                    <h6 class="card-title text-secondary fw-bold mb-3">
                                                        <i class="fa-solid fa-tag me-1"></i>
                                                        <?= ucfirst($address->address_type); ?> Address
                                                    </h6>
                                                    <ul class="list-group list-group-flush fs-6">
                                                        <li class="list-group-item"><strong>Recipient:</strong> <?= $address->first_name . ' ' . $address->last_name; ?></li>
                                                        <li class="list-group-item"><strong>Address Line 1:</strong> <?= $address->address1; ?></li>
                                                        <?php if (!empty($address->address2)) : ?>
                                                            <li class="list-group-item"><strong>Address Line 2:</strong> <?= $address->address2; ?></li>
                                                        <?php endif; ?>
                                                        <li class="list-group-item"><strong>City/State:</strong> <?= $address->city . ', ' . $address->state; ?></li>
                                                        <li class="list-group-item"><strong>Zip/Country:</strong> <?= $address->zip_code . ' (' . $address->country . ')'; ?></li>
                                                        <li class="list-group-item"><strong>Contact:</strong> <?= $address->phone; ?> / <?= $address->email; ?></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <p class="alert alert-warning">No addresses found for this user.</p>
                            <?php endif; ?>
                        </div>
                        <div class="tab-pane fade" id="history" role="tabpanel" aria-labelledby="history-tab">
                            <h5 class="mb-4 text-secondary">
                                <i class="fa-solid fa-receipt text-primary me-1"></i>
                                Detailed Order History
                            </h5>
                            <?php if (!empty($orders)) : ?>
                                <div class="accordion" id="ordersAccordion">
                                    <?php foreach ($orders as $key => $order) : ?>
                                        <?php
                                        $status_class = match ($order->status) {
                                            'Delivered', 'RTO Delivered' => 'success',
                                            'Cancelled', 'Delivery Failed' => 'danger',
                                            'Confirmed', 'In Transit', 'Shipped' => 'info',
                                            default => 'warning',
                                        };
                                        ?>
                                        <div class="accordion-item shadow-sm mb-2">
                                            <h2 class="accordion-header" id="heading<?= $key; ?>">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $key; ?>" aria-expanded="false" aria-controls="collapse<?= $key; ?>">
                                                    <div class="d-flex justify-content-between w-100 pe-3">
                                                        <span class="fw-bold me-3">Order #<?= $order->id; ?></span>
                                                        <span class="me-3 text-muted small"><?= date('F j, Y', strtotime($order->created_at)); ?></span>
                                                        <span class="fw-bold text-success me-3">Total: &#8377; <?= number_format($order->final_total, 2); ?></span>
                                                        <span class="badge bg-<?= $status_class; ?>"><?= ucfirst($order->status); ?></span>
                                                    </div>
                                                </button>
                                            </h2>
                                            <div id="collapse<?= $key; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $key; ?>" data-bs-parent="#ordersAccordion">
                                                <div class="accordion-body bg-light-subtle">
                                                    <div class="row">
                                                        <div class="col-lg-6 mb-3">
                                                            <h6><i class="fa-solid fa-money-check-dollar me-1"></i> Financial Summary</h6>
                                                            <ul class="list-group list-group-flush fs-6">
                                                                <li class="list-group-item d-flex justify-content-between"><strong>Payment Method:</strong> <span><?= $order->payment_method; ?></span></li>
                                                                <li class="list-group-item d-flex justify-content-between"><strong>Subtotal:</strong> <span>&#8377; <?= number_format($order->subtotal, 2); ?></span></li>
                                                                <li class="list-group-item d-flex justify-content-between"><strong>Coupon Discount:</strong> <span>&#8377; <?= number_format($order->coupon_discount, 2); ?></span></li>
                                                                <li class="list-group-item d-flex justify-content-between"><strong>Shipping Charge:</strong> <span>&#8377; <?= number_format($order->delivery_charge, 2); ?></span></li>
                                                                <li class="list-group-item d-flex justify-content-between fw-bold text-primary"><strong>FINAL TOTAL:</strong> <span>&#8377; <?= number_format($order->final_total, 2); ?></span></li>
                                                            </ul>
                                                        </div>
                                                        <div class="col-lg-6 mb-3">
                                                            <h6 class="fs-6"><i class="fa-solid fa-truck me-1"></i> Shipping Address</h6>
                                                            <address class="fs-6 border p-3 bg-white rounded shadow-sm">
                                                                <strong><?= $order->first_name . ' ' . $order->last_name; ?></strong><br>
                                                                <?= $order->address1; ?><br>
                                                                <?php if (!empty($order->address2)) : ?><?= $order->address2; ?><br><?php endif; ?>
                                                            <?= $order->city . ', ' . $order->state . ' - ' . $order->zip_code; ?><br>
                                                            <?= $order->country; ?><br>
                                                            <abbr title="Phone">Phone:</abbr> <?= $order->phone; ?>
                                                            </address>
                                                        </div>
                                                    </div>
                                                    <hr class="my-3">
                                                    <h6><i class="fa-solid fa-boxes-stacked me-1"></i> Ordered Items</h6>
                                                    <div class="table-responsive">
                                                        <table class="table align-middle mb-0">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Product Name</th>
                                                                    <th class="text-center">Qty</th>
                                                                    <th class="text-end">Price at Order</th>
                                                                    <th class="text-end">Total</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($order->items as $item) : ?>
                                                                    <tr>
                                                                        <td><?= $item->product_name; ?></td>
                                                                        <td class="text-center"><?= $item->quantity; ?></td>
                                                                        <td class="text-end">&#8377; <?= number_format($item->price_at_order, 2); ?></td>
                                                                        <td class="text-end fw-bold">&#8377; <?= number_format($item->total, 2); ?></td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else : ?>
                                <p class="alert alert-info">No order history found for this user.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>