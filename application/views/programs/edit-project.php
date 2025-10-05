<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Edit Project</h3>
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
            <form id="category" data-parsley-validate class="form-horizontal form-label-left" action="<?php echo base_url('programs/editProject') ?>" method="POST" enctype="multipart/form-data">
                <?php foreach ($projects as $proj):?>
                <input type="hidden" name="id" value="<?php echo $proj->id?>">
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Project Name: <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="proj_name" id="proj_name" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $proj->proj_name?>">
                  <small><?php echo form_error('proj_name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Project Amount: <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="proj_amnt" id="proj_amnt" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $proj->proj_amnt?>">
                  <small><?php echo form_error('proj_amnt'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Description: <span class="required"></span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <textarea name="proj_desc" id="proj_desc" rows="8" cols="4" class="form-control col-md-7 col-xs-12"><?php echo $proj->proj_desc?></textarea>
                  <small><?php echo form_error('proj_desc'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Project Category: <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <select name="proj_cat" id="proj_cat" required="required" class="form-control col-md-7 col-xs-12">
                    <option value="">Select Category</option>
                    <?php 
                        $cats = $this->db->get('project_categories')->result();
                        $ct = set_value('proj_cat',$proj->proj_cat);

                        foreach($cats as $cat){
                            $sel = ($ct == $cat->id) ? 'selected' : '';
                            echo '<option '.$sel.' value="'.$cat->id.'">'.$cat->cat_name.'</option>';
                        }
                    ?>
                  </select>
                  <small><?php echo form_error('proj_cat'); ?></small>
                </div>
              </div>

              <div class="ln_solid"></div>
              <div class="form-group">
                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                  <a href="<?php echo base_url('programs/projects-list/')?>" class="btn btn-danger">Back</a>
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
<!-- /page content -->

<script type="text/javascript">
  window.addEventListener('load', function () {

    $('.show-file').on('click',function(){

    var id = $(this).data("id");

    // if($id != ''){
      $.ajax({
        success: function(){
          // $('#pay_details').html(data);
          $('#fileDetails').modal('show');
        }
      });       
    // }
    });

    $('.print-receipt').on('click', function(event) {
      event.preventDefault();
		
     var head = document.getElementsByTagName('head')[0].innerHTML;;
     var mywindow = window.open('', 'PRINT', 'height=500,width=800');

      mywindow.document.write(head);
      mywindow.document.write($('#print-section').html());
      mywindow.document.close(); // necessary for IE >= 10
      mywindow.focus(); // necessary for IE >= 10
      
      mywindow.addEventListener('load', function () {
        mywindow.print(); 
        mywindow.close(); 
      });      

    });

    $('.print-coupon').on('click', function(event) {
      event.preventDefault();
    
     var head = document.getElementsByTagName('head')[0].innerHTML;;
     var mywindow = window.open('', 'PRINT', 'height=500,width=800');

      mywindow.document.write(head);
      mywindow.document.write($('#coupon').html());
      mywindow.document.close(); // necessary for IE >= 10
      mywindow.focus(); // necessary for IE >= 10
      
      mywindow.addEventListener('load', function () {

        mywindow.print(); 
        mywindow.close(); 
      });      

    });
  });
</script>

<!--Business Files Modal -->
<div class="modal fade" id="fileDetails" tabindex="-1" role="dialog" aria-labelledby="orderDetailsLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="orderDetailsLabel">Business File Preview</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        <div style="height:600px">
          <?php
            $rest = $this->db->where('id',$d->id)->get('business_docs')->result();
          ?>
          <iframe src="<?php echo base_url().$rest[0]->file_loc?>"
            type="application/pdf"
            frameBorder="0"
            scrolling="auto"
            height="100%"
            width="100%">
          </iframe>
        </div>
      </div>
    </div>
  </div>
</div>