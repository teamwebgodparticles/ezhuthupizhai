<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Razorpay extends CI_Controller
{
    public function sync_old_settlements()
    {
        $key = $this->config->item('razorpay_key');
        $secret = $this->config->item('razorpay_secret');

        $from = strtotime('2026-01-01 00:00:00'); // change year if needed
        $to   = time();

        $count = 100;
        $skip = 0;

        do {
            $url = "https://api.razorpay.com/v1/settlements?"
                . "from={$from}&to={$to}&count={$count}&skip={$skip}";

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_USERPWD => "$key:$secret",
                CURLOPT_TIMEOUT => 30
            ]);

            $response = curl_exec($ch);
            curl_close($ch);

            $data = json_decode($response, true);

            if (empty($data['items'])) break;

            foreach ($data['items'] as $s) {
                $this->db->replace('razorpay_settlements', [
                    'settlement_id'   => $s['id'],
                    'settlement_date' => date('Y-m-d', $s['created_at']),
                    'gross_amount'    => $s['amount'] / 100,
                    'fee'             => $s['fees'] / 100,
                    'tax'             => $s['tax'] / 100,
                    'net_amount'      => $s['net_amount'] / 100
                ]);
            }

            $skip += $count;
        } while (count($data['items']) === $count);

        echo "Old settlements synced successfully";
    }

    public function sync_settlements()
    {
        $key = $this->config->item('razorpay_key');
        $secret = $this->config->item('razorpay_secret');

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => "https://api.razorpay.com/v1/settlements",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => "$key:$secret"
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        if (empty($data['items'])) return;

        foreach ($data['items'] as $s) {
            $this->db->replace('razorpay_settlements', [
                'settlement_id'   => $s['id'],
                'settlement_date' => date('Y-m-d', $s['created_at']),
                'gross_amount'    => $s['amount'] / 100,
                'fee'             => $s['fees'] / 100,
                'tax'             => $s['tax'] / 100,
                'net_amount'      => $s['net_amount'] / 100
            ]);
        }

        echo "Settlements synced";
    }
}
