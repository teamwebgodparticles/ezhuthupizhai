<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');

        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $this->load->model('Report_model');
    }

    public function index()
    {
        $data['report'] = $this->Report_model->get_datewise_report_2026();
        $data['razorpay_payouts'] = $this->Report_model->get_razorpay_daily_payout_2026();
        $data['monthly_revenue'] = $this->Report_model->get_monthly_revenue_2026();
        $data['viewpage'] = 'report/index';
        $this->load->view('welcome_message', $data);
    }
}
