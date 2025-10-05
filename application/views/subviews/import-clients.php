<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>UPLOAD BATCH CLIENTS</h3>
        <br>
      </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_title">
            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
              </li>
              <li><a class="close-link"><i class="fa fa-close"></i></a>
              </li>
            </ul>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <br />
            <form id="brand" data-parsley-validate class="form-horizontal form-label-left" action="<?php echo base_url('import-clients') ?>" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Select Excel File: <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="file" name="uploadFile" id="uploadFile" required accept=".xls, .xlsx" class="form-control col-md-7 col-xs-12">
                  <small><?php echo form_error('file'); ?></small>
                </div>
              </div>
              <div class="ln_solid"></div>
              <div class="form-group">
                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                  <button type="reset" class="btn btn-danger" name="btnReset">Reset</button>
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
<!-- /page content -->