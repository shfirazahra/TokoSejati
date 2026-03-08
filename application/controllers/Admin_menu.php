<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_menu extends CI_Controller 
{
    public function index()
    {
        $data['user'] = $this->db->get_where('user',['email' => $this->session->userdata('email')])
        ->row_array();

        // query tabelnya (ambil tabelnya)
        $data['admin_menu'] = $this->db->get_where('admin_menu')->result_array();

//set rules
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('harga', 'Harga', 'required|trim');
        $this->form_validation->set_rules('url', 'URL', 'required|trim');

        if ($this->form_validation->run() == false){

        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar', $data);
        $this->load->view('template/admin_topbar', $data);
        $this->load->view('admin_menu/index', $data);
        $this->load->view('template/admin_footer', $data);
    
    }else {

        $data =[
            'nama' => $this->input->post('nama'),
            'harga' => $this->input->post('harga'),
            'url' => $this->input->post('url'),
        ];
        //insert ke tabel admin menu
        $this->db->insert('admin_menu',$data);
        $this->session->set_flashdata('pesan','<div class="alert alert-warning" role="alert">
        Selamat, Data menu anda sudah di tambahkan!</div>');
        redirect('admin_menu');
    }
}
    public function edit()
    {
        $data['user'] = $this->db->get_where('user',['email' => $this->session->userdata('email')])
        ->row_array();
$data['admin_menu'] = $this->db->get_where('admin_menu', ['id'])->row_array();
        //set rules untuk edit menu
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('harga', 'Harga', 'required|trim');
        $this->form_validation->set_rules('url', 'URL', 'required|trim');

        if ($this->form_validation->run() == false){

        
            $this->load->view('template/admin_header', $data);
            //$this->load->view('template/admin_sidebar', $data);
            $this->load->view('template/admin_topbar', $data);
            $this->load->view('admin_menu/edit', $data);
            $this->load->view('template/admin_footer', $data);
        
        }else {
    
            $nama = $this->input->post('nama', true);
            $harga = $this->input->post('harga', true);
            $url = $this->input->post('url', true);

            // kita set data mana yang mau di update
            $this->db->set('nama',$nama);
            $this->db->set('harga',$harga);
            $this->db->set('url',$url);
            $this->db->where('id', $this->input->post('id'));

            //update data ke tabel admin menu
            $this->db->update('admin_menu');
            $this->session->set_flashdata('pesan','<div class="alert alert-warning" role="alert">
            Selamat, Data menu anda sudah di update!</div>');
            redirect('admin_menu');
        }
    }

    //fungsi hapus
    public function hapus($id)
    {
        $data['user'] = $this->db->get_where('user',['email' => $this->session->userdata('email')])
        ->row_array();
$data['admin_menu'] = $this->db->get_where('admin_menu', ['id'])->row_array();
//set rules
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('harga', 'Harga', 'required|trim');
        $this->form_validation->set_rules('url', 'URL', 'required|trim');

        if ($this->form_validation->run() == false){

        
        $this->load->view('template/admin_header', $data);
        $this->load->view('template/admin_sidebar', $data);
        $this->load->view('template/admin_topbar', $data);
        $this->load->view('admin_menu/hapus', $data);
        $this->load->view('template/admin_footer', $data);
    
    }else {

        $data =[
            'nama' => $this->input->post('nama'),
            'harga' => $this->input->post('harga'),
            'url' => $this->input->post('url'),
        ];
        //insert ke tabel admin menu
        $this->db->delete('admin_menu',$data);
        $this->session->set_flashdata('pesan','<div class="alert alert-danger" role="alert">
        Selamat, Data menu anda telah dihapus!</div>');
        redirect('admin_menu');
    }
}
}