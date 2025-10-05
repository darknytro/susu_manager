<!-- page content -->
<div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Add Deposit</h3>
                
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>New Deposit <small>Enter deposit details</small></h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br />
                    <form id="demo-form2" action="<?=base_url('saveDeposit')?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fname">Select Client: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <select id="account_no" name="account_no" required="required" class="form-control col-md-7 col-xs-12">
                            <option value="">Select Client</option>
                            <?php 
                              $clients = $this->db->get('clientele')->result();

                              foreach($clients as $client){
                                echo '<option value="'.$client->account_no.'">'.$client->fname.' '.$client->lname.' - Account #:'.$client->account_no.'</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fname">Select Agent: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <select id="agent_id" name="agent_id" required="required" class="form-control col-md-7 col-xs-12">
                            <option value="">Select Account Agent</option>
                            <?php 
                              $agents = $this->db->get('agents')->result();

                              foreach($agents as $agent){
                                echo '<option value="'.$agent->id.'">'.$agent->fname.' '.$agent->lname.'</option>';
                              }
                            ?>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="mname">Deposit Amount: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="dep_amnt" placeholder="Enter deposit amount" name="dep_amnt" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="mname">Deposit Date: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="date" id="dep_date" name="dep_date" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <a href="<?php echo base_url('client-lists/')?>" class="btn btn-danger">Client Lists</a>
                          <button class="btn btn-primary" type="reset">Reset</button>
                          <button type="submit" class="btn btn-success" name="btnSave">Submit</button>
                        </div>
                      </div>  
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <script type="text/javascript">
          window.addEventListener('load', function () {
            
             $(document).ready(function () { 
  
                

            });

          });
          </script>
        <!-- /page content -->