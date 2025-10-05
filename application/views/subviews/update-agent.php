<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3>Update Client Agent</h3>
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
            <form id="category" data-parsley-validate class="form-horizontal form-label-left" action="<?php echo base_url('updateAgentCode') ?>" method="POST" enctype="multipart/form-data">
              <?php foreach($agents as $ag):?>
              <input type="hidden" name="id" value="<?php echo $ag->id?>">
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Client Name: <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="client_name" id="client_name" readonly value="<?php echo $ag->fname.' '.$ag->lname?>" class="form-control col-md-7 col-xs-12">
                  <small><?php echo form_error('client_name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Account #: <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="account_no" id="account_no" readonly value="<?php echo $ag->account_no?>" class="form-control col-md-7 col-xs-12">
                  <small><?php echo form_error('account_no'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Agent Name: <span class="required">*</span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <input type="text" name="agent_name" id="agent_name" readonly value="<?php echo $ag->f.' '.$ag->l?>" class="form-control col-md-7 col-xs-12">
                  <small><?php echo form_error('agent_name'); ?></small>
                </div>
              </div>
              <div class="form-group">
                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="name">Agent Code: <span class="required"></span>
                </label>
                <div class="col-md-6 col-sm-6 col-xs-12">
                  <select name="agent_id" id="agent_id" required class="form-control col-md-7 col-xs-12">
                    <option value="">Select Agent Code</option>
                    <?php 
                      $agents = $this->db->get('agents')->result();
                      $code = set_value('agent_id',@$ag->agent_id);

                      foreach($agents as $agent){
                        $sel = ($code == $agent->agent_id) ? 'selected' :'';
                        echo '<option value="'.$agent->agent_id.'"'.$sel.'>'.$agent->agent_id.'</option>';
                      }
                    ?>
                  </select>
                  <small><?php echo form_error('agent_id'); ?></small>
                </div>
              </div>

              <div class="ln_solid"></div>
              <div class="form-group">
                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                  <a href="<?php echo base_url('client-lists/')?>" class="btn btn-danger">Back</a>
                  <button type="reset" class="btn btn-primary" name="reset">Reset</button>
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