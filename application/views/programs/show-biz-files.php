<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <p style="font-weight:bolder;color:black;"><?php echo strtoupper($biz_files[0]->biz_name)?> BUSINESS DOCUMENT</p> <br />
        <h3>Project Name: <?php echo $biz_files[0]->proj_name?></h3>
        <h4>Project Description: <?php echo $biz_files[0]->proj_desc?></h4>
        <h4>Project Amount (USD): <?php echo number_format($biz_files[0]->proj_amnt,2)?></h4>
        <a href="<?php echo base_url('programs/view-projects/'.$this->uri->segment(3))?>" class="btn btn-danger">Back</a>
      </div><br />
    </div>
    <div class="clearfix"></div>
    <br>
  
    <div class="row">
      <?php if(isset($biz_files) && !empty($biz_files)):?>
      <?php foreach($biz_files as $docs):?>
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_content" id="print-list" style="height:600px">
            <h4>File Name: <?php echo $docs->file_name?></h4>
            <h4>Description: <?php echo $docs->file_desc?></h4>
            <iframe src="<?php echo base_url().$docs->file_loc?>"
                type="application/pdf"
                frameBorder="0"
                scrolling="auto"
                height="100%"
                width="100%">
            </iframe>
          </div>
        </div>
      </div>
      <?php endforeach;?>
      <?php else: ?>
          <div class="row">
            <div class="col-md-12">
              <p>No records found!</p>
            </div>
          </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<!-- /page content -->

<script type="text/javascript">
  window.addEventListener('load', function () {

    $('.print-items').on('click', function(event) {
      event.preventDefault();
    
     var head = document.getElementsByTagName('head')[0].innerHTML;;
     var mywindow = window.open('', 'PRINT', 'height=500,width=800');

      mywindow.document.write(head);
      mywindow.document.write($('#print-list').html());
      mywindow.document.close(); // necessary for IE >= 10
      mywindow.focus(); // necessary for IE >= 10
      
      mywindow.addEventListener('load', function () {
        mywindow.print(); 
        setTimeout(function(){mywindow.close();}, 1000); 
      });      

    });
  });
</script>