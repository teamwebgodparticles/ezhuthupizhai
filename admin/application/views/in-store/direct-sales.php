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
        </div>
        <div class="text-center mb-4">
            <div class="row align-items-center justify-content-center">
                <div class="col-md-3">
                    <div class="card shadow-sm border rounded-4 w-100 order-card">
                        <div class="card-body text-white d-flex flex-column justify-content-center">
                            <button type="button" class="btn btn-lg flex-fill rounded-1 border-0 text-white" id="btnCustomer">Customer</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border rounded-4 w-100 order-card">
                        <div class="card-body text-white d-flex flex-column justify-content-center">
                            <button type="button" class="btn btn-lg flex-fill rounded-1 text-white" id="btnVendor">Vendor</button>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" id="invoiceFor" value="customer">
        </div>
        <div class="container-fluid" id="invoiceFormContainer" style="display: none;">
            <div class="card shadow-none">
                <div class="card-body">
                    <form id="invoiceForm" class="row">
                        <div class="col-6 col-md-6 border-end">
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <h5 class="mb-3">Invoice Details</h5>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label for="invoiceDate" class="form-label">Invoice Date</label>
                                            <input type="date" class="form-control" id="invoiceDate" value="<?= date('Y-m-d'); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="invoiceNumber" class="form-label">Invoice Number</label>
                                            <input type="text" class="form-control" id="invoiceNumber" value="<?= $next_invoice_number; ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mb-4">
                                    <h5 class="mb-3">Recipient Details</h5>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label for="invoiceForDisplay" class="form-label">Invoice For</label>
                                            <input type="text" class="form-control" id="invoiceForDisplay" value="Customer" readonly>
                                            <input type="hidden" id="invoiceFor" value="customer">
                                        </div>

                                        <div class="col-md-6">
                                            <label for="phoneNumber" class="form-label">Phone Number</label>
                                            <input type="tel" class="form-control" id="phoneNumber" placeholder="Enter phone number" list="recipient-suggestions">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="customerName" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="customerName" placeholder="Name" list="recipient-suggestions">
                                            <datalist id="recipient-suggestions"></datalist>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="customerEmail" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="customerEmail">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="billingAddress1" class="form-label">Billing Address</label>
                                            <input type="text" class="form-control" id="billingAddress1" placeholder="Address Line 1">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="billingAddress2" class="form-label invisible">Address 2</label>
                                            <input type="text" class="form-control" id="billingAddress2" placeholder="Address Line 2">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="city" class="form-label">City</label>
                                            <input type="text" class="form-control" id="city">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="state" class="form-label">State</label>
                                            <input type="text" class="form-control" id="state">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="pincode" class="form-label">Pincode</label>
                                            <input type="text" class="form-control" id="pincode">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-6">
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <h5 class="mb-3">Payment Details</h5>
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label for="paymentStatus" class="form-label">Payment Status</label>
                                            <select class="form-select" id="paymentStatus">
                                                <option selected disabled>Select</option>
                                                <option>Paid</option>
                                                <option>Unpaid</option>
                                                <option>Partially Paid</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="paymentMode" class="form-label">Payment Mode</label>
                                            <select class="form-select" id="paymentMode">
                                                <option selected disabled>Select</option>
                                                <option>UPI</option>
                                                <option>Cash</option>
                                                <option>Razorpay(Website order)</option>
                                                <option>Account Transfered</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mb-4 pb-4">
                                    <h5 class="mb-3">Invoice Items</h5>
                                    <div id="invoice-items-container">
                                        <div class="row g-3 mb-3 invoice-item-row">
                                            <div class="col-md-3">
                                                <label for="item-0" class="form-label">Book</label>
                                                <select class="form-select item-select" id="item-0" data-index="0">
                                                    <option selected disabled>Select a book</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="price-0" class="form-label">Price</label>
                                                <input type="number" step="0.01" class="form-control item-price" id="price-0" value="0.00" readonly>
                                            </div>
                                            <div class="col-md-3">
                                                <label for="quantity-0" class="form-label">Quantity</label>
                                                <input type="number" class="form-control item-quantity" id="quantity-0" value="1" min="1">
                                            </div>
                                            <div class="col-md-3 d-flex align-items-center">
                                                <div style="flex-grow: 1;">
                                                    <label for="total-0" class="form-label">Total</label>
                                                    <input type="text" class="form-control item-total" id="total-0" value="0.00" readonly>
                                                </div>
                                                <button type="button" class="btn btn-success btn-sm ms-2" id="addItemBtn" style="align-self: flex-end; margin-bottom: 3px;">&#43;</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="row g-3 justify-content-end">
                                        <div class="col-md-4">
                                            <label for="deliveryCharge" class="form-label">Delivery Charge</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₹</span>
                                                <input type="number" step="0.01" class="form-control" id="deliveryCharge" value="0.00">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="flatDiscount" class="form-label">Flat Discount</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₹</span>
                                                <input type="number" step="0.01" class="form-control" id="flatDiscount" value="0.00">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="discount" class="form-label">Discount Percentage</label>
                                            <div class="input-group">
                                                <input type="number" step="0.01" class="form-control" id="discount" value="0.00">
                                                <span class="input-group-text">%</span>
                                            </div>
                                        </div>
                                        <div class="col-md-12 text-end">
                                            <table class="table table-sm text-end">
                                                <tbody>
                                                    <tr>
                                                        <td>**Total Amount:**</td>
                                                        <td id="totalAmount">₹ 0.00</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-secondary">Discount:</td>
                                                        <td id="discountAmount" class="text-danger">₹ 0.00</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Delivery Charge:</td>
                                                        <td id="deliveryChargeAmount" class="text-primary">₹ 0.00</td>
                                                    </tr>
                                                    <tr class="table-light">
                                                        <td>**Sub Total:**</td>
                                                        <td id="subTotal" class="text-success">**₹ 0.00**</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-4 text-end">
                                        <button type="submit" class="btn btn-success">Generate Invoice</button>
                                    </div>
                                </div>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="snackbox"></div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const btnCustomer = document.getElementById("btnCustomer");
        const btnVendor = document.getElementById("btnVendor");
        const invoiceForInput = document.getElementById("invoiceFor");
        const invoiceForDisplay = document.getElementById("invoiceForDisplay");
        const formContainer = document.getElementById("invoiceFormContainer");
        const discountField = document.getElementById("discount");


        function selectRecipient(type) {
            // Show the form container
            formContainer.style.display = 'block';

            if (type === 'customer') {
                btnCustomer.classList.add("active");
                btnVendor.classList.remove("active");
                invoiceForDisplay.value = "Customer";
                invoiceForInput.value = "customer";
                discountField.value = (0).toFixed(2); // shows 0.00
            } else {
                btnVendor.classList.add("active");
                btnCustomer.classList.remove("active");
                invoiceForDisplay.value = "Vendor";
                invoiceForInput.value = "vendor";
                discountField.value = (30).toFixed(2); // shows 0.00
            }
        }

        btnCustomer.addEventListener("click", () => selectRecipient('customer'));
        btnVendor.addEventListener("click", () => selectRecipient('vendor'));
    });
</script>