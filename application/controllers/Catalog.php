<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Sparepart_model');
        $this->load->model('Article_model');
        $this->load->helper('url');
        $this->load->helper('text');
    }

    public function index() {
        $data['articles'] = $this->Article_model->get_recent();
        $data['categories'] = $this->Sparepart_model->get_categories();
        $this->load->view('template');
        $this->load->view('header');
        $this->load->view('catalog_view', $data);
        $this->load->view('footer');
    }

    public function detail() {
        $categories = $this->Sparepart_model->get_categories();
        $selected_category = NULL;
        $requested_category_id = $this->input->get('category', TRUE);

        if ($requested_category_id !== NULL) {
            if (
                !is_scalar($requested_category_id) ||
                !ctype_digit((string) $requested_category_id) ||
                (int) $requested_category_id < 1
            ) {
                show_404();
                return;
            }

            foreach ($categories as $category) {
                if ((int) $category->id === (int) $requested_category_id) {
                    $selected_category = $category;
                    break;
                }
            }

            if ($selected_category === NULL) {
                show_404();
                return;
            }
        }

        $data['categories'] = $categories;
        $data['selected_category_id'] = $selected_category ? (int) $selected_category->id : NULL;
        $data['selected_category_name'] = $selected_category ? $selected_category->category_name : NULL;
        $data['spareparts'] = $this->Sparepart_model->get_all_spareparts($data['selected_category_id']);
        $this->load->view('template');
        $this->load->view('header');
        $this->load->view('detail_catalog_view', $data);
        $this->load->view('footer');
    }

    public function artikel($id) {
        $data['article'] = $this->Article_model->get_by_id($id);
        if (!$data['article']) {
            show_404();
            return;
        }

        $this->load->view('template');
        $this->load->view('header');
        $this->load->view('article_detail_view', $data);
        $this->load->view('footer');
    }

    public function inquiry() {
        $data['customer_name'] = '';
        $data['whatsapp'] = '';
        $data['message'] = trim((string) $this->input->get('message', TRUE));
        if ($data['message'] === '') {
            $data['message'] = 'Halo Admin Boss Spareparts, saya ingin bertanya mengenai ketersediaan sparepart. Mohon dibantu informasi produk dan harganya. Terima kasih.';
        }
        $data['error'] = '';

        $this->render_inquiry_form($data);
    }

    public function send_inquiry() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('customer_name', 'Nama', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('whatsapp', 'Nomor WhatsApp', 'required|trim|min_length[8]|max_length[20]|regex_match[/^[0-9+(). -]+$/]');
        $this->form_validation->set_rules('message', 'Pesan', 'required|trim|max_length[2000]');

        $data = array(
            'customer_name' => $this->input->post('customer_name', TRUE),
            'whatsapp' => $this->input->post('whatsapp', TRUE),
            'message' => $this->input->post('message', TRUE),
            'error' => ''
        );

        if (!$this->form_validation->run()) {
            $data['error'] = 'Mohon periksa kembali nama, nomor WhatsApp, dan pesan Anda.';
            $this->render_inquiry_form($data);
            return;
        }

        $inquiry_data = array(
            'customer_name' => trim($data['customer_name']),
            'whatsapp' => trim($data['whatsapp']),
            'message' => trim($data['message'])
        );

        if (!$this->Sparepart_model->insert_inquiry($inquiry_data)) {
            $database_error = $this->db->error();
            log_message('error', 'Unable to save customer inquiry: ' . $database_error['message']);
            $data['error'] = 'Pesan belum berhasil disimpan. Silakan coba kembali beberapa saat lagi.';
            $this->render_inquiry_form($data);
            return;
        }

        $whatsapp_message = 'Halo Admin Boss Spareparts, saya ' . $inquiry_data['customer_name']
            . '. Nomor WhatsApp saya: ' . $inquiry_data['whatsapp']
            . '. ' . $inquiry_data['message'];
        redirect('https://wa.me/6282224231983?text=' . rawurlencode($whatsapp_message));
    }

    private function render_inquiry_form($data) {
        $this->load->view('template');
        $this->load->view('header');
        $this->load->view('inquiry_view', $data);
        $this->load->view('footer');
    }
}
