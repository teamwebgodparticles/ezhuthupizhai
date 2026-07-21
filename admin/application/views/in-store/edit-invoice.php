<?php $this->load->view('dashboard/sidemenu'); ?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="container-fluid">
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
            <div class="card shadow-none">
                <div class="card-body">
                    <form id="invoiceForm" class="row">
                        <input type="hidden" id="invoiceId" value="<?= $invoice['id']; ?>">
                        <div class="col-md-6 border-end">
                            <h5>Invoice Details</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Invoice Date</label>
                                    <input type="date" id="invoiceDate" class="form-control"
                                        value="<?= $invoice['invoice_date']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Invoice Date</label>
                                    <input type="text" class="form-control"
                                        value="<?= $invoice['invoice_number']; ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Name</label>
                                    <input type="text" id="customerName" class="form-control"
                                        value="<?= $invoice['customer_name']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Phone</label>
                                    <input type="text" id="phoneNumber" class="form-control"
                                        value="<?= $invoice['phone_number']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Email</label>
                                    <input type="email" id="customerEmail" class="form-control"
                                        value="<?= $invoice['customer_email']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Billing Address 1</label>
                                    <input type="text" id="billingAddress1" class="form-control"
                                        value="<?= $invoice['billing_address1']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Billing Address 2</label>
                                    <input type="text" id="billingAddress2" class="form-control"
                                        value="<?= $invoice['billing_address2']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>City</label>
                                    <input type="text" id="city" class="form-control"
                                        value="<?= $invoice['city']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>State</label>
                                    <input type="text" id="state" class="form-control"
                                        value="<?= $invoice['state']; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Pincode</label>
                                    <input type="text" id="pincode" class="form-control"
                                        value="<?= $invoice['pincode']; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5>Payment Details</h5>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label>Payment Status</label>
                                    <select id="paymentStatus" class="form-select">
                                        <option <?= $invoice['payment_status'] == 'Paid' ? 'selected' : ''; ?>>Paid</option>
                                        <option <?= $invoice['payment_status'] == 'Unpaid' ? 'selected' : ''; ?>>Unpaid</option>
                                        <option <?= $invoice['payment_status'] == 'Partially Paid' ? 'selected' : ''; ?>>Partially Paid</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label>Payment Mode</label>
                                    <select id="paymentMode" class="form-select">
                                        <option <?= $invoice['payment_mode'] == 'UPI' ? 'selected' : ''; ?>>UPI</option>
                                        <option <?= $invoice['payment_mode'] == 'Cash' ? 'selected' : ''; ?>>Cash</option>
                                        <option <?= $invoice['payment_mode'] == 'Razorpay(Website order)' ? 'selected' : ''; ?>>Razorpay(Website order)</option>
                                        <option <?= $invoice['payment_mode'] == 'Account Transfered' ? 'selected' : ''; ?>>Account Transfered</option>
                                    </select>

                                </div>
                            </div>
                            <h5>Invoice Items</h5>
                            <div id="invoice-items-container"></div>
                            <button type="button" id="addItemBtn"
                                class="btn btn-secondary btn-sm mb-3">
                                + Add Item
                            </button>
                            <hr>
                            <div class="row">
                                <div class="col-md-4">
                                    <label>Delivery Charge</label>
                                    <input type="number" id="deliveryCharge" class="form-control"
                                        value="<?= $invoice['delivery_charge']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label>Flat Discount</label>
                                    <input type="number" id="flatDiscount" class="form-control"
                                        value="<?= $invoice['flat_discount']; ?>">
                                </div>
                                <div class="col-md-4">
                                    <label>Discount %</label>
                                    <input type="number" id="discountPercent" class="form-control"
                                        value="<?= $invoice['discount_percentage']; ?>">
                                </div>
                            </div>
                            <hr>
                            <div class="text-end">
                                <p>Total: <strong id="totalAmount">₹0.00</strong></p>
                                <p>Discount: <strong id="discountAmount">₹0.00</strong></p>
                                <p>Delivery Charge: <strong><?= $invoice['delivery_charge']; ?></strong></p>
                                <p>Sub Total: <strong id="subTotal">₹0.00</strong></p>
                            </div>
                            <div class="text-end mt-3">
                                <button type="submit" class="btn btn-success">
                                    Update Invoice
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const products = <?= json_encode($products); ?>;
    const invoice = <?= json_encode($invoice); ?>;

    function createItemRow(item = null) {
        const container = document.getElementById('invoice-items-container');

        const options = products.map(p =>
            `<option value="${p.id}" ${item && item.product_id == p.id ? 'selected' : ''}>
            ${p.title}
        </option>`
        ).join('');

        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 invoice-item-row';
        row.innerHTML = `
        <div class="col-md-4">
            <select class="form-select item-select">${options}</select>
        </div>
        <div class="col-md-3">
            <input type="number" class="form-control item-price"
                   value="${item ? item.price : 0}" readonly>
        </div>
        <div class="col-md-3">
            <input type="number" class="form-control item-quantity"
                   value="${item ? item.quantity : 1}">
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger removeRow">X</button>
        </div>
    `;
        container.appendChild(row);
    }

    function recalcTotals() {
        let total = 0;

        document.querySelectorAll('.invoice-item-row').forEach(row => {
            const price = parseFloat(row.querySelector('.item-price').value) || 0;
            const qty = parseFloat(row.querySelector('.item-quantity').value) || 0;
            total += price * qty;
        });

        const delivery = parseFloat(document.getElementById('deliveryCharge').value) || 0;
        const flat = parseFloat(document.getElementById('flatDiscount').value) || 0;
        const percent = parseFloat(document.getElementById('discountPercent').value) || 0;

        const percentAmount = total * (percent / 100);
        const discountTotal = flat + percentAmount;
        const subTotal = total - discountTotal + delivery;

        document.getElementById('totalAmount').innerText = '₹' + total.toFixed(2);
        document.getElementById('discountAmount').innerText = '₹' + discountTotal.toFixed(2);
        document.getElementById('subTotal').innerText = '₹' + subTotal.toFixed(2);
    }

    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('item-select')) {
            const row = e.target.closest('.invoice-item-row');
            const product = products.find(p => p.id == e.target.value);
            if (product && product.price !== undefined) {
                row.querySelector('.item-price').value = product.price || 0;
            }
            recalcTotals();
        }
    });

    document.addEventListener('input', recalcTotals);

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('removeRow')) {
            e.target.closest('.invoice-item-row').remove();
            recalcTotals();
        }
    });

    document.getElementById('addItemBtn').addEventListener('click', () => {
        createItemRow();
    });

    document.addEventListener('DOMContentLoaded', function() {
        if (invoice.items && invoice.items.length) {
            invoice.items.forEach(item => createItemRow(item));
        } else {
            createItemRow();
        }
        recalcTotals();
    });

    document.getElementById('invoiceForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const items = [];
        document.querySelectorAll('.invoice-item-row').forEach(row => {
            items.push({
                product_id: parseInt(row.querySelector('.item-select').value) || 0,
                price: parseFloat(row.querySelector('.item-price').value) || 0,
                quantity: parseInt(row.querySelector('.item-quantity').value) || 0,
                total: (parseFloat(row.querySelector('.item-price').value) || 0) *
                    (parseInt(row.querySelector('.item-quantity').value) || 0)
            });
        });
        const payload = {
            invoice_id: document.getElementById('invoiceId').value,
            invoice_date: document.getElementById('invoiceDate').value,
            customer_name: document.getElementById('customerName').value,
            phone_number: document.getElementById('phoneNumber').value,
            customer_email: document.getElementById('customerEmail').value,

            billing_address1: document.getElementById('billingAddress1').value,
            billing_address2: document.getElementById('billingAddress2').value,
            city: document.getElementById('city').value,
            state: document.getElementById('state').value,
            pincode: document.getElementById('pincode').value,

            payment_status: document.getElementById('paymentStatus').value,
            payment_mode: document.getElementById('paymentMode').value,

            delivery_charge: document.getElementById('deliveryCharge').value,
            flat_discount: document.getElementById('flatDiscount').value,
            discount_percentage: document.getElementById('discountPercent').value,
            discount_amount: document.getElementById('discountAmount').innerText.replace('₹', ''),

            total_amount: document.getElementById('totalAmount').innerText.replace('₹', ''),
            sub_total: document.getElementById('subTotal').innerText.replace('₹', ''),

            items: items
        };

        fetch('<?= base_url("invoice/update") ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) {
                    window.location.href = "<?= base_url('dashboard/invoice_list'); ?>";
                }
            });
    });
</script>