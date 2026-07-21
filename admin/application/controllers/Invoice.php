<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Invoice extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');

        if (!$this->session->userdata('logged_in')) {
            redirect('admin');
        }

        $this->load->model('admin/Invoice_model');
        $this->load->database();
    }

    public function edit($invoice_id)
    {
        $invoice = $this->Invoice_model->get_full_invoice_details($invoice_id);

        if (!$invoice) {
            show_404();
        }

        $data['products'] = $this->Invoice_model->get_all_products();
        $data['invoice'] = $invoice;
        $data['title'] = 'Edit Invoice';
        $data['viewpage'] = 'in-store/edit-invoice';

        $this->load->view('welcome_message', $data);
    }

    public function update()
    {
        $input = json_decode($this->input->raw_input_stream, true);

        if (!$input) {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            return;
        }

        $invoice_id = $input['invoice_id'];

        $invoice_data = [
            'invoice_date'        => $input['invoice_date'],
            'customer_name'       => $input['customer_name'],
            'phone_number'        => $input['phone_number'],
            'customer_email'      => $input['customer_email'],

            'billing_address1'    => $input['billing_address1'],
            'billing_address2'    => $input['billing_address2'],
            'city'                => $input['city'],
            'state'               => $input['state'],
            'pincode'             => $input['pincode'],

            'payment_status'      => $input['payment_status'],
            'payment_mode'        => $input['payment_mode'],

            'delivery_charge'     => $input['delivery_charge'],
            'flat_discount'       => $input['flat_discount'],
            'discount_percentage' => $input['discount_percentage'],
            'discount_amount'     => $input['discount_amount'],
            'sub_total'           => $input['sub_total'],
            'total_amount'        => $input['total_amount'],
        ];

        $items = $input['items'];

        $updated = $this->Invoice_model->update_full_invoice(
            $invoice_id,
            $invoice_data,
            $items
        );

        echo json_encode([
            'success' => $updated,
            'message' => $updated
                ? 'Invoice updated successfully.'
                : 'Failed to update invoice.'
        ]);
    }

    public function delete($invoice_id)
    {
        $deleted = $this->Invoice_model->delete_invoice($invoice_id);

        if ($this->input->is_ajax_request()) {
            echo $deleted ? 'success' : 'error';
            return;
        }

        redirect('dashboard/invoice_list');
    }
}
