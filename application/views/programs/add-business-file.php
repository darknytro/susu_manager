<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>
        <?php 
          $res = $this->db->where('id',$this->uri->segment(3))->get('grantees')->result();
          echo strtoupper($res[0]->biz_name);
        ?>
        </h3>
        <br>
        <a href="<?php echo base_url('programs/grantee-lists/')?>" class="btn btn-danger">Back</a>
        
      </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_title">
             
            <h3> Business Files Upload</h3>
            <ul class="nav navbar-right panel_toolbox">
              <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a></li>
              <!-- <li><a class="close-link"><i class="fa fa-close"></i></a></li> -->
            </ul>
            <div class="clearfix"></div>
          </div>
          <div class="x_content">
            <br />
            <form id="category" data-parsley-validate class="form-horizontal form-label-left" action="<?php echo base_url('saveBusinessDocs') ?>" method="POST" enctype="multipart/form-data">
              <input type="hidden" name="biz_id" value="<?php echo $this->uri->segment(2)?>">
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Project Name: <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <select name="proj_name" id="proj_name" required="required" class="form-control col-md-7 col-xs-12">
                    <option value="">Select Project</option>
                    <?php 
                      $projects = $this->db->get('projects')->result();
                      foreach($projects as $proj){
                        echo '<option value="'.$proj->id.'">'.$proj->proj_name.'</option>';
                      }
                    ?>
                  </select>
                  <small><?php echo form_error('proj_name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">File Name: <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="file_name" id="file_name" required="required" class="form-control col-md-7 col-xs-12">
                  <small><?php echo form_error('file_name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Description: <span class="required"></span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <textarea name="file_desc" id="file_desc" row="4" cols="6" class="form-control col-md-7 col-xs-12"></textarea>
                  <small><?php echo form_error('file_desc'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Business File (pdf): <span class="required">*</span></label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="file" name="file_name" id="file_name" class="form-control col-md-7 col-xs-12">
                  <small><?php echo form_error('biz_file'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Document Category: <span class="required"></span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <select name="doc_cat" id="doc_cat" class="form-control col-md-7 col-xs-12">
                    <option value="">Select Category</option>
                    <?php 
                      $docs = $this->db->get('docs_category')->result();
                      foreach($docs as $doc){
                        echo '<option value="'.$doc->id.'">'.$doc->cat_name.'</option>';
                      }
                    ?>
                  </select>
                  <small><?php echo form_error('file_desc'); ?></small>
                </div>
              </div>

              <div class="ln_solid"></div>
              <div class="form-group">
                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                  <button type="reset" class="btn btn-primary" name="reset">Reset</button>
                  <button type="submit" class="btn btn-success" name="btnSave">Submit</button>
                </div>
              </div>
            </form>
            <div class="ln_solid"></div>
            <div class="col-md-10">
              <h3>Business Documentations</h3>
              <table class="table">
                <thead>
                  <tr>
                    <th>Project Name</th>
                    <th>Business Name</th>
                    <th>File Name</th>
                    <th>Description</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach($biz_files as $d){ ?>
                  <tr>
                    <td><?php echo $d->proj_name; ?></td>
                    <td><?php echo $d->biz_name; ?></td>
                    <td><?php echo $d->file_name; ?></td>
                    <td><?php echo $d->file_desc; ?></td>
                    <td><a href="<?php echo base_url('view-business-file/'.$this->uri->segment(2).'/'.$d->id)?>" class="btn btn-success"> View File</a></td>
                  </tr>
                  <?php }; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          
        </div>
      </div> -->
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