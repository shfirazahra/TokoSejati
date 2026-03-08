<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller 
{
   
    public function index()
    {
        $this->load->view('template/home_header');
        $this->load->view('template/home_navbar');
        $this->load->view('home/index');
        $this->load->view('template/home_footer');
    }

    public function about()
    {
        $this->load->view('template/home_header');
        $this->load->view('template/home_navbar');
        $this->load->view('home/about');
        $this->load->view('template/home_footer');
    }
    
    public function skincare()
    {
        $this->load->view('template/home_header');
        $this->load->view('home/skincare');
        $this->load->view('template/home_footer');
    }

    
    public function make_up()
    {
        $this->load->view('template/home_header');
        $this->load->view('home/make_up');
        $this->load->view('template/home_footer');
    }

   

   
    public function checkout()
    {
        $this->load->view('template/home_header');
        $this->load->view('home/checkout');
        $this->load->view('template/home_footer');
    }

    public function riwayat_belanja()
    {
        $this->load->view('template/home_header');
        $this->load->view('home/riwayat_belanja');
        $this->load->view('template/home_footer');
    }

    public function contact()
    {
        $this->load->view('template/home_header');
        $this->load->view('template/home_navbar');
        $this->load->view('home/contact');
        $this->load->view('template/home_footer');
    }

    public function produk()
    {
        $this->load->view('header');
        $this->load->view('Home1');
        $this->load->view('footer');
    }

    public function Riwayat()
    {
        $this->load->view('header');
        $this->load->view('Riwayat');
        $this->load->view('footer');
    }

    public function Home1()
    {
        $this->load->view('header');
        $this->load->view('Home1');
        $this->load->view('footer');
    }
    public function Shopping()
    {
        $this->load->view('header');
        $this->load->view('Shopping');
        $this->load->view('footer');
    }

    public function cart()
    {
        $this->load->view('template/home_header');
        $this->load->view('home/cart');
        $this->load->view('template/home_footer');
    }


    public function login()
    {
        $this->load->view('template/auth_header');
        $this->load->view('auth/login');
        $this->load->view('template/auth_footer');
    }
}
