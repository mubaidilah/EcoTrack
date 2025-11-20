<?php

class Dashboard_admin extends CI_Controller{

    public function __construct(){
        parent::__construct();

        if($this->session->userdata('role_akun') == 'admin'){
            $this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Anda Belum Login!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        }else if($this->session->userdata('role_akun') == 'owner'){
            $this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Anda Belum Login!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
        }else{
            redirect('auth/login');
        }
    }
    public function index()
    {
        // Mengambil tanggal hari ini dalam format 'YYYY-MM-DD'
        $today = date('Y-m-d');
    
        $pesanan = $this->Model_dashboard_admin->pesanan($today);
        $pengiriman = $this->Model_dashboard_admin->pengiriman($today);
        $penerimaan = $this->Model_dashboard_admin->penerimaan($today);
        $pengembalian = $this->Model_dashboard_admin->pengembalian($today);

        // Mengirimkan data ke view
        $data = array(
            'pesanan' => $pesanan,
            'pengiriman' => $pengiriman,
            'penerimaan' => $penerimaan,
            'pengembalian' => $pengembalian,
        );

    
        // Load view dan kirimkan data penjualan
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates_admin/footer');
    }

    
}