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
            <div class="card shadow">
                <div class="card-body rounded">
                    <div class="table-responsive">
                        <table id="example2" class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Invoice Date</th>
                                    <th>Recipient Type</th>
                                    <th>Name</th>
                                    <th>Number</th>
                                    <th>Invoice Value</th>
                                    <th style="width:170px">Status</th>
                                    <th>Download and View</th>
                                    <th>Action</th>
                                    <th>Send Invoice</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($invoices as $item) : ?>
                                    <tr>
                                        <td><?= $item->invoice_number; ?></td>
                                        <td><?= $item->invoice_date; ?></td>
                                        <td><?= $item->recipient_type; ?></td>
                                        <td><?= $item->customer_name; ?></td>
                                        <td><?= $item->phone_number; ?></td>
                                        <td>&#8377; <?= $item->sub_total; ?></td>
                                        <td style="width:15%;" data-invoice-id="<?= $item->id; ?>">
                                            <div class="dropdown">
                                                <?php
                                                $badge_class = 'bg-light-secondary text-secondary';
                                                switch ($item->payment_status) {
                                                    case 'Paid':
                                                        $badge_class = 'bg-light-success text-success';
                                                        break;
                                                    case 'Unpaid':
                                                        $badge_class = 'bg-light-danger text-danger';
                                                        break;
                                                    case 'Partially Paid':
                                                        $badge_class = 'bg-light-warning text-warning';
                                                        break;
                                                    default:
                                                        $badge_class = 'bg-light-secondary text-secondary';
                                                        break;
                                                }
                                                ?>
                                                <button class="btn <?= $badge_class; ?> dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <?= ucwords(str_replace('_', ' ', $item->payment_status)); ?>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="updateInvoiceStatus(<?= $item->id; ?>, 'Unpaid')">Unpaid</a></li>
                                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="updateInvoiceStatus(<?= $item->id; ?>, 'Partially Paid')">Partially Paid</a></li>
                                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="updateInvoiceStatus(<?= $item->id; ?>, 'Paid')">Paid</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="">
                                            <div class="btn-group d-inline-flex">
                                                <a href="<?= base_url('dashboard/download_dealer_invoice/' . $item->id . '?action=download'); ?>" class="btn p-0 me-2">
                                                    <i class="fa-solid fa-download"></i>
                                                </a>

                                                <a href="<?= base_url('dashboard/download_dealer_invoice/' . $item->id); ?>" class="btn p-0 me-2" target="_blank">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                        <td class="">
                                            <a href="<?= base_url('invoice/edit/' . $item->id); ?>" class="btn p-0 me-2 text-primary">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>

                                            <a href="javascript:void(0);"
                                                onclick="deleteInvoice(this, <?= $item->id; ?>)"
                                                class="btn p-0 text-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <?php
                                            $is_sent = !empty($item->shiprocket_id);
                                            $btn_class = $is_sent ? 'btn-success' : 'btn-primary';
                                            $btn_text = $is_sent ? 'Shipped' : 'Dispatch';
                                            $btn_disabled = $is_sent ? 'disabled' : '';
                                            ?>
                                            <button
                                                class="btn <?= $btn_class; ?> send-to-shiprocket rounded btn-sm ps-2 pe-2"
                                                data-invoice-id="<?= $item->id ?>"
                                                <?= $btn_disabled; ?>>
                                                <?= $btn_text; ?>
                                            </button>
                                        </td>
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
<div id="snackbox"></div>

<script>
    function showSnackbox(message, type = 'success') {
        const snackbox = document.getElementById('snackbox');
        if (snackbox) {
            snackbox.textContent = message;
            snackbox.className = type + ' show';

            setTimeout(() => {
                snackbox.className = snackbox.className.replace(' show', '');
            }, 3000);
        }
    }

    function updateBadgeClass(button, newStatus) {
        let newClass = '';
        switch (newStatus) {
            case 'Paid':
                newClass = 'bg-light-success text-success';
                break;
            case 'Unpaid':
                newClass = 'bg-light-danger text-danger';
                break;
            case 'Partially Paid':
                newClass = 'bg-light-warning text-warning';
                break;
            default:
                newClass = 'bg-light-secondary text-secondary';
                break;
        }

        button.className = `btn ${newClass} dropdown-toggle`;
    }

    function updateInvoiceStatus(invoiceId, newStatus) {
        if (!confirm('Are you sure you want to change the invoice status to ' + newStatus + '?')) {
            return;
        }

        const url = "<?= base_url('dashboard/update_invoice_status'); ?>";
        fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    invoice_id: invoiceId,
                    payment_status: newStatus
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
                    const row = document.querySelector(`td[data-invoice-id="${invoiceId}"]`);
                    const button = row.querySelector('button');
                    button.textContent = newStatus.replace('_', ' ');
                    updateBadgeClass(button, newStatus);

                    showSnackbox(data.message, 'success');
                } else {
                    showSnackbox('Error: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('AJAX Error:', error);
                showSnackbox('An error occurred during the update: ' + error.message, 'error');
            });
    }

    document.querySelectorAll('.send-to-shiprocket').forEach(button => {
        button.addEventListener('click', function() {
            const invoiceId = this.dataset.invoiceId;
            fetch('<?= base_url("Dashboard/send_to_shiprocket") ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        invoice_id: invoiceId
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.textContent = "Sent";
                        this.disabled = true;
                        this.classList.remove('btn-primary');
                        this.classList.add('btn-success');
                        showSnackbox(data.message, 'success');
                    } else {
                        showSnackbox('Error: ' + data.message, 'error');
                    }
                })
                .catch(err => {
                    console.error('Fetch Error:', err);
                    showSnackbox('Error: ' + err.message, 'error');
                });
        });
    });

    function deleteInvoice(button, invoiceId) {
        if (!confirm('Are you sure you want to delete this invoice?')) {
            return;
        }

        fetch('<?= base_url("invoice/delete") ?>/' + invoiceId, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.text())
            .then(response => {
                if (response === 'success') {

                    const row = $(button).closest('tr');
                    table.row(row).remove().draw();

                    showSnackbox('Invoice deleted successfully.', 'success');
                } else {
                    showSnackbox('Error deleting invoice.', 'error');
                }
            })
            .catch(err => {
                console.error('Delete Error:', err);
                showSnackbox('Error deleting invoice.', 'error');
            });
    }
</script>