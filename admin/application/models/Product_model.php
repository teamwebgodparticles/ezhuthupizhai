<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_product_by_id($product_id)
    {
        if (empty($product_id)) {
            return null;
        }
        $query = $this->db->get_where('products', ['id' => $product_id]);
        return $query->row();
    }
}
