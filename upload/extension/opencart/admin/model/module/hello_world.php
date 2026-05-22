<?php
namespace Opencart\Admin\Model\Extension\Opencart\Module;

class HelloWorld extends \Opencart\System\Engine\Model {
    public function getTotalOrders(): int {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "order`");
        return (int)$query->row['total'];
    }

    public function getTotalCustomers(): int {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM `" . DB_PREFIX . "customer`");
        return (int)$query->row['total'];
    }
}