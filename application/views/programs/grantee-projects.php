<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <?php
            $ret = $this->db->where('id',$this->uri->segment(3))->get('grantees')->result();
        ?>
        <h3><?php echo $ret[0]->biz_name?> Projects List</h3>
        <a href="<?php echo base_url('programs/grantee-lists/')?>" class="btn btn-danger">Back</a>
      </div>
    </div>
    <div class="clearfix"></div>
    <br>
  <?php if(isset($projects) && !empty($projects)):?>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_content" id="print-list">
            <h1><center> List of Projects</center></h1>
            <br />
            <table id="datatable-buttons" class="table table-striped table-bordered" data-order="[[0, &quot;asc&quot;]]">
              <thead>
                <tr>
                  <!-- <th>Grantee ID#</th> -->
                  <th>Project Title</th>
                  <th>Project Amount (USD)</th>
                  <th>Project Description</th>
                  <th>Start Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($projects as $d){ ?>
                <tr>
                  <!-- <td><?php //echo str_pad($d->id,4,'0', STR_PAD_LEFT); ?></td> -->
                  <td><?php echo $d->proj_name; ?></td>
                  <td><?php echo number_format((float)$d->proj_amnt,2); ?></td>
                  <td><?php echo $d->proj_desc; ?></td>
                  <td><?php echo date('j F,Y',strtotime($d->created_at)); ?></td>
                  <td><a href="<?php echo base_url('programs/view-documents/'.$d->pid); ?>"><i class="fa fa-search"></i> View Documents</a></td>
                </tr>
                <?php }; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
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
<script>

  function myFunction() {
      // Declare variables 
      var input, filter, table, tr, td, i;
      input = document.getElementById("input-filter");
      filter = input.value.toUpperCase();
      table = document.getElementById("myTable");
      tr = table.getElementsByTagName("tr");

      // Loop through all table rows, and hide those who don't match the search query
      for (i = 1; i < tr.length; i++) {
        td = tr[i].getElementsByTagName("td")[0];
        if (td) {
          if (td.innerHTML.toUpperCase().indexOf(filter) > -1) {
            tr[i].style.display = "";
          } else {
            tr[i].style.display = "none";
          }
        } 
      }
  }

  window.addEventListener('load', function () {

    $('.show-profile').on('click',function(){

    var id = $(this).data("id");

    // if($id != ''){
    $.ajax({
        url : "<?php echo base_url('showProfile');?>",
        method : "POST",
        data : {id:id},
        success: function(data){
        $('#profile_details').html(data);
        $('#profileDetails').modal('show');
        }
    });       
    // }
    });

    $('#filter-go').on('click', function (e) {
        e.preventDefault();
        window.location = '<?php echo base_url('approved-expenses/'); ?>'+ $('#mydate')[0].value;
    });

  });
</script>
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
        mywindow.close(); 
      });      

    });
  });
</script>