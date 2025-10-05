<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Tellers extends CI_Controller {

	 function __construct(){
		parent::__construct();
		$this->load->model('teller_m', 't'); //Model file

		require 'vendor/autoload.php';
		
	 }

	public function is_validated(){
	 	if($this->session->userdata('dept') === '2'){
	 		return true;
	 	} else {
	 		return false;
	 	}
	}

	/*  ======================================= INDEX & DASHBOARD ===================================  */
	
	 public function index(){

		if ($this->is_validated()) {

			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
			$to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;
			
			$data['from'] = $from;
			$data['to'] = $to;

			$this->load->view('teller/header');
			$this->load->view('teller/index',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	/*  ========================================= CUSTOMERS =====================================  */
	// NEW CUSTOMER CREATION AND UPDATES
	public function new_customer(){

		if ($this->is_validated()){

			$this->load->view('teller/header');
			$this->load->view('teller/new-customer');
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function saveCustomer(){

		return $this->t->saveCustomer();
	}

	public function customer_lists(){

		if ($this->is_validated()){

			$data['customers'] = $this->t->getCustomers();

			$this->load->view('teller/header');
			$this->load->view('teller/customer-lists',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function edit_customer($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['customers'] = $this->t->getCustomerForUpdate($id);

			$this->load->view('teller/header');
			$this->load->view('teller/edit-customer',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function updateCustomer(){

		$id = $this->input->post('id');

		return $this->t->updateCustomer($id);
	}

	/*  ========================================= DEPOSITS =====================================  */

	public function new_deposit($id=''){

		if($this->is_validated()){

			$id = (int)$id;

			$data['customers'] = $this->t->getCustomerByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/new-deposit',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();
		}
	}

	public function saveDeposit(){

		$id = $this->input->post('id');

		return $this->t->saveDeposit($id);
	}

	/*  ========================================= WITHDRAWALS =====================================  */

	public function client_report($id='',$yr=NULL){

		if($this->is_validated()){

			$id = (int)$id;

			if ($yr === NULL) {
            	$yr = date('Y');
        	}

			$data['customer_id'] = $id;
			$data['year'] = $yr;
			$data['monthly'] = $this->t->getMonthlyDeposits($id,$yr);
			$data['settings'] = $this->t->getSettings();

			$this->load->view('teller/header');
			$this->load->view('teller/monthly-deposits',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();
		}
	}

	public function deposits_by_month($id='', $yr='', $month=''){

		if($this->is_validated()){

			$id = (int)$id;
			$yr = (int)$yr;
			$month = (int)$month;

			$data['deposits'] = $this->t->getDepositsByMonth($id, $yr, $month);

			// $this->load->view('teller/header');
			$this->load->view('teller/monthly-deposit-popup',$data);
			// $this->load->view('teller/footer');

		} else {

			$this->login();
		}
    }

	public function make_withdrawal($customer_id=''){

		$accnt_no = (int)$customer_id;
        
        return $this->t->saveCustomerWithdrawal($accnt_no);
    }

	public function new_withdrawal($id=''){

		if($this->is_validated()){

			$id = (int)$id;

			$data['customers'] = $this->t->getCustomerByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/new-withdrawal',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();
		}
	}

	public function saveWithdrawal(){

		$id = $this->input->post('id');

		return $this->t->saveWithdrawal($id);
	}

	/*  ====================================== REPORTINGS ====================================  */

	public function generate_reports(){

		if ($this->is_validated()){

			$data['customers'] = $this->t->getCustomers();

			$this->load->view('teller/header');
			$this->load->view('teller/generate-reports',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function deposit_reports($id='',$from='',$to=''){

		if ($this->is_validated()){

			$id = (int)$id;
			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
	        $to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;

			$data['from'] = $from;
			$data['to'] = $to;

			$data['deposits'] = $this->t->getCustomerDeposits($id,$from,$to);
			$data['total']    = $this->t->getCustomerTotalDeposits($id,$from,$to);
			$data['customer'] = $this->db->where('account_no', $id)->get('clientele')->row();
			$data['settings'] = $this->t->getSettings();

			$this->load->view('teller/header');
			$this->load->view('teller/deposit-reports',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function withdrawal_reports($id='',$from='',$to=''){

		if ($this->is_validated()){

			$id = (int)$id;
			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
	        $to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;

			$data['from'] = $from;
			$data['to'] = $to;

			$data['withdraws'] = $this->t->getCustomerWithdrawals($id,$from,$to);
			$data['total']    = $this->t->getCustomerTotalWithdrawals($id,$from,$to);
			$data['customer'] = $this->db->where('account_no', $id)->get('clientele')->row();
			$data['settings'] = $this->t->getSettings();

			$this->load->view('teller/header');
			$this->load->view('teller/withdrawal-reports',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	/*  =================================== PASSWORD RESETS ====================================  */

    public function reset_password($id=''){

		if($this->is_validated()){

			$id = (int)$id;

			$data['users'] = $this->t->getUserByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/password-reset',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();
		}

	}

	public function resetPassword(){

		$id = $this->input->post('id');

		return $this->t->resetPassword($id);
	}

	/** ======================================= LOGINS ============================================ */

	public function login(){
		
		$this->load->view('subviews/login1');
	}

	public function logout(){

		$this->session->unset_userdata('logged_in');
		$this->session->sess_destroy();
		$this->cart->destroy();
		redirect(base_url('login'));
	}

	/** ======================================== SETTINGS ============================================ */

	public function backup_db(){

		$this->load->dbutil();
		$prefs = array(
			'format' => 'zip',
			'filename' => 'my_backup.sql'
		);

		$backup =& $this->dbutil->backup($prefs);

		$db_name = 'backed-up-on-'.date('Y-m-d H:i:s').'.zip';

		$save = 'pathtobkfolder/'.$db_name;

		$this->load->helper('file');
		write_file($save,$backup);

		$this->load->helper('download');
		force_download($db_name, $backup);
	}

	public function printer(){

		// foreach ($this->cart->contents() as $t){
			echo '<pre>';
		// 	print_r(array($t['name'],$t['price'],$t['desc'],$t['qty'],$t['subtotal']));
		// 	echo '<br />';
		// }
		// echo '<br />';
		// print_r($this->cart->total());

		// print_r($this->t->getLastID());
		// Sprint_r($this->tester());
	}
}
