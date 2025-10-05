<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_m extends CI_Model{

    /*==================================== USER LOGIN VALIDATION =====================================*/ 

    // THIS FUNCTION LOGS USERS INTO THE SYSTEM ===> DO NOT DELETE
    public function validate($uid,$pswd){

        $this->db->where('uid', $uid);
        $this->db->where('pswd', $pswd);
        return $this->db->get('users',1);    
    }
    
    /*======================================== SAVE USSD DATA =====================================*/

    public function saveUSSDTrans($id,$data){

        return $this->db->where('session_id',$id)->update('transactions',$data);

    } 
    /*========================================== SAVE CLIENTS =====================================*/ 
    // GENERIC UPLOADS 
    public function do_upload(){

        $abbr= 'PASSPORT';
        // $url = base_url()."assets/uploads/";
        $image = basename($_FILES['image']['name']);
        $image = str_replace('','|',$image);
        $type = explode(".",$image);
        $type = $type[count($type)-1];
        
        if (in_array($type,array('jpg','jpeg','png','gif','pdf','PDF'))){
            $tmppath = "assets/uploads/".$abbr.'-'.mt_rand(0000,9999).".".$type;
            if(is_uploaded_file($_FILES["image"]["tmp_name"])){
                move_uploaded_file($_FILES["image"]["tmp_name"],$tmppath);
                return $tmppath;
            }
        }
    }

    public function saveClient(){

        // $account_no = mt_rand(00000000,99999999);
        $account_no = '202410';

        $data = array(

            // 'account_no' => $account_no,
            'fname' => $this->security->xss_clean($this->input->post('fname')),
            'lname' => $this->security->xss_clean($this->input->post('lname')),
            'residence' => $this->security->xss_clean($this->input->post('residence')),
            'contact_no' => $this->security->xss_clean($this->input->post('contact_no')),
            'gh_card_no' => $this->security->xss_clean($this->input->post('gh_card_no')),
            'emergency_no' => $this->security->xss_clean($this->input->post('emergency_no')),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('clientele',$data);
        $id = $this->db->insert_id();
        $accnt = $account_no.$id;
        $this->db->where('id',$id)->set('account_no',$accnt)->update('clientele');
        redirect(base_url('client-lists/'));
    }

    public function getClients(){

        $this->db->order_by('id','ASC');
        return $this->db->get('clientele')->result();
    }

    public function getClientForUpdate($id){

        $this->db->select('clientele.*,agents.agent_id as aid, agents.fname as f, agents.lname as l');
        $this->db->join('agents','agents.agent_id = clientele.agent_id','left');
        return $this->db->where('clientele.id',$id)->get('clientele')->result();
    }

    public function updateClient($id){

        $this->db->where('id',$id);

        $data = array(

            'fname' => $this->security->xss_clean($this->input->post('fname')),
            'lname' => $this->security->xss_clean($this->input->post('lname')),
            'residence' => $this->security->xss_clean($this->input->post('residence')),
            'contact_no' => $this->security->xss_clean($this->input->post('contact_no')),
            'gh_card_no' => $this->security->xss_clean($this->input->post('gh_card_no')),
            'emergency_no' => $this->security->xss_clean($this->input->post('emergency_no')),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->update('clientele',$data);
        redirect(base_url('client-lists/'));
    }

    public function insert_client_import($data){

        $this->db->insert_batch('clientele', $data);
    }

    public function deleteAccount($id){

        $this->db->where('id',$id)->delete('clients');

        redirect(base_url('client-lists/'));

    }

    public function getAgentForUpdate($id){

        return $this->db->where('agent_id',$id)->get('agents')->result();
    }

    public function updateAgentCode($id){

        $this->db->where('id',$id);

        $inf = array(

            'agent_id' => $this->security->xss_clean($this->input->post('agent_id')),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->update('clientele',$inf);
        redirect(base_url('client-lists/'));
    }

    /*========================================== SAVE AGENTS =====================================*/

    public function saveAgent(){

        $data = array(

            'fname' => $this->security->xss_clean($this->input->post('fname')),
            'lname' => $this->security->xss_clean($this->input->post('lname')),
            'residential' => $this->security->xss_clean($this->input->post('residence')),
            'contact_no' => $this->security->xss_clean($this->input->post('contact_no')),
            'assigned_no' => $this->security->xss_clean($this->input->post('assigned_no')),
            'gh_card_no' => $this->security->xss_clean($this->input->post('gh_card_no')),
            'emergency_no' => $this->security->xss_clean($this->input->post('emergency_no')),
            'agent_cat' => $this->security->xss_clean($this->input->post('agent_cat')),
            'image' => $this->do_upload(),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('agents',$data);
        $id = $this->db->insert_id();
        $this->db->where('id',$id)->set('agent_id',date('m').$id)->update('agents');
        redirect(base_url('agent-lists/'));
    }

    public function getAgents(){

        $this->db->select('agents.*,agent_category.id as aid,agent_category.cat_name');
        $this->db->join('agent_category','agent_category.id = agents.agent_cat','left');
        return $this->db->get('agents')->result();
    }

    public function getAgentForUpdates($id){

        return $this->db->where('id',$id)->get('agents')->result();
    }

    public function updateAgent($id){

        $this->db->where('id',$id);

        $data = array(

            'fname' => $this->security->xss_clean($this->input->post('fname')),
            'lname' => $this->security->xss_clean($this->input->post('lname')),
            'residential' => $this->security->xss_clean($this->input->post('residence')),
            'contact_no' => $this->security->xss_clean($this->input->post('contact_no')),
            'assigned_no' => $this->security->xss_clean($this->input->post('assigned_no')),
            'gh_card_no' => $this->security->xss_clean($this->input->post('gh_card_no')),
            'emergency_no' => $this->security->xss_clean($this->input->post('emergency_no')),
            'agent_cat' => $this->security->xss_clean($this->input->post('agent_cat')),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->update('agents',$data);
        redirect(base_url('agent-lists/'));
    }

    public function saveAgentCategory(){

         $data = array(

            'cat_name' => $this->security->xss_clean($this->input->post('cat_name')),
            'cat_desc' => $this->security->xss_clean($this->input->post('cat_desc')),
            'created_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('agent_category',$data);
        redirect(base_url('agent-categories/'));
    }

    public function getAgentCategory(){

        return $this->db->get('agent_category')->result();
    }

    public function getAgentCategoryID($id){

        return $this->db->where('id',$id)->get('agent_category')->result();
    }

    public function updateAgentCategory($id){

        $this->db->where('id',$id);

         $data = array(

            'cat_name' => $this->security->xss_clean($this->input->post('cat_name')),
            'cat_desc' => $this->security->xss_clean($this->input->post('cat_desc'))

        );
        $this->db->update('agent_category',$data);
        redirect(base_url('agent-categories/'));
    }

    public function getAgentCustomers($id,$from,$to){

        $this->db->where("created_at >= '$from' AND created_at <= '$to 23:59:59'");
        return $this->db->where('agent_id',$id)->get('clientele')->result();
        
    }

    /*======================================== DEPOSITS ==========================================*/

    public function getDeposits(){

        return $this->db->get('deposits')->result();

    }


    public function saveDeposit(){

        $inf = array(
            
            'account_no' => $this->security->xss_clean($this->input->post('account_no')),
            'agent_id' => $this->security->xss_clean($this->input->post('agent_id')),
            'deposit_amnt' => $this->security->xss_clean($this->input->post('deposit_amnt')),
            'deposit_ref' => $this->security->xss_clean($this->input->post('deposit_ref')),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('deposits',$inf);
        redirect(base_url('deposit-lists/'));
    }

    public function getDepositByID($id){

        return $this->db->where('id',$id)->get('deposits')->result();

    }

    public function updateDeposit($id){

        $this->db->where('id',$id);
        $inf = array(
            
            'account_no' => $this->security->xss_clean($this->input->post('account_no')),
            'agent_id' => $this->security->xss_clean($this->input->post('agent_id')),
            'deposit_amnt' => $this->security->xss_clean($this->input->post('deposit_amnt')),
            'deposit_ref' => $this->security->xss_clean($this->input->post('deposit_ref')),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->update('deposits',$inf);
        redirect(base_url('deposit-lists/'));
    }

    /*======================================== WITHDRAWALS =============================================*/

    public function getClientByID($id){

        return $this->db->where('account_no',$id)->get('clientele')->result();
    }

    public function updateAccounts(){

        $this->db->select('transactions.*,SUM(dep_amnt) as deps');
		$this->db->group_by('account_no','asc');
		$rest = $this->db->get('transactions')->result();

		foreach($rest as $rt){
			$this->db->where('account_no',$rt->account_no);
			$this->db->set('account_bal',$rt->deps);
			$this->db->update('clientele');
		}
		redirect(base_url('client-lists/'));
    }

    public function saveWithdrawal($id){

        $w_amnt = $this->security->xss_clean($this->input->post('w_amnt'));

        $acc = $this->db->where('id',$id)->get('clientele')->result();

        $bals = (float)$acc[0]->account_bal;

        $withdraws = (float)$bals - (float)$w_amnt;

        $inf = array(

            'account_no' => $acc[0]->account_no,
            'main_bals' => (float)$bals,
            'w_amnt' => (float)$w_amnt,
            'bals' => (float)$withdraws,
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->insert('withdrawals',$inf);

        $this->db->where('id',$id)->set('account_bal',(float)$withdraws)->update('clientele');

        redirect(base_url('client-lists/'));
    }

    public function getWithdrawals($from,$to){

        $this->db->select('withdrawals.*,clientele.id as cid,clientele.account_no as cno,clientele.agent_id,clientele.fname,clientele.lname,clientele.account_bal');
        $this->db->where("withdrawals.created_at >= '$from' AND withdrawals.created_at <= '$to 23:59:59'");
        $this->db->join('clientele','clientele.account_no = withdrawals.account_no','left');
        return $this->db->get('withdrawals')->result();
    }

    /*======================================== COMMISSIONS ==========================================*/

    public function calculateCommission($customer_id) {
        // Fetch deposits for this customer
        $deposits = $this->db->select('dep_amnt, created_at')
                             ->where('account_no', $customer_id)
                             ->order_by('created_at', 'ASC')
                             ->get('transactions')
                             ->result();

        if (!$deposits) {
            return null; // no deposits
        }

        // Base deposit (first deposit of the month/cycle)
        $base_deposit = (float) $deposits[0]->dep_amnt;
        $first_date   = new DateTime($deposits[0]->created_at);
        $last_date    = new DateTime(end($deposits)->created_at);

        // Total duration in days
        $days = $first_date->diff($last_date)->days + 1;

        if ($days < 31) {

            $this->session->set_flashdata('msg', 'Deposit days less than a month!!!');
            
            redirect(base_url('client-lists/'));

        }

        // Number of completed 31-day cycles
        $cycles = floor($days / 31);

        // Commission logic
        if ($base_deposit < 100) {
            $commission_rate = 0.50;
        } elseif ($base_deposit >= 100 && $base_deposit < 500) {
            $commission_rate = 0.30;
        } else {
            $commission_rate = 0.15;
        }

        // First cycle (day 31): no extra charge, just deposit
        $first_cycle_commission = $base_deposit;

        // Subsequent cycles (beyond 31 days)
        $extra_cycle_commission = $base_deposit * $commission_rate;
        // $extra_cycle_commission = $base_deposit + ($base_deposit * $commission_rate);

        if ($cycles == 1) {
            $total_commission = $first_cycle_commission;
        } else {
            $total_commission = $first_cycle_commission + ($extra_cycle_commission * ($cycles - 1));
        }

        // Save per-cycle commissions
        for ($i = 1; $i <= $cycles; $i++) {
            $start_date = clone $first_date;
            $start_date->modify('+' . (31 * ($i - 1)) . ' days');
            $end_date = clone $start_date;
            $end_date->modify('+30 days');

            $commission_amount = ($i == 1) ? $first_cycle_commission : $extra_cycle_commission;

            $this->db->replace('commissions', [
                'customer_id'      => $customer_id,
                'cycle_no'         => $i,
                'base_deposit'     => $base_deposit,
                'commission_amount'=> $commission_amount,
                'start_date'       => $start_date->format('Y-m-d'),
                'end_date'         => $end_date->format('Y-m-d'),
            ]);
        }

        // return [
        //     'customer_id' => $customer_id,
        //     'cycles' => $cycles,
        //     'commission_first_cycle' => $first_cycle_commission,
        //     'commission_other_cycles' => $extra_cycle_commission,
        //     'total_commission' => $total_commission,
        //     'note' => 'Commission calculated successfully'
        // ];

        redirect(base_url('commission-summary/'));
    }

    // Cumulative total for all customers
    public function getAllCommissionSummary() {
        return $this->db->select('cu.id as customer_id, cu.fname, cu.lname, cu.account_no, 
                                  COUNT(c.id) as cycles, 
                                  SUM(c.base_deposit) as total_deposits,
                                  SUM(c.commission_amount) as total_commission')
                        ->from('commissions c')
                        ->join('clientele cu', 'cu.account_no = c.customer_id', 'left')
                        ->group_by('cu.id')
                        ->order_by('cu.fname', 'ASC')
                        ->get()
                        ->result();
    }

    // All commission cycles for a single customer
    public function getCustomerCommission($customer_id) {
        return $this->db->select('c.*, cu.fname, cu.lname, cu.account_no')
                        ->from('commissions c')
                        ->join('clientele cu', 'cu.account_no = c.customer_id', 'left')
                        ->where('c.customer_id', $customer_id)
                        ->order_by('c.cycle_no', 'ASC')
                        ->get()
                        ->result();
    }

    /*======================================== REPORTINGS =============================================*/

    public function getAgentsDepositSummary($from,$to){

        $this->db->select('transactions.*,COUNT(transactions.agent_ref) as acount,SUM(transactions.dep_amnt) as deps,agents.id as aid,agents.agent_id,agents.fname,agents.lname');
		$this->db->join('agents','agents.agent_id = transactions.agent_ref','left');
        $this->db->where("transactions.created_at >= '$from' AND transactions.created_at <= '$to 23:59:59'");
        $this->db->group_by('agent_ref');
        $this->db->order_by('deps','DESC');
        return $this->db->get('transactions')->result();
    }

    public function getAgentDeposits($id,$from,$to){

        $this->db->select('transactions.*,agents.id as aid,agents.agent_id,clientele.id as cid,clientele.account_no as cno,clientele.fname,clientele.lname');
		$this->db->join('agents','agents.agent_id = transactions.agent_ref','left');
		$this->db->join('clientele','clientele.account_no = transactions.account_no','left');
        $this->db->where("transactions.created_at >= '$from' AND transactions.created_at <= '$to 23:59:59'");
        $this->db->where('agents.id',$id);
        $this->db->order_by('transactions.created_at','ASC');
        return $this->db->get('transactions')->result();

    }
    // Deposits Statement reports with custom date range
    public function getStatementDeposits($from,$to){

        $this->db->select('transactions.*,agents.id as aid,agents.agent_id,agents.fname as afn,agents.lname as aln,clientele.id as cid,clientele.account_no as cno,clientele.fname,clientele.lname');
		$this->db->join('agents','agents.agent_id = transactions.agent_ref','left');
		$this->db->join('clientele','clientele.account_no = transactions.account_no','left');
        $this->db->where("transactions.created_at >= '$from' AND transactions.created_at <= '$to 23:59:59'");
        $this->db->order_by('created_at','DESC');
        return $this->db->get('transactions')->result();
    }

     // Deposits Statement reports for the day
    public function getCurrentStatementDeposits(){

        $this->db->select('transactions.*,agents.id as aid,agents.agent_id,agents.fname as afn,agents.lname as aln,clientele.id as cid,clientele.account_no as cno,clientele.fname,clientele.lname');
		$this->db->join('agents','agents.agent_id = transactions.agent_ref','left');
		$this->db->join('clientele','clientele.account_no = transactions.account_no','left');
        $this->db->where("transactions.created_at >= CURDATE()");
        // $this->db->group_by('agent_id');
        return $this->db->get('transactions')->result();
    }

    // public function getClientStatement($id,$from,$to){

    //     $this->db->where('clientele.account_no',$id);
    //     $this->db->select('transactions.*,clientele.id as cid,clientele.account_no as cno,clientele.fname,clientele.lname');
	// 	$this->db->join('clientele','clientele.account_no = transactions.account_no','left');
    //     $this->db->where("transactions.created_at >= '$from' AND transactions.created_at <= '$to 23:59:59'");
    //     $this->db->order_by('created_at','DESC');
    //     return $this->db->get('transactions')->result();
    // }

    public function getClientStatements($id,$from,$to){

        $this->db->where('clientele.account_no',$id);
        $this->db->select('withdrawals.*,clientele.id as cid,clientele.account_no as cno,clientele.fname,clientele.lname');
		$this->db->join('clientele','clientele.account_no = withdrawals.account_no','left');
        $this->db->where("withdrawals.created_at >= '$from' AND withdrawals.created_at <= '$to 23:59:59'");
        $this->db->order_by('created_at','DESC');
        return $this->db->get('withdrawals')->result();
    }

    public function deleteUSSDEntry($id,$ag){

        $this->db->where('id',$id);
        $this->db->delete('transactions');

        redirect(base_url('agent-deposit-reports/'.$ag));
    }

    /*==================================================================================================*/


    public function getUsers(){
        
        $this->db->where('depts.id !=','5');
        // $this->db->where('depts.id !=','6');
        $this->db->select('users.*,depts.id as did,depts.dept_name');
        $this->db->join('depts','depts.id = users.dept','left');
        return $this->db->get('users')->result();
        
    }

    public function saveUser(){

        $data = array(
            'fname' => $this->security->xss_clean($this->input->post('fname')),
            'lname' => $this->security->xss_clean($this->input->post('lname')),
            'cnum' => $this->security->xss_clean($this->input->post('cnum')),
            'email' => $this->security->xss_clean($this->input->post('email')),
            'dept' => $this->security->xss_clean($this->input->post('dept')),
            //'branch_id' => $this->security->xss_clean($this->input->post('branch')),
            'uid' => $this->security->xss_clean($this->input->post('uid')),
            'pswd' => md5($this->security->xss_clean($this->input->post('pswd'))),
            'created_at' => date('Y-m-d H:i:s') 
        );
        $this->db->insert('users', $data);
        redirect(base_url('all-users/'));
    }

    public function updateUser($id){

        $this->db->where('id',$id);

        $data = array(
            'fname' => $this->security->xss_clean($this->input->post('fname')),
            'lname' => $this->security->xss_clean($this->input->post('lname')),
            'cnum' => $this->security->xss_clean($this->input->post('cnum')),
            'uid' => $this->security->xss_clean($this->input->post('email')),
            'dept' => $this->security->xss_clean($this->input->post('dept')),
            'latest_update' => date('Y-m-d H:i:s') 
        );

        $this->db->update('users',$data);
        redirect(base_url('all-users/'));

    }

    public function activateUser($id){

        $this->db->where('id',$id);

        $data = array(
            'fname' => $this->security->xss_clean($this->input->post('fname')),
            'lname' => $this->security->xss_clean($this->input->post('lname')),
            'priv' => $this->security->xss_clean($this->input->post('priv')),
            'latest_update' => date('Y-m-d H:i:s') 
        );

        $this->db->update('users',$data);
        redirect(base_url('all-users/'));

    }

    public function resetPassword($id){

        $this->db->where('id',$id);

        $data = array(
            'pswd' => md5($this->security->xss_clean($this->input->post('pswd'))),
            'latest_update' => date("Y-m-d H:i:s")
        );

        $this->db->update('users',$data);
        redirect(base_url('all-users/'));
    }

    public function resetUserPassword($id){

        $this->db->where('id',$id);
        
        $data = array(
            'pswd' => md5($this->security->xss_clean($this->input->post('pswd'))),
            'latest_update' => date("Y-m-d H:i:s")
        );

        $this->db->update('users',$data);
        redirect(base_url('users/order/'));
    }

    public function appSettings(){

        $data = array(
            'name' => $this->security->xss_clean($this->input->post('name')),
            'address' => $this->security->xss_clean($this->input->post('address')),
            'cnum' => $this->security->xss_clean($this->input->post('cnum')),
            'email' => $this->security->xss_clean($this->input->post('email')),
            'c_person' => $this->security->xss_clean($this->input->post('c_person')),
            'location' => $this->security->xss_clean($this->input->post('location')),
            'created_at' => date('Y-m-d H:i:s')
        );
        $this->db->update('company', $data);
        redirect(base_url('app-settings/'));

    }
    
    public function getSettings(){

        return $this->db->get('company')->result();

    }

    public function getUserByID($id=''){

        $this->db->where('id',$id);
        return $this->db->get('users')->result();
    }
}

;?>