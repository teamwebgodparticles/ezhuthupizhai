<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Payment_model extends CI_Model
{
    protected $table = 'razorpay_payments';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Create temporary Razorpay order record
     */
    public function create_order(array $data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        if ($this->db->insert($this->table, $data)) {
            if ($this->db->affected_rows() > 0) {
                return $this->db->insert_id();
            }
        }

        log_message(
            'error',
            'Payment create_order failed | ' .
                'Query: ' . $this->db->last_query() .
                ' | Error: ' . print_r($this->db->error(), true)
        );

        return false;
    }

    /**
     * Update payment safely by Razorpay Order ID
     * (used by verify API & webhook)
     */
    public function update_payment(string $razorpay_order_id, array $data): bool
    {
        if (empty($razorpay_order_id)) {
            log_message('error', 'update_payment called without razorpay_order_id');
            return false;
        }

        $data['updated_at'] = date('Y-m-d H:i:s');

        $this->db->where('razorpay_order_id', $razorpay_order_id);
        $result = $this->db->update($this->table, $data);

        if (!$result) {
            log_message(
                'error',
                'Payment update failed | ' .
                    'OrderID: ' . $razorpay_order_id .
                    ' | Query: ' . $this->db->last_query() .
                    ' | Error: ' . print_r($this->db->error(), true)
            );
        }

        return $result;
    }

    /**
     * Fetch payment by Razorpay Order ID
     */
    public function get_payment(string $razorpay_order_id): ?array
    {
        $query = $this->db
            ->limit(1)
            ->get_where($this->table, ['razorpay_order_id' => $razorpay_order_id]);

        return $query->num_rows() ? $query->row_array() : null;
    }

    /**
     * Idempotent check – prevents duplicate order creation
     */
    public function is_already_paid(string $razorpay_order_id): bool
    {
        $row = $this->db
            ->select('status, order_id')
            ->get_where($this->table, ['razorpay_order_id' => $razorpay_order_id])
            ->row();

        return ($row && $row->status === 'paid' && !empty($row->order_id));
    }

    /**
     * Update only Razorpay charges (Webhook safe)
     */
    public function update_charges(string $razorpay_order_id, array $payment): bool
    {
        $data = [
            'razorpay_payment_id'   => $payment['id'] ?? null,
            'status'                => 'paid',
            'razorpay_fee'          => ($payment['fee'] ?? 0) / 100,
            'razorpay_tax'          => ($payment['tax'] ?? 0) / 100,
            'net_amount'            => (
                ($payment['amount'] ?? 0)
                - ($payment['fee'] ?? 0)
                - ($payment['tax'] ?? 0)
            ) / 100,
            'payment_method'        => $payment['method'] ?? null,
            'settlement_id'         => $payment['settlement_id'] ?? null,
            'settled_at'            => !empty($payment['settled_at'])
                ? date('Y-m-d H:i:s', $payment['settled_at'])
                : null,
            'razorpay_payment_json' => json_encode($payment),
            'updated_at'            => date('Y-m-d H:i:s')
        ];

        return $this->update_payment($razorpay_order_id, $data);
    }
}
