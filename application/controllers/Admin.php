<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;

class Admin extends CI_Controller {

	 function __construct(){
		parent::__construct();
		$this->load->model('admin_m', 'm'); //Model file

		require 'vendor/autoload.php';
		
	 }

	public function is_validated(){
	 	if($this->session->userdata('dept') === '1'){
	 		return true;
	 	} else {
	 		return false;
	 	}
	}

	/*  ======================================= INDEX & DASHBOARD ===================================  */
	
	public function sanitize_db(){

		$this->db->where('account_no','')->delete('clientele');

		redirect(base_url('index/'));
	}

	 public function index(){

		if ($this->is_validated()) {

			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
			$to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;
			
			$data['from'] = $from;
			$data['to'] = $to;

			$this->load->view('layouts/header');
			$this->load->view('subviews/index',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function updateAgentID(){

		$this->db->where('transactions.created_at >= CURDATE()');
		$this->db->select('transactions.*,clientele.id as cid, clientele.account_no as cno,clientele.agent_id');
		$this->db->join('clientele','clientele.account_no = transactions.account_no','left');
		$trans = $this->db->get('transactions')->result();

		foreach ($trans as $tran){

			$this->db->where('account_no',$tran->cno);
			$this->db->set('agent_ref',$tran->agent_id);
			$this->db->update('transactions');

		};

		redirect(base_url('index/'));
	}

	/*  ============================================== PROJECTS =========================================  */
	
	public function add_project(){

		if ($this->is_validated()){

			$data['projects'] = $this->m->getProjects();

			$this->load->view('layouts/header');
			$this->load->view('subviews/add-project',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function saveProject(){

		return $this->m->saveProject();
	}

	public function projects_list(){

		if ($this->is_validated()){

			$data['projects'] = $this->m->getProjects();

			$this->load->view('layouts/header');
			$this->load->view('subviews/projects-list',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}

	}

	public function edit_project($id=''){

		if ($this->is_validated()){

			$data['projects'] = $this->m->getProjectByID($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/edit-project',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function editProject(){

		$id = $this->input->post('id');
		return $this->m->updateProject($id);
	}

	public function project_categories(){

		if ($this->is_validated()){

			$data['cats'] = $this->m->getProjectCategories();

			$this->load->view('layouts/header');
			$this->load->view('subviews/project-category',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}

	}

	public function saveProjCategory(){

		return $this->m->saveProjectCategory();

	}

	public function edit_project_category($id=''){

		if ($this->is_validated()){

			$data['cats'] = $this->m->getProjectCategoryByID($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/edit-project-category',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}

	}

	public function editProjectCategory(){

		$id = $this->input->post('id');

		return $this->m->editProjCategory($id);

	}

	/*  ============================================== CLIENTELES =========================================  */

	public function add_client(){

		if ($this->is_validated()){

			$this->load->view('layouts/header');
			$this->load->view('subviews/add-client');
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function saveClient(){

		return $this->m->saveClient();
	}

	public function client_lists(){

		if ($this->is_validated()){

			$data['clients'] = $this->m->getClients();

			$this->load->view('layouts/header');
			$this->load->view('subviews/client-list',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function edit_client($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['clients'] = $this->m->getClientForUpdate($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/edit-client',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function updateClient(){

		$id = $this->input->post('id');

		return $this->m->updateClient($id);
	}

	public function update_agent($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['agents'] = $this->m->getClientForUpdate($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/update-agent',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function updateAgentCode(){

		$id = $this->input->post('id');

		return $this->m->updateAgentCode($id);
	}

	public function delete_account($id=''){

		$id = (int)$id;

		return $this->m->deleteAccount($id);
		
	}

	/*  =================================== AGENTS INFO ====================================  */

	public function add_agent(){

		if ($this->is_validated()){

			$this->load->view('layouts/header');
			$this->load->view('subviews/add-agent');
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function saveAgent(){

		return $this->m->saveAgent();
	}

	public function agent_lists(){

		if ($this->is_validated()){

			$data['agent'] = $this->m->getAgents();

			$this->load->view('layouts/header');
			$this->load->view('subviews/agent-list',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function edit_agent($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['agent'] = $this->m->getAgentForUpdates($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/edit-agent',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function updateAgent(){

		$id = $this->input->post('id');

		return $this->m->updateAgent($id);
	}

	public function agent_categories(){

		if($this->is_validated()){

			$data['cats'] = $this->m->getAgentCategory();

			$this->load->view('layouts/header');
			$this->load->view('subviews/agent-category',$data);
			$this->load->view('layouts/footer');


		} else {

			$this->login();
		}
	}

	public function saveAgentCategory(){

		$this->m->saveAgentCategory();
	}

	public function edit_agent_category($id=''){

		if($this->is_validated()){

			$data['cats'] = $this->m->getAgentCategoryID($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/edit-agent-category',$data);
			$this->load->view('layouts/footer');


		} else {

			$this->login();
		}
	}

	public function updateAgentCategory(){

		$id = $this->input->post('id');

		return $this->m->updateAgentCategory($id);

	}

	public function view_customers($id='',$from='',$to=''){

		if($this->is_validated()){


			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
	        $to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;

			$data['from'] = $from;
			$data['to'] = $to;
			$id = (int)$id;

			$data['customers'] = $this->m->getAgentCustomers($id,$from,$to);
			$data['settings'] = $this->m->getSettings();

			$this->load->view('layouts/header');
			$this->load->view('subviews/view-agent-customers',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();
		}
	}


	public function manual(){

		if($this->is_validated()){

			$this->load->view('layouts/header');
			$this->load->view('subviews/user-manual');
			$this->load->view('layouts/footer');

		} else {

			$this->login();
		}
	}

	public function invalid_page(){

		if($this->is_validated()){

			// $this->load->view('layouts/header');
			$this->load->view('subviews/404');
			// $this->load->view('layouts/footer');

		} else {

			$this->login();
		}
	}
	
	/*  =================================== DEPOSITS ====================================  */

	public function deposit_lists(){

		if ($this->is_validated()){

			$data['deposits'] = $this->m->getDeposits();

			$this->load->view('layouts/header');
			$this->load->view('subviews/deposit-lists',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function add_deposit(){

		if ($this->is_validated()){

			$this->load->view('layouts/header');
			$this->load->view('subviews/add-deposit');
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function saveDeposit(){

		return $this->m->saveDeposit();
	}

	public function edit_deposit($id=''){

		if ($this->is_validated()){

			$data['deposits'] = $this->m->getDepositByID($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/edit-deposit',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function updateDeposit(){

		$id = $this->input->post('id');

		return $this->m->updateDeposit($id);
	}

	/*  =================================== TRANSACTIONS ====================================  */

	public function make_withdrawal($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['withdraws'] = $this->m->getClientByID($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/make-withdrawal',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}

	}

	public function saveWithdrawal(){

		$id = $this->input->post('id');

		return $this->m->saveWithdrawal($id);

	}

	public function display_accounts(){

		// $this->db->select('transactions.*,SUM(dep_amnt) as deps');
		// $this->db->group_by('account_no','asc');
		// $rest = $this->db->get('transactions')->result();

		// foreach($rest as $rt){
		// 	$this->db->where('account_no',$rt->account_no);
		// 	$this->db->set('account_bal',$rt->deps);
		// 	$this->db->update('clientele');
		// }
		// redirect(base_url('client-lists/'));

		return $this->m->updateAccounts();
	}

	public function withdrawals_list($from='',$to=''){

		if ($this->is_validated()){

			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
	        $to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;

			$data['from'] = $from;
			$data['to'] = $to;

			$data['withdraws'] = $this->m->getWithdrawals($from,$to);

			$this->load->view('layouts/header');
			$this->load->view('subviews/withdrawals-list',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	/*  =================================== TRANSACTIONS ====================================  */

	public function add_payment(){

		if ($this->is_validated()){

			$this->load->view('layouts/header');
			$this->load->view('subviews/add-payments',);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}

	}

	/*  ====================================== REPORTINGS ====================================  */
	public function generate_commission($id=''){

		$id = (int)$id;

		return $this->m->calculateCommission($id);
	}

	public function commission_summary(){

		if ($this->is_validated()){

			$data['summary'] = $this->m->getAllCommissionSummary();

			$this->load->view('layouts/header');
			$this->load->view('subviews/commission-summary',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}

	}

	public function commission_details($id=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$data['details'] = $this->m->getCustomerCommission($id);

			// $this->load->view('layouts/header');
			$this->load->view('subviews/commission-details',$data);
			// $this->load->view('layouts/footer');

		} else {

			$this->login();

		}

	}
	
	// Agents Deposits Report Summary
	public function agents_deposit_summary($from='',$to=''){

		if ($this->is_validated()){

			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
	        $to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;

			$data['from'] = $from;
			$data['to'] = $to;

			$data['deposits'] = $this->m->getAgentsDepositSummary($from,$to);
			$data['settings'] = $this->m->getSettings();

			$this->load->view('layouts/header');
			$this->load->view('subviews/agents-deposit-summary',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	// Agent Deposits Reports
	public function agent_deposit_reports(){

		if ($this->is_validated()){

			$data['agents'] = $this->m->getAgents();

			$this->load->view('layouts/header');
			$this->load->view('subviews/deposit-reports',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}

	}

	public function generate_deposits($id='',$from='',$to=''){

		if ($this->is_validated()){

			$id = (int)$id;

			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
	        $to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;

			$data['from'] = $from;
			$data['to'] = $to;
			$id = $this->uri->segment(2);

			$data['deposits'] = $this->m->getAgentDeposits($id,$from,$to);
			$data['settings'] = $this->m->getSettings();

			$this->load->view('layouts/header');
			$this->load->view('subviews/generate-deposit-reports',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function delete_ussd_entry($id='',$agent=''){

		$id = (int)$id;
		$ag = (int)$agent;

		return $this->m->deleteUSSDEntry($id,$ag);
	}

	public function deposits_statement_report($from='',$to=''){

		if ($this->is_validated()){

			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
	        $to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;

			$data['from'] = $from;
			$data['to'] = $to;
			$id = $this->uri->segment(2);

			$data['deposits'] = $this->m->getStatementDeposits($from,$to);
			$data['settings'] = $this->m->getSettings();

			$this->load->view('layouts/header');
			$this->load->view('subviews/deposit-statement-reports',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function view_statement($id='',$from='',$to=''){

		if ($this->is_validated()){

			$from = (!isset($from) || empty($from)) ? date('Y-m').'-01' : $from;
	        $to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;

			$data['from'] = $from;
			$data['to'] = $to;
			$id = $this->uri->segment(2);

			$data['deposits'] = $this->m->getClientStatements($id,$from,$to);
			$data['settings'] = $this->m->getSettings();

			$this->load->view('layouts/header');
			$this->load->view('subviews/client-statement-report',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function current_deposits_report(){

		if ($this->is_validated()){

			$to   = (!isset($to) || empty($to)) ? date('Y-m-d') : $to;

			$data['to'] = $to;

			$data['deposits'] = $this->m->getCurrentStatementDeposits();
			$data['settings'] = $this->m->getSettings();

			$this->load->view('layouts/header');
			$this->load->view('subviews/current-deposit-reports',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();

		}
	}

	public function total_agents(){

		if($this->is_validated()){

			$data['agents'] = $this->m->getAgents();
			$data['settings'] = $this->m->getSettings();

			$this->load->view('layouts/header');
			$this->load->view('subviews/total-agents',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();
		}
	}

	/*  =================================== PASSWORD RESETS ====================================  */

    public function reset_password($id=''){

		if($this->is_validated()){

			$id = (int)$id;

			$data['users'] = $this->m->getUserByID($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/password-reset',$data);
			$this->load->view('layouts/footer');

		} else {

			$this->login();
		}

	}

	public function resetPassword(){

		$id = $this->input->post('id');

		return $this->m->resetPassword($id);
	}

	/** ===================================== LOGINS & USERS ======================================= */

	public function login(){
		
		$this->load->view('subviews/login1');
	}

	public function logUser(){

		$uid = $this->security->xss_clean($this->input->post('uid'));
		$pswd = md5($this->security->xss_clean($this->input->post('pswd')));

		$do_validate = $this->m->validate($uid,$pswd);

		if ($do_validate->num_rows() > 0) {
			$data = $do_validate->row_array();
			// $biz_id = $data['biz_id'];
			$user_id = $data['id'];
			$uid = $data['uid'];
			$name = $data['fname'];
			$sname = $data['lname'];
			$dept = $data['dept'];
			$sesdata = array(
				// 'biz_id' => $biz_id,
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
			} elseif($this->session->userdata('dept') === '2') {
				redirect(base_url('tellers/index/'));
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

	public function all_users(){

		if ($this->is_validated()){
			$data['accnts'] = $this->m->getUsers();

			$this->load->view('layouts/header');
			$this->load->view('subviews/users',$data);
			$this->load->view('layouts/footer');
		} else {
			$this->login();
		}
	}

	public function new_user(){

		if ($this->is_validated()){

		$this->load->view('layouts/header');
		$this->load->view('subviews/new-user');
		$this->load->view('layouts/footer');

		}else{

			$this->login();

		}
	}

	public function saveUsers(){
		return $this->m->saveUser();
	}

	public function edit_user($id=''){

		if($this->is_validated()){

			$id = (int)$id;

			$data['users'] = $this->m->getUserByID($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/edit-user',$data);
			$this->load->view('layouts/footer');
		} else {
			$this->login();
		}
	}

	public function updUser(){

		$id = $this->input->post('id');

		return $this->m->updateUser($id);
	}

	public function activate_user($id=''){

		if($this->is_validated()){

			$id = (int)$id;

			$data['users'] = $this->m->getUserByID($id);

			$this->load->view('layouts/header');
			$this->load->view('subviews/activate-user',$data);
			$this->load->view('layouts/footer');
		} else {
			$this->login();
		}
	}

	public function upUser(){

		$id = $this->input->post('id');

		return $this->m->activateUser($id);
	}

	public function departments(){

		if ($this->is_validated()){
			$data['depts'] = $this->m->getDept();

			$this->load->view('layouts/header');
			$this->load->view('subviews/departments',$data);
			$this->load->view('layouts/footer');
		} else {
			$this->login();
		}
	}

	public function saveDept(){
		return $this->m->saveDept();
	}

	/** ======================================== USSD APP ============================================ */
	// ACTUAL CALLBACK
	public function callback(){

        $MSISDN = $_GET['msisdn'];
        $SESSION_ID =$_GET['sessionid']; 
        $NETWORKID= $_GET['network']; 
        $MODE = $_GET['mode'];
        $DATA = $_GET['userdata'];
        $USERNAME= 'techimage';
        $TRAFFIC_ID= $_GET['trafficid'];
        $OTHER= $_GET['other'];
        // $LEVELS= $_GET['level'];
            // $level = explode("*", $DATA);
			$nums = $this->db->where('assigned_no',$MSISDN)->get('agents')->num_rows();
			$agent_num = $this->db->where('assigned_no',$MSISDN)->get('agents')->result();
            //STEP ONE CHECK IF ITS START OF SESSION
            if ($MODE == "start" AND $nums) {
                $OTHER = "agent-code";
                $RESPONSE_DATA = "$NETWORKID|MORE|$MSISDN|$SESSION_ID|Great 15 Susu Services^Welcome {$agent_num[0]->fname} {$agent_num[0]->lname}^1. Make Deposit^2. Check today's collections|$USERNAME |$TRAFFIC_ID|$OTHER";
                $rest = $this->db->where('msisdn',$MSISDN)->get('ussd_trans')->num_rows(); //check to see if number exists in database

                if ($rest==0) {

                    $trans_id = mt_rand(00000,99999);
                    
                    $info = array(
                    'network_id' => $NETWORKID,
                    'trans_id' => $trans_id,
                    'session_id' => $SESSION_ID,
                    'msisdn' => $MSISDN,
                    'status' => 'new',
                    'created_at' => date('Y-m-d H:i:s')
                    );

                    $this->db->insert('ussd_trans',$info);
                    
                }

				$client_ref = mt_rand(000000,999999);
                $tran = array(

                    'client_ref' => $client_ref,
                    'network_id' => $NETWORKID,
                    'session_id' => $SESSION_ID,
                    'msisdn' => $MSISDN,
                    'trans_status' => 'new',
                    'created_at' => date('Y-m-d H:i:s')

                );
                $this->db->insert('transactions',$tran);

				// CAPTURE ALL HITS INTO THE TRANSACTION COUNT TABLE

                $tranS = array(

                    'trans_id' => $client_ref,
                    'network_id' => $NETWORKID,
                    'session_id' => $SESSION_ID,
                    'msisdn' => $MSISDN,
                    'created_at' => date('Y-m-d H:i:s')

                );
                $this->db->insert('trans_count',$tranS);

            //SECOND STEP TO CAPTURE AGENT ACCOUNT NUMBER

            }elseif($OTHER=="agent-code" AND $DATA=="1"){

                $OTHER = "customer-account";
                    
                $RESPONSE_DATA = "$NETWORKID|MORE|$MSISDN|$SESSION_ID|Kindly enter your customer account number|$USERNAME |$TRAFFIC_ID|$OTHER";

            }elseif($OTHER=="agent-code" AND $DATA=="2"){

                $OTHER = "accnt-rev";

                $rest = $this->db->where('msisdn',$MSISDN)->where('created_at >= CURDATE()')->select_sum('dep_amnt')->get('transactions')->result();

				$cash = number_format((float)$rest[0]->dep_amnt);

                $RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Revenue collected for today is GHS {$cash} thank you!|$USERNAME |$TRAFFIC_ID|$OTHER";

            }elseif($OTHER=="customer-account") {

                $accnt = (float)$DATA;
				$agent_code = $this->db->where('assigned_no',$MSISDN)->get('agents')->result();
                $cust = $this->db->where('account_no',$accnt)->get('clientele')->result();
                $cust_inf = $this->db->where('agent_id',$agent_code[0]->agent_id)->where('account_no',$accnt)->get('clientele')->num_rows();

                $OTHER = "deposit-amount";

                if($cust_inf){

                    $this->db->where('session_id',$SESSION_ID)->set('account_no',$cust[0]->account_no)->update('transactions');
                    
					$this->db->where('session_id',$SESSION_ID)->set('agent_ref',$cust[0]->agent_id)->update('transactions');
                    
                    $RESPONSE_DATA = "$NETWORKID|MORE|$MSISDN|$SESSION_ID|Enter deposit amount for {$cust[0]->fname} {$cust[0]->lname} - Account #: {$cust[0]->account_no}|$USERNAME |$TRAFFIC_ID|$OTHER";

                } else{

                    $RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Wrong Customer Account Number or Customer Account Number not linked to your agent !!!^Dial *800*773# to retry with correct account number|$USERNAME |$TRAFFIC_ID|$OTHER";
                }

            }elseif ($OTHER=="deposit-amount") {

                $deps = number_format((float)$DATA,2);

                $OTHER = "deposit-confirm";

                $amnt = $this->db->where('session_id',$SESSION_ID)->get('transactions')->result();

                $RESPONSE_DATA = "$NETWORKID|MORE|$MSISDN|$SESSION_ID|Deposit GHS $deps into account #: {$amnt[0]->account_no}^1. Yes^ 2. No|$USERNAME |$TRAFFIC_ID|$OTHER";

                $this->db->where('session_id',$SESSION_ID)->set('dep_amnt',$DATA)->update('transactions');

            }elseif ($OTHER=="deposit-confirm" AND $DATA == "1") {

                $this->db->where('transactions.session_id',$SESSION_ID);
                $this->db->select('transactions.*,clientele.account_no,clientele.fname,clientele.lname');
                $this->db->join('clientele','clientele.account_no = transactions.account_no','left');
                $conf = $this->db->get('transactions')->result();

                $deposit = number_format($conf[0]->dep_amnt,2);

                $RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Customer E-receipt!!^^Account #:{$conf[0]->account_no}^Client:{$conf[0]->fname} {$conf[0]->lname}^Deposit Amount: GHS{$deposit}^^Thank you|$USERNAME |$TRAFFIC_ID|$OTHER";
                
				$this->db->where('session_id',$SESSION_ID)->set('trans_status','complete')->update('transactions');
				$this->db->where('trans_status','new')->delete('transactions'); //Delete all uncompleted transactions

				$trans = $this->db->where('session_id',$SESSION_ID)->get('transactions')->result();

				$cl = $this->db->where('account_no',$trans[0]->account_no)->get('clientele')->result();

				$main_bal = (float)$cl[0]->account_bal;
				$deps = (float)$trans[0]->dep_amnt;

				$bals = (float)$main_bal + (float)$deps;

				$this->db->where('account_no',$trans[0]->account_no)->set('account_bal',(float)$bals)->update('clientele');

                // Bring SMS script here
				// $this->sendUSSDSMS();
            
            }elseif ($OTHER=="deposit-confirm" AND $DATA == "2") {

                // $OTHER = "deposit-failed";
                $RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|You cancelled this session, dial *800*773# to start again|$USERNAME |$TRAFFIC_ID|$OTHER";


            }else{

                $RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|General Information!!!^^You are not subscribed to this service, contact support for help.|$USERNAME |$TRAFFIC_ID|$OTHER";

            }

            echo $RESPONSE_DATA; 
    }
	// REFACTORED CALL BACK WITH 2 STEPS
	public function callbacker(){

        $MSISDN = $_GET['msisdn'];
        $SESSION_ID =$_GET['sessionid']; 
        $NETWORKID= $_GET['network']; 
        $MODE = $_GET['mode'];
        $DATA = $_GET['userdata'];
        $USERNAME= 'techimage';
        $TRAFFIC_ID= $_GET['trafficid'];
        $OTHER= $_GET['other'];
        // $LEVELS= $_GET['level'];
            // $level = explode("*", $DATA);
			$nums = $this->db->where('assigned_no',$MSISDN)->get('agents')->num_rows();
			$agent_num = $this->db->where('assigned_no',$MSISDN)->get('agents')->result();
            //STEP ONE CHECK IF ITS START OF SESSION
            if ($MODE == "start" AND $nums) {
                $OTHER = "customer-account";
                $RESPONSE_DATA = "$NETWORKID|MORE|$MSISDN|$SESSION_ID|Great 15 Susu Services^Welcome {$agent_num[0]->fname} {$agent_num[0]->lname}^Kindly enter customer account number to proceed|$USERNAME |$TRAFFIC_ID|$OTHER";
                $rest = $this->db->where('msisdn',$MSISDN)->get('ussd_trans')->num_rows(); //check to see if number exists in database

                if ($rest==0) {

                    $trans_id = mt_rand(00000,99999);
                    
                    $info = array(
                    'network_id' => $NETWORKID,
                    'trans_id' => $trans_id,
                    'session_id' => $SESSION_ID,
                    'msisdn' => $MSISDN,
                    'status' => 'new',
                    'created_at' => date('Y-m-d H:i:s')
                    );

                    $this->db->insert('ussd_trans',$info);
                    
                }

				$client_ref = mt_rand(000000,999999);
                $tran = array(

                    'client_ref' => $client_ref,
                    'network_id' => $NETWORKID,
                    'session_id' => $SESSION_ID,
                    'msisdn' => $MSISDN,
                    'trans_status' => 'new',
                    'created_at' => date('Y-m-d H:i:s')

                );
                $this->db->insert('transactions',$tran);

				// CAPTURE ALL HITS INTO THE TRANSACTION COUNT TABLE

                $tranS = array(

                    'trans_id' => $client_ref,
                    'network_id' => $NETWORKID,
                    'session_id' => $SESSION_ID,
                    'msisdn' => $MSISDN,
                    'created_at' => date('Y-m-d H:i:s')

                );
                $this->db->insert('trans_count',$tranS);

            //SECOND STEP TO ENTER DEPOSIT AMOUNT

            }elseif($OTHER=="customer-account") {

                $accnt = (float)$DATA;
				$agent_code = $this->db->where('assigned_no',$MSISDN)->get('agents')->result();
                $cust = $this->db->where('account_no',$accnt)->get('clientele')->result();
                $cust_inf = $this->db->where('agent_id',$agent_code[0]->agent_id)->where('account_no',$accnt)->get('clientele')->num_rows();

                $OTHER = "deposit-amount";

                if($cust_inf){

                    $this->db->where('session_id',$SESSION_ID)->set('account_no',$cust[0]->account_no)->update('transactions');
                    
					$this->db->where('session_id',$SESSION_ID)->set('agent_ref',$cust[0]->agent_id)->update('transactions');
                    
                    $RESPONSE_DATA = "$NETWORKID|MORE|$MSISDN|$SESSION_ID|Enter deposit amount for {$cust[0]->fname} {$cust[0]->lname} - Account #: {$cust[0]->account_no}|$USERNAME |$TRAFFIC_ID|$OTHER";

                } else{

                    $RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Wrong Customer Account Number or Customer Account Number not linked to your agent !!!^Dial *800*773# to retry with correct account number|$USERNAME |$TRAFFIC_ID|$OTHER";
                }

            }elseif ($OTHER=="deposit-amount") {

				$deps = number_format((float)$DATA,2);

				$this->db->where('session_id',$SESSION_ID)->set('dep_amnt',$DATA)->update('transactions');

                $this->db->where('transactions.session_id',$SESSION_ID);
                $this->db->select('transactions.*,clientele.account_no,clientele.fname,clientele.lname');
                $this->db->join('clientele','clientele.account_no = transactions.account_no','left');
                $conf = $this->db->get('transactions')->result();

                $deposit = number_format($conf[0]->dep_amnt,2);

                $RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Customer E-receipt!!^^Account #:{$conf[0]->account_no}^Client:{$conf[0]->fname} {$conf[0]->lname}^Deposit Amount: GHS{$deposit}^^Thank you|$USERNAME |$TRAFFIC_ID|$OTHER";
                
				$this->db->where('session_id',$SESSION_ID)->set('trans_status','complete')->update('transactions');
				$this->db->where('trans_status','new')->delete('transactions'); //Delete all uncompleted transactions

				$trans = $this->db->where('session_id',$SESSION_ID)->get('transactions')->result();

				$cl = $this->db->where('account_no',$trans[0]->account_no)->get('clientele')->result();

				$main_bal = (float)$cl[0]->account_bal;
				$deps = (float)$trans[0]->dep_amnt;

				$bals = (float)$main_bal + (float)$deps;

				$this->db->where('account_no',$trans[0]->account_no)->set('account_bal',(float)$bals)->update('clientele');

            }else{

                $RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|General Information!!!^^You are not subscribed to this service, contact support for help.|$USERNAME |$TRAFFIC_ID|$OTHER";

            }

            echo $RESPONSE_DATA; 
    }
	// STRAIGHT DIAL CALL BACK WITH ACCOUNT NUMBER AND DEPOSIT AMOUNT
	public function callbackers(){

		$MSISDN = $_GET['msisdn'];
        $SESSION_ID =$_GET['sessionid']; 
        $NETWORKID= $_GET['network']; 
        $MODE = $_GET['mode'];
        $DATA = $_GET['userdata'];
        $USERNAME= 'techimage';
        $TRAFFIC_ID= $_GET['trafficid'];
        $OTHER= $_GET['other'];

		$inputs = explode('*',trim($DATA));
		$nums = $this->db->where('assigned_no',$MSISDN)->get('agents')->num_rows();

		if ($MODE == "start" AND $nums) {
                $OTHER = "customer-account";
                $RESPONSE_DATA = "$NETWORKID|MORE|$MSISDN|$SESSION_ID|Great 15 Susu Services^Welcome {$agent_num[0]->fname} {$agent_num[0]->lname}^Kindly enter customer account number to proceed|$USERNAME |$TRAFFIC_ID|$OTHER";
                $rest = $this->db->where('msisdn',$MSISDN)->get('ussd_trans')->num_rows(); //check to see if number exists in database

                if ($rest==0) {

                    $trans_id = mt_rand(00000,99999);
                    
                    $info = array(
                    'network_id' => $NETWORKID,
                    'trans_id' => $trans_id,
                    'session_id' => $SESSION_ID,
                    'msisdn' => $MSISDN,
                    'status' => 'new',
                    'created_at' => date('Y-m-d H:i:s')
                    );

                    $this->db->insert('ussd_trans',$info);
                    
                }

				$client_ref = mt_rand(000000,999999);
                $tran = array(

                    'client_ref' => $client_ref,
                    'network_id' => $NETWORKID,
                    'session_id' => $SESSION_ID,
                    'msisdn' => $MSISDN,
                    'trans_status' => 'new',
                    'created_at' => date('Y-m-d H:i:s')

                );
                $this->db->insert('transactions',$tran);

				// CAPTURE ALL HITS INTO THE TRANSACTION COUNT TABLE

                $tranS = array(

                    'trans_id' => $client_ref,
                    'network_id' => $NETWORKID,
                    'session_id' => $SESSION_ID,
                    'msisdn' => $MSISDN,
                    'created_at' => date('Y-m-d H:i:s')

                );
                $this->db->insert('trans_count',$tranS);

			if(count($inputs) < 3 || $inputs[0] !== '773'){

				$RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Invalid USSD format. Use *800*773*AccountNumber*DepositAmount#|$USERNAME |$TRAFFIC_ID|$OTHER";
				return;
			}
			// Extract parameters from USSD
			$UserAccount = isset($inputs[1]) ? $inputs[1] : '';
			$Amount = isset($inputs[2]) ? $inputs[2] : '';
			// Validate inputs
			if(empty($UserAccount) || empty($Amount)){

				$RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Missing USSD parameters. Use *800*773*AccountNumber*DepositAmount#|$USERNAME |$TRAFFIC_ID|$OTHER";
				return;
			}
			// Validate amount in positive figures
			if(is_numeric($Amount) || $Amount <= 0){

				$RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Invalid Amount. Amount must be a positive number|$USERNAME |$TRAFFIC_ID|$OTHER";
				return;
			}
			// Save transaction data into database
			$transData = array(
				'client_ref' => $client_ref,
                'network_id' => $NETWORKID,
                'session_id' => $SESSION_ID,
                'msisdn' => $MSISDN,
                'dep_amnt' => (float)$Amount,
                'trans_status' => 'completed'
			);

			if($this->m->saveUSSDTrans($SESSION_ID,$transData)){

				$RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Data saved successfully!!!^User Account : {$userAccount}^Deposit Amount: {$Amount}|$USERNAME |$TRAFFIC_ID|$OTHER";

			}else {

				$RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|Error saving data, try again with *800*773*UserAccount*DepositAmount#|$USERNAME |$TRAFFIC_ID|$OTHER";

			}

		}else {

			$RESPONSE_DATA = "$NETWORKID|END|$MSISDN|$SESSION_ID|General Information!!!^^You are not subscribed to this service, contact support for help.|$USERNAME |$TRAFFIC_ID|$OTHER";

        }

        echo $RESPONSE_DATA;
	}

		// ONE STRING USSD CODE WITH ACCOUNT NUMBER AND DEPOSIT AMOUNT
		public function callbacksss() {
            // Sanitize all input parameters
            $msisdn = $this->input->get('msisdn', TRUE);
            $sessionId = $this->input->get('sessionid', TRUE);
            $networkId = $this->input->get('network', TRUE);
            $mode = $this->input->get('mode', TRUE);
            $userData = $this->input->get('userdata', TRUE);
            $trafficId = $this->input->get('trafficid', TRUE);
            $other = $this->input->get('other', TRUE);
            $username = 'techimage';
            
            try {
                // Validate required parameters
                if (empty($msisdn)) throw new Exception("Missing MSISDN");
                if (empty($sessionId)) throw new Exception("Missing Session ID");
                if (empty($networkId)) throw new Exception("Missing Network ID");

                // Get agent information
                $agent = $this->get_agent_by_msisdn($msisdn);
                if (!$agent) throw new Exception("Agent not registered");

                if ($mode === "start") {
                    $response = $this->process_shortcode($agent, $msisdn, $sessionId, $networkId, $userData, $username, $trafficId);
                } else {
                    $response = $this->build_response($networkId, 'END', $msisdn, $sessionId, 
                        "Invalid request. Please use *800*773*AccountNumber*Amount# format",
                        $username, $trafficId, $other
                    );
                }
            } catch (Exception $e) {
                $response = $this->build_response($networkId, 'END', $msisdn, $sessionId, 
                    "Error: " . $e->getMessage(),
                    $username, $trafficId, $other ?? ''
                );
            }

            echo $response;
        }

        private function get_agent_by_msisdn($msisdn) {
            $this->db->where('assigned_no', $msisdn);
            return $this->db->get('agents')->row();
        }

        private function process_shortcode($agent, $msisdn, $sessionId, $networkId, $userData, $username, $trafficId) {
            // Parse USSD input (format: 773*AccountNumber*Amount)
            $inputs = explode('*', trim($userData));
            
            // Validate USSD format
            if (count($inputs) < 4 || $inputs[0] !== '800' || $inputs[1] !== '773') {
                return $this->build_response($networkId, 'END', $msisdn, $sessionId, 
                    "Invalid format. Use *800*773*AccountNumber*Amount#",
                    $username, $trafficId, 'start'
                );
            }

            // Extract parameters
            $accountNumber = trim($inputs[2]);
            $amount = trim($inputs[3]);

            // Validate parameters
            if (empty($accountNumber)) {
                return $this->build_response($networkId, 'END', $msisdn, $sessionId, 
                    "Account number is required",
                    $username, $trafficId, 'start'
                );
            }

            if (!is_numeric((float)$amount) || (float)$amount <= 0) {
                return $this->build_response($networkId, 'END', $msisdn, $sessionId, 
                    "Invalid amount. Must be positive number",
                    $username, $trafficId, 'start'
                );
            }

            // Convert to proper types
            $accountNumber = (string)$accountNumber;
            $amount = (float)$amount;

            // Verify customer account belongs to agent
            $customer = $this->db->where('account_no', $accountNumber)
                                 ->where('agent_id', $agent->agent_id)
                                 ->get('clientele')
                                 ->row();

            if (!$customer) {
                return $this->build_response($networkId, 'END', $msisdn, $sessionId, 
                    "Account not found or not linked to your agent",
                    $username, $trafficId, 'start'
                );
            }

            // Start database transaction
            $this->db->trans_begin();

            try {
                // Generate transaction reference
                $clientRef = mt_rand(100000, 999999);
                
                // Create transaction record
                $this->db->insert('transactions', [
                    'client_ref' => $clientRef,
                    'network_id' => $networkId,
                    'session_id' => $sessionId,
                    'msisdn' => $msisdn,
                    'account_no' => $accountNumber,
                    'agent_ref' => $agent->agent_id,
                    'dep_amnt' => $amount,
                    'trans_status' => 'complete',
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                // Create USSD transaction record
                $this->db->insert('ussd_trans', [
                    'network_id' => $networkId,
                    'trans_id' => mt_rand(10000, 99999),
                    'session_id' => $sessionId,
                    'msisdn' => $msisdn,
                    'status' => 'complete',
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                // Create transaction count record
                $this->db->insert('trans_count', [
                    'trans_id' => $clientRef,
                    'network_id' => $networkId,
                    'session_id' => $sessionId,
                    'msisdn' => $msisdn,
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                // Update customer balance
                $newBalance = (float)$customer->account_bal + (float)$amount;
                $this->db->where('account_no', $accountNumber)
                         ->update('clientele', ['account_bal' => $newBalance]);

                // Commit transaction
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception("Database update failed");
                }
                
                $this->db->trans_commit();

                // Format amounts
                $formattedAmount = number_format($amount, 2);
                $formattedBalance = number_format($newBalance, 2);

                return $this->build_response($networkId, 'END', $msisdn, $sessionId, 
                    "Deposit successful!^\n".
                    "Account: $accountNumber^\n".
                    "Customer: {$customer->fname} {$customer->lname}^".
                    "Amount: GHS $formattedAmount^\n".
                    "New Balance: GHS $formattedBalance^\n".
                    "Thank you!",
                    $username, $trafficId, 'start'
                );

            } catch (Exception $e) {
                $this->db->trans_rollback();
                return $this->build_response($networkId, 'END', $msisdn, $sessionId, 
                    "Transaction failed: " . $e->getMessage(),
                    $username, $trafficId, 'start'
                );
            }
        }

        private function build_response($network, $type, $msisdn, $session, $message, $username, $traffic, $other) {
            $cleanMessage = str_replace(["\r", "\n"], ['', '^'], $message);
            return "$network|$type|$msisdn|$session|$cleanMessage|$username|$traffic|$other";
        }

		// REDDE ONLINE PAYMENTS API
		public function reddePayments(){

			$amount = 1;

			$charge = 0.03;

			$actuals = $amount + ($amount * $charge);

			// Initialize cURL session
			$ch = curl_init();

			// Set the URL
			curl_setopt($ch, CURLOPT_URL, 'https://api.reddeonline.com/v1/receive/');

			// Set the request method to POST
			curl_setopt($ch, CURLOPT_POST, true);

			// Prepare the JSON payload
			$data = [
				'amount' => (float)$actuals,
				'appid' => 1210,
				'clientreference' => '20250629',
				'clienttransid' => 'USSD111',
				'description' => 'Proteus Tester',
				'nickname' => 'wigal',
				'paymentoption' => 'MTN',
				'walletnumber' => '233245351941'
			];
			$payload = json_encode($data);

			// Set the POST body with JSON payload
			curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);

			// Set HTTP headers
			$headers = [
				'Accept: */*',
				'ApiKey: yqVntG8M2L6HG9TwVBqL6qu6qWgH4X9fGPxanGYpKvG6NUaYeP',
				'Content-Type: application/json',
				'Host: api.reddeonline.com'
			];
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

			// Return response as a string instead of outputting
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

			// Execute the request and capture the response
			$response = curl_exec($ch);

			// Check for errors
			if (curl_errno($ch)) {
				echo 'Error: ' . curl_error($ch);
			} else {
				// Process the response
				echo $response;
			}

			// Close cURL session
			curl_close($ch);

		}

	// MAIN CALLBACK FOR USSD
	public function callbacks(){

		header('Content-Type: application/json');

		$info = json_decode('php://input');

		$data = array(

			'trans_id' => $info[0]['transactionId'],
			'client_ref' => $info[0]['refNo'],
			'msisdn' => $info[0]['msisdn'],
			'pay_amount' => $info[0]['fee'],
			'network' => $info[0]['network'],
			'trans_status' => $info[0]['transactionStatus'],
			'description' => $info[0]['message'],
			'pay_date' => date('Y-m-d H:i:s')

		);
		$this->db->insert('transactions',$dta);
	}

	// SMS FOR CUSTOMER RECEIPT FOR DEPOSITS MADE
	public function sendSMS(){

		// $apikey = '6084372178_30e0621c84bde18610661ca25c789c8fb5486026a366d39176954d0d1274c408';
		$apikey = '6378305166_87f4ee482eb96134285cdcfde10d9c254667af09f9962aa75364bddf4ca76c0a';

		$payload = [
		'sender' => 'Great15SuSu',
		'message' => 'Great 15 SuSu Service testing SMS for USSD',
		'receipients' => '233245351941'
		];

		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://api.pilosms.com/v1/send-message?apikey=$apikey",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 1.10,
			CURLOPT_TIMEOUT => 1.0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_POSTFIELDS => $payload,
		));


		$response = curl_exec($curl);

		curl_close($curl);
		var_dump($response);


	}
	 
	//  UMB MOBILE MONEY TESTER
	public function umbMoMo(){

		// API Configuration
        $apiKey = 'b604d6a098cb4a608db2b59727ffa53a';
        $endpointUrl = 'https://api.myumbbank.com/wallettobank/v1/collect';

        // Sample data - replace these with actual values
        $phone = '233245351941';  // Customer MSISDN (e.g., 233544123456)
        $amount = 10.00;         // Transaction amount

        // Prepare payload
        $payload = [
            "customerNumber" => $phone,
            "channel" => "mtn-gh",
            "amount" => $amount,
            "callbackUrl" => "https://great15.suiteposgh.com/callbacks",
            "description" => "Payment for Account: 2024102",
            "clientReference" => "USSD_" . time()
        ];

        // Initialize cURL session
        $ch = curl_init($endpointUrl);

        // Set headers
        $headers = [
            'Ocp-Apim-Subscription-Key: ' . $apiKey,
            'Content-Type: application/json',
            'Accept: application/json'
        ];

        // Set cURL options
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_SSL_VERIFYPEER => true,      // Keep enabled in production
            CURLOPT_TIMEOUT => 30,                // Timeout in seconds
            CURLOPT_FAILONERROR => false          // To get HTTP status even on failure
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
		// var_dump($response);

        // Handle API response
        if ($httpCode == 200) {
            return "Payment request sent. Approve on your phone to complete.";
        } else {
            log_message('error', "UMB API Error: HTTP $httpCode - $response");
            return "Failed to initiate payment. Try again later.";
        }
	}

	

	private function initiatePayment($phone, $accountNumber) {
        // $url = 'https://api.myumbbank.com/mobilemoney/test/v1/requestpayment';
		$url = 'https://api.myumbbank.com/wallettobank/v1/collect';
		$apiKey = 'b604d6a098cb4a608db2b59727ffa53a';
        $amount = 3; // Fixed amount (adjust as needed)
        
        $payload = [
            "customerNumber" => $phone,
            "channel"       => "mtn-gh",
            "amount"        => $amount,
            "callbackUrl" => "https://yourdomain.com/callback",
            "description"   => "Payment for Account: $accountNumber",
            "clientReference" => "USSD_" . time()
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: b604d6a098cb4a608db2b59727ffa53a', // ADD YOUR API KEY HERE
				'Ocp-Apim-Subscription-Key: ' . $apiKey
            ],
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Handle API response
        if ($httpCode == 200) {
            return "Payment request sent. Approve on your phone to complete.";
        } else {
            log_message('error', "UMB API Error: HTTP $httpCode - $response");
            return "Failed to initiate payment. Try again later.";
        }
    }

	

	public function clients_import(){

		if ($this->is_validated()){

			$this->load->view('layouts/header');
			$this->load->view('subviews/import-clients');
			$this->load->view('layouts/footer');

		} else {
			$this->login();
		}
	}

	public function import_clients(){

			$file_mimes = array(
				'application/octet-stream', 
				'application/vnd.ms-excel', 
				'application/x-csv', 
				'text/x-csv', 
				'text/csv', 
				'application/csv', 
				'application/excel', 
				'application/vnd.msexcel', 
				'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
			);
	
			if(isset($_FILES['uploadFile']['name']) && in_array($_FILES['uploadFile']['type'], $file_mimes)) {
	
				$array_file = explode('.', $_FILES['uploadFile']['name']);
				$extension  = end($array_file);
	
				if('csv' == $extension) {
					$reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
				}elseif('xls' == $extension) {
					$reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
				} else {
					$reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
				}
	
				$spreadsheet = $reader->load($_FILES['uploadFile']['tmp_name']);
				$sheet_data  = $spreadsheet->getActiveSheet(0)->toArray();
				// $sheetcount = count($sheet_data);
				// $array_data  = [];

				// Prepare the data for insertion
				$array_data = [];
				foreach ($sheet_data as $row) {
					$array_data[] = [
						'account_no' => $row[0],
						'fname'      => $row[1],
						'contact_no' => $row[2],
						'agent_id' => $row[3],
						'created_at' => date('Y-m-d H:i:s')
					];
				}

				// Insert all data in one go for better performance
				if (!empty($array_data)) {
					$this->m->insert_client_import($array_data);
				}
				
				redirect(base_url('client-lists/'));
			}
	}

	/** ======================================== SETTINGS ============================================ */

	public function app_settings(){

		if($this->is_validated()){

		$data['apps'] = $this->m->getSettings();

		$this->load->view('layouts/header');
		$this->load->view('subviews/app-settings',$data);
		$this->load->view('layouts/footer');

		} else {
			$this->login();
		}
	}

	public function saveSettings(){

		return $this->m->appSettings();
	}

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
		print_r($this->display_accounts());

		// print_r($this->m->getLastID());
		// Sprint_r($this->tester());
	}
}
