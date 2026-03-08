<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Shopping extends CI_Controller {

    public function __construct(){
        parent::__construct();
        // Load Model
        $this->load->model("Model_product");
        // Load Library Cart dan Session
        $this->load->library("cart");
        $this->load->library("session"); 
        // Load Helper URL
        $this->load->helper('url'); 
    }
    
    // Fungsi utama: Menampilkan halaman keranjang belanja
    public function index()
    {
        // Mengambil semua isi keranjang
        $data['cart_list'] = $this->cart->contents();

        // Load View
        $this->load->view('header');
        $this->load->view('shopping', $data); // Mengirim data keranjang ke view
        $this->load->view('footer');
    }

    // Fungsi untuk menambahkan produk ke keranjang
    public function add(){
        $post = $this->input->post();

        // 1. Validasi Data POST
        if (empty($post['kode']) || empty($post['qty']) || $post['qty'] < 1) {
            $this->session->set_flashdata('error', 'Data produk tidak lengkap.');
            redirect(base_url('Shopping')); 
            return;
        }
        
        // 2. Ambil Data Produk dari Model
        // PASTIKAN 'get_product_bykode' ada dan mengembalikan object/array
        $product = $this->Model_product->get_product_bykode($post['kode']);

        // 3. Validasi Produk Ditemukan
        if (!$product) {
            $this->session->set_flashdata('error', 'Produk tidak ditemukan.');
            redirect(base_url('Shopping')); 
            return;
        }
        
        // Jika semua validasi lolos, siapkan data untuk keranjang
        $data = array(
            'id'    => $post['kode'],
            'qty'   => $post['qty'],
            'price' => $product->hargajual, // Pastikan nama kolom benar
            'name'  => $product->merk,     // Pastikan nama kolom benar
            'image' => $product->foto      // Pastikan nama kolom benar
        );
        
        // Masukkan data ke keranjang
        $this->cart->insert($data);
        
        // Beri pesan sukses
        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan ke keranjang!');
        
        // Redirect ke halaman keranjang belanja
        redirect('Shopping');
    }
    
    // Fungsi untuk menghapus item dari keranjang
    public function delete($rowid){
        // Hanya perlu rowid, qty di-set ke 0 untuk menghapus
        if (empty($rowid)) {
            redirect('Shopping');
            return;
        }

        $data = array(
            'rowid' => $rowid,
            'qty'   => 0
        );
        
        $this->cart->update($data);
        $this->session->set_flashdata('success', 'Item berhasil dihapus dari keranjang.');
        redirect('Shopping');
    }

}