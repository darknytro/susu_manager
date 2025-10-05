<!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div class="title_left">
                <h3>Edit User</h3>
              </div>
            </div>
            <div class="clearfix"></div>
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Edit Users<small>Enter details of users</small></h2>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <br />
                    <form id="demo-form2" action="<?php echo base_url('updUser') ?>" method="post" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
                      <?php foreach ($users as $user) {?>
                        <input type="hidden" name="id" value="<?php echo $user->id ?>">
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="fname">First Name<span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="fname" placeholder="Enter first name" name="fname" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $user->fname ?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Last Name <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="lname" placeholder="Enter last name" name="lname" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $user->lname ?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Phone Number <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="cnum" placeholder="Edit phone number" name="cnum" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $user->cnum ?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="lname">Email <span class="required">*</span>
                        </label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <input type="text" id="email" placeholder="Edit email" name="email" class="form-control col-md-7 col-xs-12" value="<?php echo $user->uid ?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for="priv">Department <span>*</span></label>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                          <select name="dept" class="form-control col-md-7 col-xs-12" required>
                            <option value="">Select Action</option>
                              <?php

                                $cats = $this->db->get('depts')->result();
                                $bs = set_value('priv', @$user->dept);

                                foreach ($cats as $cat ) {
                                  $sel = ($bs == $cat->id )? 'selected' : '';
                                  echo '<option value="'.$cat->id.'" '.$sel.'>'.$cat->dept_name.'</option>';
                                }
                              ?>
                          </select>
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