<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Agents extends CI_Controller {

	 function __construct(){
		parent::__construct();
		$this->load->model('agents_m', 'a'); //Model file

		require 'vendor/autoload.php';
		
	 }

	public function is_validated(){
	 	if($this->session->userdata('dept') === '6'){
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
			$this->load->view('teller/index');
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	/*  ============================================== PROJECTS =========================================  */
	
	public function add_project(){

		if ($this->is_validated()){

			$data['projects'] = $this->a->getProjects();

			$this->load->view('teller/header');
			$this->load->view('teller/add-project',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function saveProject(){

		return $this->a->saveProject();
	}

	public function projects_list(){

		if ($this->is_validated()){

			$data['projects'] = $this->a->getProjects();

			$this->load->view('teller/header');
			$this->load->view('teller/projects-list',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	public function edit_project($id=''){

		if ($this->is_validated()){

			$data['projects'] = $this->a->getProjectByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/edit-project',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function editProject(){

		$id = $this->input->post('id');
		return $this->a->updateProject($id);
	}

	public function project_categories(){

		if ($this->is_validated()){

			$data['cats'] = $this->a->getProjectCategories();

			$this->load->view('teller/header');
			$this->load->view('teller/project-category',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	public function saveProjCategory(){

		return $this->a->saveProjectCategory();

	}

	public function edit_project_category($id=''){

		if ($this->is_validated()){

			$data['cats'] = $this->a->getProjectCategoryByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/edit-project-category',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	public function editProjectCategory(){

		$id = $this->input->post('id');

		return $this->a->editProjCategory($id);

	}

	/*  ============================================== ORGANIZATIONS =========================================  */

	public function add_grantee(){

		if ($this->is_validated()){

			$this->load->view('teller/header');
			$this->load->view('teller/add-grantee');
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function saveGrantee(){

		return $this->a->saveGrantee();
	}

	public function grantee_lists(){

		if ($this->is_validated()){

			$data['grantees'] = $this->a->getGrantees();

			$this->load->view('teller/header');
			$this->load->view('teller/grantee-list',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function edit_grantee($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['grantees'] = $this->a->getGranteeForUpdate($id);

			$this->load->view('teller/header');
			$this->load->view('teller/edit-grantee',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	}

	public function updateGrantee(){

		$id = $this->input->post('id');

		return $this->a->updateGrantee($id);
	}

	public function upload_business_files($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['biz_files'] = $this->a->getGranteeWithFileByID($id);
			$data['finance_files'] = $this->a->getFinanceWithFileByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/add-business-file',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}	
	}

	// SAVING BUSINESS DOCUMENTS

	public function saveBusinessDocs(){

		$id = $this->input->post('biz_id');

		return $this->a->saveBusinessDocs($id);
	}

	public function view_business_file($id='',$file=''){

		if ($this->is_validated()){

			$id = (int)$id;
			$file = (int)$file;

			$data['biz_files'] = $this->a->getGranteeFileByID($id,$file);

			$this->load->view('teller/header');
			$this->load->view('teller/view-biz-files',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	public function show_business_files($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['biz_files'] = $this->a->getGranteeWithFileByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/show-business-files',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	public function business_files(){

		if ($this->is_validated()){

			$data['biz_files'] = $this->a->getGranteeWithFiles();

			$this->load->view('teller/header');
			$this->load->view('teller/file-categories',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	 public function business_docs_list($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['biz_files'] = $this->a->getGranteeWithFiles();

			$this->load->view('teller/header');
			$this->load->view('teller/file-categories',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	 }

	//  SAVE FINANCE DOCUMENTS

	public function saveFinanceDocs(){

		$id = $this->input->post('biz_id');

		return $this->a->saveFinanceDocs($id);
	}

	public function view_finance_file($id='',$file=''){

		if ($this->is_validated()){

			$id = (int)$id;
			$file = (int)$file;

			$data['finance_files'] = $this->a->getFinanceFileByID($id,$file);

			$this->load->view('teller/header');
			$this->load->view('teller/view-finance-files',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	public function show_finance_files($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['finance_files'] = $this->a->getFinanceWithFileByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/show-finance-files',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	// 

	 public function document_categories(){

		if ($this->is_validated()){

			$data['cats'] = $this->a->getDocumentCategories();

			$this->load->view('teller/header');
			$this->load->view('teller/document-category',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}
	 }

	 public function saveDocumentCategory(){

		return $this->a->saveDocumentCategory();

	 }

	 public function edit_document_category($id=''){

		if ($this->is_validated()){

			$data['cats'] = $this->a->getDocumentCategoryByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/edit-document-category',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	public function editDocumentCategory(){

		$id = $this->input->post('id');

		return $this->a->editDocumentCategory($id);

	}	
	
	/*  =================================== TRANSACTIONS ====================================  */

	public function add_payment(){

		if ($this->is_validated()){

			$this->load->view('teller/header');
			$this->load->view('teller/add-payments',);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	public function savePayment(){

		$this->a->savePayments();
	}

	public function edit_payment($id=""){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['trans'] = $this->a->getPaymentByID($id); 

			$this->load->view('teller/header');
			$this->load->view('teller/edit-payment',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	public function updatePayment(){

		$id = $this->input->post('id');

		return $this->a->updatePayments($id);
	}

	public function transaction_lists(){

		if ($this->is_validated()){

			$data['payments'] = $this->a->getTransactions();

			$this->load->view('teller/header');
			$this->load->view('teller/transaction-lists',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();

		}

	}

	/*  =================================== PASSWORD RESETS ====================================  */

    public function reset_password($id=''){

		if($this->is_validated()){

			$id = (int)$id;

			$data['users'] = $this->a->getUserByID($id);

			$this->load->view('teller/header');
			$this->load->view('teller/password-reset',$data);
			$this->load->view('teller/footer');

		} else {

			$this->login();
		}

	}

	public function resetPassword(){

		$id = $this->input->post('id');

		return $this->a->resetPassword($id);
	}

	/** ======================================= LOGINS ============================================ */

	public function login(){
		
		$this->load->view('subviews/login1');
	}

	public function logUser(){

		$uid = $this->security->xss_clean($this->input->post('uid'));
		$pswd = md5($this->security->xss_clean($this->input->post('pswd')));

		$do_validate = $this->a->validate($uid,$pswd);

		if ($do_validate->num_rows() > 0) {
			$data = $do_validate->row_array();
			$branch_id = $data['branch_id'];
			$user_id = $data['id'];
			$uid = $data['uid'];
			$name = $data['fname'];
			$sname = $data['lname'];
			$dept = $data['dept'];
			$sesdata = array(
				'branch_id' => $branch_id,
				'user_id' => $user_id,
				'username' => $uid,
				'name' => $name,
				'sname' => $sname,
				'dept' => $dept,
				'logged_in' => TRUE
			);
			$this->session->set_userdata($sesdata);
			if($this->session->userdata('dept') === '1'){
				redirect(base_url('index'));
			} elseif($this->session->userdata('dept') === '3') {
				redirect(base_url('supervisor/new-order/'));
			} elseif ($this->session->userdata('dept') === '4') {
				redirect(base_url('users/enter-sales/'));
			} elseif ($this->session->userdata('dept') === '6') {
				redirect(base_url('owner/index/'));
			} else {
				redirect(base_url('login'));
			}
		} else {
			$this->session->set_flashdata('msg','Username or Password is incorrect');
			redirect(base_url('login'));
		}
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

		// print_r($this->a->getLastID());
		// Sprint_r($this->tester());
	}
}
