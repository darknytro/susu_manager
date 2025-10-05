<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Teller_m extends CI_Model{

    /*==================================== USER LOGIN VALIDATION =====================================*/ 

    // THIS FUNCTION LOGS USERS INTO THE SYSTEM ===> DO NOT DELETE
    public function validate($uid,$pswd){

        $this->db->where('uid', $uid);
        $this->db->where('pswd', $pswd);
        return $this->db->get('users',1);    
    }

    
    /*========================================== CUSTOMERS ==========================================*/

    public function saveCustomer(){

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
        redirect(base_url('tellers/customer-lists/'));
    }

    public function getCustomers(){

        $this->db->order_by('id','ASC');
        return $this->db->get('clientele')->result();
    }

    public function getCustomerByID($id){

        return $this->db->where('id',$id)->get('clientele')->result();
    }

    public function getCustomerForUpdate($id){

        $this->db->select('clientele.*,agents.agent_id as aid, agents.fname as f, agents.lname as l');
        $this->db->join('agents','agents.agent_id = clientele.agent_id','left');
        return $this->db->where('clientele.id',$id)->get('clientele')->result();
    }

    public function updateCustomer($id){

        $this->db->where('id',$id);

        $data = array(

            'fname' => $this->security->xss_clean($this->input->post('fname')),
            'lname' => $this->security->xss_clean($this->input->post('lname')),
            'residence' => $this->security->xss_clean($this->input->post('residence')),
            'contact_no' => $this->security->xss_clean($this->input->post('contact_no')),
            'gh_card_no' => $this->security->xss_clean($this->input->post('gh_card_no')),
            'emergency_no' => $this->security->xss_clean($this->input->post('emergency_no')),
            'agent_id' => $this->security->xss_clean($this->input->post('agent_id')),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->update('clientele',$data);
        redirect(base_url('tellers/customer-lists/'));
    }

    /*========================================== DEPOSITS ==========================================*/ 

    public function getDeposits(){

        return $this->db->get('deposits')->result();

    }

    public function saveDeposit($id){
        // Start DB transaction
        $this->db->trans_start();

        // Clean input once
        $account_no  = $this->security->xss_clean($this->input->post('account_no'));
        $agent_id    = $this->security->xss_clean($this->input->post('agent_id'));
        $deposit_amnt = (float) $this->security->xss_clean($this->input->post('dep_amnt'));
        $deposit_ref  = $this->security->xss_clean($this->input->post('dep_ref'));

        // 1. Insert into deposits
        $depositData = [
            'account_no'   => $account_no,
            'agent_id'     => $agent_id,
            'deposit_amnt' => $deposit_amnt,
            'deposit_ref'  => $deposit_ref,
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s')
        ];
        $this->db->insert('deposits', $depositData);

        // 2. Insert into transactions
        $transactionData = [
            'client_ref'   => random_int(100000, 999999),
            'account_no'   => $account_no,
            'agent_ref'    => $agent_id,
            'session_id'   => random_int(100000000, 999999999),
            'msisdn'       => 'internal_deposit',
            'network_id'   => 'teller',
            'dep_amnt'     => $deposit_amnt,
            'trans_status' => 'complete',
            'created_at'   => date('Y-m-d H:i:s')
        ];
        $this->db->insert('transactions', $transactionData);

        // 3. Update customer balance
        $customer = $this->db->where('id', $id)->get('clientele')->row();

        if ($customer) {
            $new_balance = (float)$customer->account_bal + $deposit_amnt;
            $this->db->where('id', $id)->update('clientele', [
                'account_bal' => $new_balance,
                'updated_at'  => date('Y-m-d H:i:s')
            ]);
        }

        // Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            // Transaction failed → rollback
            $this->session->set_flashdata('error', 'Deposit failed. Please try again.');
        } else {
            $this->session->set_flashdata('success', 'Deposit successful.');
        }

        redirect(base_url('tellers/customer-lists/'));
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
        redirect(base_url('tellers/customer-lists/'));
    }

    /*================================ CUSTOMER STATEMENT & OTHERS =================================*/

     // Get monthly deposits for one year
    public function getMonthlyDeposits($id, $yr)
    {
        $this->db->select('MONTH(created_at) as month, SUM(dep_amnt) as total');
        $this->db->from('transactions');
        $this->db->where('account_no', $id);
        $this->db->where('YEAR(created_at)', $yr);
        $this->db->group_by('MONTH(created_at)');
        return $this->db->get()->result();
    }

    // Get all deposits for a specific month
    public function getDepositsByMonth($id, $yr, $month)
    {
        return $this->db->where('account_no', $id)
                    ->where('YEAR(created_at)', $yr)
                    ->where('MONTH(created_at)', $month)
                    ->get('transactions')->result();
    }

    public function saveCustomerWithdrawal($account_no){

        $this->db->trans_start();

        // Clean input once
        $account_no    = $account_no;
        $withdraw_amnt = (float) $this->security->xss_clean($this->input->post('withdrawal_amount'));
        $withdraw_ref  = $this->security->xss_clean($this->input->post('withdrawal_ref'));

        // Get customer info
        $customer = $this->db->where('account_no', $account_no)->get('clientele')->row();

        // Check sufficient balance
        if ($withdraw_amnt > (float)$customer->account_bal) {
            $this->session->set_flashdata('error', 'Insufficient balance.');
            redirect(base_url('tellers/customer-lists/'));
            return;
        }

        // 1. Insert into withdrawals table
        $new_balance = (float)$customer->account_bal - $withdraw_amnt;
        $withdrawData = [
            'account_no'    => $account_no,
            'main_bals'      => (float)$customer->account_bal,
            'w_amnt' => $withdraw_amnt,
            'bals'  => $new_balance,
            'with_ref'  => $withdraw_ref,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s')
        ];
        $this->db->insert('withdrawals', $withdrawData);

        // 3. Update customer balance
        $this->db->where('account_no', $account_no)->update('clientele', [
            'account_bal' => $new_balance,
            'updated_at'  => date('Y-m-d H:i:s')
        ]);

        // Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            // Transaction failed → rollback
            $this->session->set_flashdata('error', 'Withdrawal failed. Please try again.');
        } else {
            $this->session->set_flashdata('success', 'Withdrawal successful.');
        }

        redirect(base_url('tellers/client-report/'.$account_no));
    }

    /*=========================================== WITHDRAWALS ======================================*/

    public function saveWithdrawal($id){
        // Start DB transaction
        $this->db->trans_start();

        // Clean input once
        $account_no    = $this->security->xss_clean($this->input->post('account_no'));
        $agent_id      = $this->security->xss_clean($this->input->post('agent_id'));
        $withdraw_amnt = (float) $this->security->xss_clean($this->input->post('with_amnt'));
        $withdraw_ref  = $this->security->xss_clean($this->input->post('with_ref'));

        // Get customer info
        $customer = $this->db->where('id', $id)->get('clientele')->row();

        // Check sufficient balance
        if ($withdraw_amnt > (float)$customer->account_bal) {
            $this->session->set_flashdata('error', 'Insufficient balance.');
            redirect(base_url('tellers/customer-lists/'));
            return;
        }

        // 1. Insert into withdrawals table
        $new_balance = (float)$customer->account_bal - $withdraw_amnt;
        $withdrawData = [
            'account_no'    => $account_no,
            'main_bals'      => (float)$customer->account_bal,
            'w_amnt' => $withdraw_amnt,
            'bals'  => $new_balance,
            'with_ref'  => $withdraw_ref,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s')
        ];
        $this->db->insert('withdrawals', $withdrawData);

        // 3. Update customer balance
        $this->db->where('id', $id)->update('clientele', [
            'account_bal' => $new_balance,
            'updated_at'  => date('Y-m-d H:i:s')
        ]);

        // Complete transaction
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            // Transaction failed → rollback
            $this->session->set_flashdata('error', 'Withdrawal failed. Please try again.');
        } else {
            $this->session->set_flashdata('success', 'Withdrawal successful.');
        }

        redirect(base_url('tellers/customer-lists/'));
    }

    /*=========================================== REPORTINGS ======================================*/

    public function getCustomerDeposits($id,$from,$to){

        return $this->db
            ->select('d.*, c.fname, c.lname, c.account_no')
            ->from('deposits d')
            ->join('clientele c', 'c.account_no = d.account_no', 'left')
            ->where('d.account_no', $id)
            ->where("d.created_at >= '$from' AND d.created_at <= '$to 23:59:59'")
            ->order_by('d.created_at', 'DESC')
            ->get()
            ->result();
    }

    public function getCustomerTotalDeposits($id,$from,$to){

        return $this->db
            ->select_sum('deposit_amnt')
            ->from('deposits d')
            ->join('clientele c', 'c.account_no = d.account_no', 'left')
            ->where('d.account_no', $id)
            ->where("d.created_at >= '$from' AND d.created_at <= '$to 23:59:59'")
            ->get()
            ->row()->deposit_amnt ?? 0;
    }

    public function getCustomerWithdrawals($id,$from,$to)
    {
        return $this->db
            ->select('w.*, c.fname, c.lname, c.account_no')
            ->from('withdrawals w')
            ->join('clientele c', 'c.account_no = w.account_no', 'left')
            ->where('w.account_no', $id)
            ->where("w.created_at >= '$from' AND w.created_at <= '$to 23:59:59'")
            ->order_by('w.created_at', 'DESC')
            ->get()
            ->result();
    }

    public function getCustomerTotalWithdrawals($id,$from,$to)
    {
        return $this->db
            ->select_sum('w_amnt')
            ->from('withdrawals w')
            ->join('clientele c', 'c.account_no = w.account_no', 'left')
            ->where('w.account_no', $id)
            ->where("w.created_at >= '$from' AND w.created_at <= '$to 23:59:59'")
            ->get()
            ->row()->w_amnt ?? 0;
    }

    /*==================================================================================================*/


    public function getUsers(){
        
        $this->db->where('depts.id !=','5');
        $this->db->where('depts.id !=','6');
        $this->db->select('users.*,depts.dept_name');
        $this->db->from('users');
        $this->db->join('depts','depts.id=users.dept','left');
        return $this->db->get()->result();
        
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
            'branch_id' => $this->security->xss_clean($this->input->post('branch')),
            'latest_update' => date('Y-m-d H:i:s') 
        );

        $this->db->update('users',$data);
        redirect(base_url('all-tellers/'));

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
        redirect(base_url('all-tellers/'));

    }

    public function resetPassword($id){

        $this->db->where('id',$id);

        $data = array(
            'pswd' => md5($this->security->xss_clean($this->input->post('pswd'))),
            'latest_update' => date("Y-m-d H:i:s")
        );

        $this->db->update('users',$data);
        redirect(base_url('all-tellers/'));
    }

    public function resetUserPassword($id){

        $this->db->where('id',$id);
        
        $data = array(
            'pswd' => md5($this->security->xss_clean($this->input->post('pswd'))),
            'latest_update' => date("Y-m-d H:i:s")
        );

        $this->db->update('users',$data);
        redirect(base_url('tellers/order/'));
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