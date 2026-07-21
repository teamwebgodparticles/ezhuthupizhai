<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report_model extends CI_Model
{
  public function __construct()
  {
    parent::__construct();
    $this->load->database();
  }

  /* ============================
       DATE WISE REPORT – 2026
       ============================ */
public function get_datewise_report_2026()
{
    $sql = "

    /* WEBSITE (ONLINE) ORDERS */
    SELECT
        DATE(o.created_at) AS report_date,
        'Website Order' AS details,
        COUNT(o.id) AS total_sales,
        SUM(o.final_total) AS total_amount,
        SUM(o.delivery_charge) AS shipping_paid,
        SUM(IFNULL(o.shiprocket_cost,0)) AS actual_shipping_cost,
        SUM(o.final_total + o.delivery_charge - IFNULL(o.shiprocket_cost,0)) AS net_total,
        o.payment_method,
        IFNULL(rp.net_payout,0) AS razorpay_payment
    FROM orders o
    LEFT JOIN (
        SELECT
            settlement_date,
            SUM(net_amount) AS net_payout
        FROM razorpay_settlements
        WHERE YEAR(settlement_date) = 2026
        GROUP BY settlement_date
    ) rp ON rp.settlement_date = DATE(o.created_at)
    WHERE YEAR(o.created_at) = 2026
      AND o.status != 'Cancelled'
    GROUP BY DATE(o.created_at), o.payment_method

    UNION ALL

    /* DIRECT SALES – CUSTOMER */
    SELECT
        DATE(i.created_at) AS report_date,
        'Direct Sale - Customer' AS details,
        COUNT(i.id) AS total_sales,
        SUM(i.total_amount) AS total_amount,
        SUM(i.delivery_charge) AS shipping_paid,
        SUM(IFNULL(i.shiprocket_cost,0)) AS actual_shipping_cost,
        SUM(i.total_amount + i.delivery_charge - IFNULL(i.shiprocket_cost,0)) AS net_total,
        i.payment_mode AS payment_method,
        IFNULL(rp.net_payout,0) AS razorpay_payment
    FROM invoices i
    LEFT JOIN (
        SELECT
            settlement_date,
            SUM(net_amount) AS net_payout
        FROM razorpay_settlements
        WHERE YEAR(settlement_date) = 2026
        GROUP BY settlement_date
    ) rp ON rp.settlement_date = DATE(i.created_at)
    WHERE YEAR(i.created_at) = 2026
      AND i.payment_status = 'Paid'
      AND i.recipient_type = 'customer'
    GROUP BY DATE(i.created_at), i.payment_mode

    UNION ALL

    /* DIRECT SALES – VENDOR */
    SELECT
        DATE(i.created_at) AS report_date,
        'Direct Sale - Vendor' AS details,
        COUNT(i.id) AS total_sales,
        SUM(i.total_amount) AS total_amount,
        SUM(i.delivery_charge) AS shipping_paid,
        0 AS actual_shipping_cost,
        SUM(i.total_amount + i.delivery_charge) AS net_total,
        i.payment_mode AS payment_method,
        IFNULL(rp.net_payout,0) AS razorpay_payment
    FROM invoices i
    LEFT JOIN (
        SELECT
            settlement_date,
            SUM(net_amount) AS net_payout
        FROM razorpay_settlements
        WHERE YEAR(settlement_date) = 2026
        GROUP BY settlement_date
    ) rp ON rp.settlement_date = DATE(i.created_at)
    WHERE YEAR(i.created_at) = 2026
      AND i.payment_status = 'Paid'
      AND i.recipient_type = 'vendor'
    GROUP BY DATE(i.created_at), i.payment_mode

    ORDER BY report_date DESC
    ";

    return $this->db->query($sql)->result();
}

  /* ============================
       MONTHLY REVENUE – 2026
       ============================ */
  public function get_monthly_revenue_2026()
  {
    $sql = "
        SELECT
            month_num,
            month_name,
            SUM(website_amount) AS website_orders,
            SUM(direct_customer_amount) AS direct_orders,
            SUM(direct_vendor_amount) AS vendor_orders,
            SUM(website_amount + direct_customer_amount + direct_vendor_amount) AS total_revenue
        FROM (
            /* WEBSITE ORDERS */
            SELECT
                MONTH(created_at) AS month_num,
                MONTHNAME(created_at) AS month_name,
                SUM(final_total + delivery_charge - IFNULL(shiprocket_cost,0)) AS website_amount,
                0 AS direct_customer_amount,
                0 AS direct_vendor_amount
            FROM orders
            WHERE YEAR(created_at) = 2026
              AND status != 'Cancelled'
            GROUP BY MONTH(created_at)

            UNION ALL

            /* DIRECT SALES – CUSTOMER */
            SELECT
                MONTH(created_at) AS month_num,
                MONTHNAME(created_at) AS month_name,
                0 AS website_amount,
                SUM(total_amount + delivery_charge - IFNULL(shiprocket_cost,0)) AS direct_customer_amount,
                0 AS direct_vendor_amount
            FROM invoices
            WHERE YEAR(created_at) = 2026
              AND payment_status = 'Paid'
              AND recipient_type = 'customer'
            GROUP BY MONTH(created_at)

            UNION ALL

            /* DIRECT SALES – VENDOR */
            SELECT
                MONTH(created_at) AS month_num,
                MONTHNAME(created_at) AS month_name,
                0 AS website_amount,
                0 AS direct_customer_amount,
                SUM(total_amount + delivery_charge) AS direct_vendor_amount
            FROM invoices
            WHERE YEAR(created_at) = 2026
              AND payment_status = 'Paid'
              AND recipient_type = 'vendor'
            GROUP BY MONTH(created_at)
        ) t
        GROUP BY month_num, month_name
        ORDER BY month_num ASC
        ";

    return $this->db->query($sql)->result();
  }

  public function get_razorpay_daily_payout_2026()
  {
    $sql = "
    SELECT
        settlement_date,
        SUM(gross_amount) AS gross_amount,
        SUM(fees) AS total_fees,
        SUM(tax) AS total_tax,
        SUM(net_amount) AS net_payout
    FROM razorpay_settlements
    WHERE YEAR(settlement_date) = 2026
    GROUP BY settlement_date
    ORDER BY settlement_date DESC
    ";

    return $this->db->query($sql)->result();
  }
}
