<!-- page content -->
<div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Make Withdrawals</h3>
                
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>New Withdrawal <small>Enter withdrawal details</small></h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br />
                    <form id="demo-form2" action="<?=base_url('saveWithdrawal')?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                      <?php foreach ($withdraws as $wd):?>
                      <input type="hidden" name="id" value="<?php echo $wd->id?>">
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="mname">Account Name: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="accnt_name" readonly name="accnt_name" class="form-control col-md-7 col-xs-12" value="<?php echo $wd->fname.' '.$wd->lname?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="mname">Account #: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="accnt_no" name="accnt_no" readonly class="form-control col-md-7 col-xs-12" value="<?php echo $wd->account_no?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="mname">Available Balance: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="balance" name="balance" readonly class="form-control col-md-7 col-xs-12" value="<?php echo number_format((float)$wd->account_bal,2)?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="mname">WWithdrawal Amount: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="w_amnt" autofocus required name="w_amnt" class="form-control col-md-7 col-xs-12">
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
                      <?php endforeach;?>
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