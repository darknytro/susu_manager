<!-- page content -->
<div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Update Client</h3>
                
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Edit Client <small>update details of client</small></h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br />
                    <form id="demo-form2" action="<?=base_url('tellers/updateCustomer')?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                      <?php foreach($customers as $g):?>
                      <input type="hidden" name="id" value="<?php echo $g->id?>">
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fname">First Name: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="fname" placeholder="Enter first name" name="fname" value="<?php echo $g->fname?>" required="required" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fname">Last/Surname: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="lname" placeholder="Enter last/surname" name="lname" value="<?php echo $g->lname?>" required="required" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Residence: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="residence" placeholder="Enter residential address" name="residence" value="<?php echo $g->residence?>" required="required" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Contact #: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="contact_no" placeholder="Enter contact number" name="contact_no" value="<?php echo $g->contact_no?>" required="required" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Ghana Card #: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="gh_card_no" placeholder="Enter Ghana card number" name="gh_card_no" value="<?php echo $g->gh_card_no?>" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Emergency #: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="emergency_no" placeholder="Enter emergency contact" name="emergency_no" value="<?php echo $g->emergency_no?>" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Agent Name: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="agent_name" readonly name="agent_name" value="<?php echo $g->f.' '.$g->l;?>" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="email">Agent Code: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <select id="agent_id" name="agent_id" class="form-control col-md-7 col-xs-12">
                          <option value="">Select Agent Code</option>
                          <?php 
                            $agents = $this->db->get('agents')->result();
                            $code = set_value('agent_id',@$g->agent_id);

                            foreach($agents as $agent){
                              $sel = ($code == $agent->agent_id) ? 'selected' :'';
                              echo '<option value="'.$agent->agent_id.'"'.$sel.'>'.$agent->agent_id.'</option>';
                            }
                          ?>
                          </select>
                        </div>
                      </div>
                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <a href="<?php echo base_url('tellers/customer-lists/')?>" class="btn btn-danger">Back</a>
                          <button type="submit" class="btn btn-success" name="btnSave">Update</button>
                        </div>
                      </div>
                      <?php endforeach;?>  
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- /page content -->