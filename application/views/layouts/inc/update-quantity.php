<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Update Product Stock</h3>
        <br>
      </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_title">
            <!-- <h4><?php //echo (isset($cat) && !empty($cat))? 'Edit '.esc($cat->name) : 'Add New Categories'; ?></h4> -->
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
            <form id="category" data-parsley-validate class="form-horizontal form-label-left" action="<?php echo base_url('adQty') ?>" method="POST" enctype="multipart/form-data">
              <?php foreach($qty as $item){?>
              <input type="hidden" name="p_id" value="<?php echo $item->id?>">
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Product <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="item_name" id="item_name" readonly class="form-control col-md-7 col-xs-12" value="<?php echo set_value('name', @$item->name); ?>">
                  <small><?php echo form_error('name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Description <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="item_name" id="item_name" readonly class="form-control col-md-7 col-xs-12" value="<?php echo set_value('p_desc', @$item->p_desc); ?>">
                  <small><?php echo form_error('name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Category <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="cat_name" id="cat_name" readonly class="form-control col-md-7 col-xs-12" value="<?php echo set_value('cat', @$item->cat); ?>">
                  <small><?php echo form_error('name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Brand <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="brand_name" id="brand_name" readonly class="form-control col-md-7 col-xs-12" value="<?php echo set_value('brand_name', @$item->brand_name); ?>">
                  <small><?php echo form_error('name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Quantity Instock <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="stock_qty" id="stock_qty" readonly class="form-control col-md-7 col-xs-12" value="<?php echo set_value('qty', @$item->qty); ?>">
                  <small><?php echo form_error('name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">New Quantity <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="nqty" id="nqty" required="required" class="form-control col-md-7 col-xs-12">
                  <small><?php echo form_error('name'); ?></small>
                </div>
              </div>

              <div class="ln_solid"></div>
              <div class="form-group">
                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                  <a href="<?php echo base_url('update-receipts/')?>" class="btn btn-danger">Back to List</a>
                  <button type="submit" class="btn btn-success" name="btnSave">Submit</button>
                </div>
              </div>
            <?php }?>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- /page content -->