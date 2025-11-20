<?php 

class Dashboard extends CI_Controller{

	public function __construct(){
        parent::__construct();

        if($this->session->userdata('role_akun') != 'user'){
            $this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Anda Belum Login!
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            </div>');
            redirect('auth/login');
        }
    }
 
	public function tambah_ke_keranjang($id)
    {
        $barang         = $this->Model_barang->find($id);
        $id_user        = $this->session->userdata('id');
        $jumlah         = $this->input->post('jumlah');
        $harga_asli     = $barang->harga;
        $disk           = $barang->diskon ;
        if($disk == ""){
            $harga     = $barang->harga;
        }else if($disk == "0"){
            $harga     = $barang->harga;
        }else{
            $harga     = $barang->diskon;
        }
		$total          = $jumlah * $harga;

                                
        $keranjang         = $this->Model_barang->find_keranjang($id,$id_user);
        if($keranjang){
            $where = array(
                'id_brg'        => $barang->id_brg,
                'id_user'       => $id_user
            );
            $total_jumlah = $jumlah + $keranjang->jumlah;
            $data = array(
                'jumlah'        => $total_jumlah,
                'total'         => $total_jumlah * $harga,
            );
            $this->Model_barang->update_keranjang($where,$data,'tb_keranjang');
        }else{
            $data = array(
                'id_brg'        => $barang->id_brg,
                'nama_brg'      => $barang->nama_brg,
                'id_user'       => $id_user,
                'jumlah'        => $jumlah,
                'harga'         => $harga,
                'total'         => $total,
            );
            $this->Model_barang->masuk_keranjang($data,'tb_keranjang');
        }
        
        redirect('welcome');
    }

	public function detail_keranjang()
    {
        $id = $this->session->userdata('id');
        $data['keranjang'] = $this->Model_barang->detail_keranjangg($id);
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('keranjang', $data);
        $this->load->view('templates/footer');
    }
    public function hapus_keranjang()
    { 
        $where = array('id_user');
        $this->Model_barang->hapus_keranjang($where, 'tb_keranjang');
        redirect('welcome/index');
    }

    public function hapus_barang_keranjang($id)
    { 
        $where = array('id_brg' => $id);
        $this->Model_barang->hapus_barang_keranjang($where, 'tb_keranjang');
        redirect('dashboard/detail_keranjang');
    }


    
    public function pembayaran()
    {
        $id = $this->session->userdata('id');
        $data['input'] = $this->Model_profil->input_alamat($id);
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('pembayaran',$data);
        $this->load->view('templates/footer');
    }
    
    public function proses_pesanan()
    {
        $id = $this->session->userdata('id');
        $is_processed = $this->Model_invoice->index();
        if($is_processed){
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('proses_pesanan');
        $this->load->view('templates/footer');
        $where = array('id_user');
        $this->Model_barang->hapus_keranjang($where, 'tb_keranjang');
        } else{
            echo "Maaf Pesanan Anda Gagal diproses!";
        }  
    }

    public function detail($id_brg)
    {
        $data['barang'] = $this->Model_barang->detail_brg($id_brg);
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('detail_barang',$data);
        $this->load->view('templates/footer');
    }

    public function detail_pesanan()
    {
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('detail_pesanan');
        $this->load->view('templates/footer');
    }
 }
