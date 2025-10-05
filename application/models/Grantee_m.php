<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Grantee_m extends CI_Model{

    /*==================================== USER LOGIN VALIDATION =====================================*/ 

    // THIS FUNCTION LOGS USERS INTO THE SYSTEM ===> DO NOT DELETE
    public function validate($uid,$pswd){

        $this->db->where('uid', $uid);
        $this->db->where('pswd', $pswd);
        return $this->db->get('users',1);    
    }

    
    /*========================================== SAVE PROJECTS =====================================*/ 

    public function saveProject(){

        $data = array(

            'proj_name' => $this->security->xss_clean($this->input->post('proj_name')),
            'proj_amnt' => $this->security->xss_clean($this->input->post('proj_amnt')),
            'proj_desc' => $this->security->xss_clean($this->input->post('proj_desc')),
            'proj_cat' => $this->security->xss_clean($this->input->post('proj_cat')),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('projects',$data);
        redirect(base_url('projects-list/'));
    }
    // Get User projects
    public function getProjects(){

        $this->db->where('business_docs.user_id',$this->session->userdata('user_id'));
        $this->db->select('business_docs.*,projects.id as pid,projects.proj_name,projects.proj_desc,projects.proj_amnt');
        $this->db->join('projects','projects.id = business_docs.proj_id','left');
        $this->db->group_by('pid');
        return $this->db->get('business_docs')->result();
    }

    public function getProjectByID($id){

        return $this->db->where('id',$id)->get('projects')->result();
    }

    public function updateProject($id){

        $this->db->where('id',$id);
        $data = array(
            'proj_name' => $this->security->xss_clean($this->input->post('proj_name')),
            'proj_amnt' => $this->security->xss_clean($this->input->post('proj_amnt')),
            'proj_desc' => $this->security->xss_clean($this->input->post('proj_desc')),
            'proj_cat' => $this->security->xss_clean($this->input->post('proj_cat')),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->update('projects',$data);
        redirect(base_url('projects-list/'));
    }

    public function saveProjectCategory(){

        $data = array(

            'cat_name' => $this->security->xss_clean($this->input->post('cat_name')),
            'cat_desc' => $this->security->xss_clean($this->input->post('cat_desc')),
            'created_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('project_categories',$data);
        redirect(base_url('project-categories/'));
    }

    public function getProjectCategories(){

        return $this->db->get('project_categories')->result();
    }

    public function getProjectCategoryByID($id){

        return $this->db->where('id',$id)->get('project_categories')->result();
    }

    public function editProjCategory($id){

        $this->db->where('id',$id);
        $data = array(

            'cat_name' => $this->security->xss_clean($this->input->post('cat_name')),
            'cat_desc' => $this->security->xss_clean($this->input->post('cat_desc'))

        );
        $this->db->update('project_categories',$data);
        redirect(base_url('project-categories/'));
    } 
    
    /*========================================== SAVE ORGANIZATIONS =====================================*/ 
    // GENERIC UPLOADS 
    public function do_upload(){

        $abbr= 'BIZ-DOC';
        // $url = base_url()."assets/uploads/";
        $image = basename($_FILES['file_name']['name']);
        $image = str_replace('','|',$image);
        $type = explode(".",$image);
        $type = $type[count($type)-1];
        
        if (in_array($type,array('jpg','jpeg','png','gif','pdf','PDF'))){
            $tmppath = "assets/uploads/".$abbr.'-'.mt_rand(0000,9999).".".$type;
            if(is_uploaded_file($_FILES["file_name"]["tmp_name"])){
                move_uploaded_file($_FILES["file_name"]["tmp_name"],$tmppath);
                return $tmppath;
            }
        }
    }

    public function saveGrantee(){

        // $patient_id = mt_rand(00000000,99999999);

        $data = array(

            // 'patient_id' => $patient_id,
            'biz_name' => $this->security->xss_clean($this->input->post('biz_name')),
            'biz_address' => $this->security->xss_clean($this->input->post('biz_address')),
            'postal_address' => $this->security->xss_clean($this->input->post('postal_address')),
            'biz_email' => $this->security->xss_clean($this->input->post('biz_email')),
            'biz_cnum' => $this->security->xss_clean($this->input->post('biz_cnum')),
            'biz_cont_person' => $this->security->xss_clean($this->input->post('biz_cont_person')),
            'cont_person_cnum' => $this->security->xss_clean($this->input->post('cont_person_cnum')),
            'cont_person_email' => $this->security->xss_clean($this->input->post('cont_person_email')),
            'cont_person_position' => $this->security->xss_clean($this->input->post('cont_person_position')),
            'nationality' => $this->security->xss_clean($this->input->post('nationality')),
            'biz_bank' => $this->security->xss_clean($this->input->post('biz_bank')),
            'biz_bank_branch' => $this->security->xss_clean($this->input->post('biz_bank_branch')),
            'biz_bank_account' => $this->security->xss_clean($this->input->post('biz_bank_account')),
            'biz_bank_account_type' => $this->security->xss_clean($this->input->post('biz_bank_account_type')),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('grantees',$data);
        redirect(base_url('grantee-lists/'));
    }

    public function getGrantees(){

        return $this->db->get('grantees')->result();
    }

    public function getGranteeWithFiles(){

        $this->db->select('business_docs.*,grantees.id as gid, grantees.biz_name');
        $this->db->join('grantees','grantees.id = business_docs.biz_id','left');
        return $this->db->get('business_docs')->result();
    }

    public function getGranteeWithFileByID($id){

        $this->db->where('business_docs.biz_id',$id);
        $this->db->select('business_docs.*,grantees.id as gid, grantees.biz_name,projects.id as pid, projects.proj_name');
        $this->db->join('grantees','grantees.id = business_docs.biz_id','left');
        $this->db->join('projects','projects.id = business_docs.proj_id','left');
        return $this->db->get('business_docs')->result();
    }

    public function getFinanceWithFileByID($id){

        $this->db->where('finance_docs.biz_id',$id);
        $this->db->select('finance_docs.*,grantees.id as gid, grantees.biz_name,projects.id as pid, projects.proj_name');
        $this->db->join('grantees','grantees.id = finance_docs.biz_id','left');
        $this->db->join('projects','projects.id = finance_docs.proj_id','left');
        return $this->db->get('finance_docs')->result();
    }

    public function getGranteeFileByID($id,$file){

        $this->db->where('business_docs.biz_id',$id);
        $this->db->where('business_docs.id',$file);
        $this->db->select('business_docs.*,grantees.id as gid, grantees.biz_name');
        $this->db->join('grantees','grantees.id = business_docs.biz_id','left');
        return $this->db->get('business_docs')->result();
    }

    public function getGranteeForUpdate($id){

        return $this->db->where('id',$id)->get('grantees')->result();
    }

    public function updateGrantee($id){

        $this->db->where('id',$id);

        $data = array(

            'biz_name' => $this->security->xss_clean($this->input->post('biz_name')),
            'biz_address' => $this->security->xss_clean($this->input->post('biz_address')),
            'postal_address' => $this->security->xss_clean($this->input->post('postal_address')),
            'biz_email' => $this->security->xss_clean($this->input->post('biz_email')),
            'biz_cnum' => $this->security->xss_clean($this->input->post('biz_cnum')),
            'biz_cont_person' => $this->security->xss_clean($this->input->post('biz_cont_person')),
            'cont_person_cnum' => $this->security->xss_clean($this->input->post('cont_person_cnum')),
            'cont_person_position' => $this->security->xss_clean($this->input->post('cont_person_position')),
            'cont_person_email' => $this->security->xss_clean($this->input->post('cont_person_email')),
            'biz_bank' => $this->security->xss_clean($this->input->post('biz_bank')),
            'biz_bank_branch' => $this->security->xss_clean($this->input->post('biz_bank_branch')),
            'biz_bank_account' => $this->security->xss_clean($this->input->post('biz_bank_account')),
            'biz_bank_account_type' => $this->security->xss_clean($this->input->post('biz_bank_account_type')),
            'biz_bank_swift' => $this->security->xss_clean($this->input->post('biz_bank_swift')),
            'second_bank' => $this->security->xss_clean($this->input->post('second_bank')),
            'second_bank_account' => $this->security->xss_clean($this->input->post('second_bank_account')),
            'second_bank_currency' => $this->security->xss_clean($this->input->post('second_bank_currency')),
            'second_bank_branch' => $this->security->xss_clean($this->input->post('second_bank_branch')),
            'second_bank_swift' => $this->security->xss_clean($this->input->post('second_bank_swift')),
            'updated_at' => date('Y-m-d H:i:s')

        );
        $this->db->update('grantees',$data);
        redirect(base_url('grantee-lists/'));
    }

    public function saveBusinessDocs($id){

        // $biz_id = $id;

        $data = array(

            'proj_id' => $this->security->xss_clean($this->input->post('proj_name')),
            'biz_id' => $this->security->xss_clean($this->input->post('biz_id')),
            'file_name' => $this->security->xss_clean($this->input->post('file_name')),
            'file_desc' => $this->security->xss_clean($this->input->post('file_desc')),
            'file_loc' => $this->do_upload(),
            'created_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('business_docs',$data);
        redirect(base_url('upload-business-files/'.$id));
    }

    // Saving Finance Files

    public function saveFinanceDocs($id){

        // $biz_id = $id;

        $data = array(

            'proj_id' => $this->security->xss_clean($this->input->post('proj_name')),
            'biz_id' => $this->security->xss_clean($this->input->post('biz_id')),
            'file_name' => $this->security->xss_clean($this->input->post('file_name')),
            'file_desc' => $this->security->xss_clean($this->input->post('file_desc')),
            'file_loc' => $this->do_upload(),
            'created_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('finance_docs',$data);
        redirect(base_url('upload-business-files/'.$id));
    }

    public function saveDocumentCategory(){

        $data = array(

            'cat_name' => $this->security->xss_clean($this->input->post('cat_name')),
            'cat_desc' => $this->security->xss_clean($this->input->post('cat_desc')),
            'created_at' => date('Y-m-d H:i:s')

        );
        $this->db->insert('docs_category',$data);
        redirect(base_url('document-categories/'));
    }

    public function getDocumentCategories(){

        return $this->db->get('docs_category')->result();
    }

    public function getDocumentCategoryByID($id){

        return $this->db->where('id',$id)->get('docs_category')->result();

    }

    public function editDocumentCategory($id){

        $this->db->where('id',$id);
        $data = array(

            'cat_name' => $this->security->xss_clean($this->input->post('cat_name')),
            'cat_desc' => $this->security->xss_clean($this->input->post('cat_desc'))

        );
        $this->db->update('docs_category',$data);
        redirect(base_url('document-categories/'));
    }

    public function getBizProjects($id){

        $this->db->where('business_docs.biz_id',$id);
        $this->db->select('business_docs.*,projects.id as pid, projects.proj_name,projects.proj_amnt,projects.proj_desc,grantees.id as gid, grantees.biz_name');
        $this->db->join('projects','projects.id = business_docs.proj_id','left');
        $this->db->join('grantees','grantees.id = business_docs.biz_id','left');
        $this->db->group_by('pid');
        return $this->db->get('business_docs')->result();

    }

    /*==================================================================================================*/

    public function savePayments(){

        $data = array(

            'proj_id' => $this->security->xss_clean($this->input->post('proj_id')),
            'biz_id' => $this->security->xss_clean($this->input->post('biz_id')),
            // 'proj_amnt' => $this->security->xss_clean($this->input->post('proj_amnt')),
            'paid_amnt' => $this->security->xss_clean($this->input->post('paid_amnt')),
            'bal' => $this->security->xss_clean($this->input->post('bal')),
            'created_at' => $this->security->xss_clean($this->input->post('paid_date'))
            // 'created_at' => date('Y-m-d H:i:s')

        );

        $this->db->insert('trans_table',$data);
        redirect(base_url('transaction-lists/'));
    }

    public function getPaymentByID($id){

        return $this->db->where('id',$id)->get('trans_table')->result();
    }

    public function updatePayments($id){

        $this->db->where('id',$id);

        $data = array(

            'proj_id' => $this->security->xss_clean($this->input->post('proj_id')),
            'biz_id' => $this->security->xss_clean($this->input->post('biz_id')),
            'paid_amnt' => $this->security->xss_clean($this->input->post('paid_amnt')),
            'created_at' => $this->security->xss_clean($this->input->post('paid_date'))

        );

        $this->db->update('trans_table',$data);
        redirect(base_url('transaction-lists/'));

    }

    public function getTransactions(){

        $this->db->select('trans_table.*,grantees.id as gid, grantees.biz_name, projects.id as pid, projects.proj_name');
        $this->db->join('grantees','grantees.id = trans_table.biz_id','left');
        $this->db->join('projects','projects.id = trans_table.proj_id','left');
        // $this->db->order_by('trans_table.id','ASC');
        return $this->db->get('trans_table')->result();

    }

    /*======================================== REPORTINGS =============================================*/

    public function getPartnersDocs($id,$pid){

        $this->db->where('biz_id',$id);
        $this->db->where('proj_id',$pid);
        $this->db->select('business_docs.*,grantees.id as gid, grantees.biz_name,projects.id as pid, projects.proj_name');
		$this->db->join('grantees','grantees.id = business_docs.biz_id','left');
		$this->db->join('projects','projects.id = business_docs.proj_id','left');
        $this->db->group_by('proj_id');
        return $this->db->get('business_docs')->result();

    }

    public function getReportProjects($id){

        $this->db->where('business_docs.biz_id',$id);
		$this->db->select('business_docs.*,grantees.id as gid, grantees.biz_name,projects.id as pid, projects.proj_name');
		$this->db->join('grantees','grantees.id = business_docs.biz_id','left');
		$this->db->join('projects','projects.id = business_docs.proj_id','left');
        $this->db->group_by('pid');
		return $results = $this->db->get('business_docs')->result();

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