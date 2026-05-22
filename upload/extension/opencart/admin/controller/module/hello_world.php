<?php
namespace Opencart\Admin\Controller\Extension\Opencart\Module;

class HelloWorld extends \Opencart\System\Engine\Controller {
    public function index(): void {
        $this->load->language('extension/opencart/module/hello_world');
        $this->document->setTitle($this->language->get('heading_title'));
        $this->load->model('extension/opencart/module/hello_world');

        $data['heading_title']   = $this->language->get('heading_title');
        $data['text_welcome']    = $this->language->get('text_welcome');
        $data['text_orders']     = $this->language->get('text_orders');
        $data['text_customers']  = $this->language->get('text_customers');

        $data['total_orders']    = $this->model_extension_opencart_module_hello_world->getTotalOrders();
        $data['total_customers'] = $this->model_extension_opencart_module_hello_world->getTotalCustomers();

        $data['header']      = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer']      = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/opencart/module/hello_world', $data));
    }
}