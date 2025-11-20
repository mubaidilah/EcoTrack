<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Health extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
{
    // $this->load->view('user/Achievements');
	// $this->load->view('user/Articlis');
	// $this->load->view('user/comunityhub');
	// $this->load->view('user/Dashboard');
	// $this->load->view('user/forums');
	$this->load->view('user/Health');
	// $this->load->view('User/planet');
	// $this->load->view('user/notif');
	// $this->load->view('user/planet');
	// $this->load->view('user/settings');
	// $this->load->view('user/products');
	// $this->load->view('user/riwords');
}

}
