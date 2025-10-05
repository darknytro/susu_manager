<!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>PASSWORD RESET</h3>
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Reset Password<small>Enter details of user password</small></h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br />
                    <form id="demo-form2" action="<?php echo base_url('resetPassword') ?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                      <?php foreach ($users as $user) {?>
                        <input type="hidden" name="id" value="<?php echo $user->id ?>">
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Old Password: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="password" id="opswd" name="opswd" required="required" class="form-control col-md-7 col-xs-12" readonly value="<?php echo $user->pswd?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="password">New Password: <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="password" id="pswd" name="pswd" class="form-control col-md-7 col-xs-12">
                        </div>
                      </div>
                      <div class="ln_solid"></div>
                      <div class="form-group">
                        <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                          <a class="btn btn-danger" href="<?php echo base_url('all-users/')?>">Back</a>
                          <button type="submit" class="btn btn-success" name="btnSave">Submit</button>
                        </div>
                      </div>
                      <?php } ?>  
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- /page content -->