<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">

      </div>
    </div>
    <div class="clearfix"></div>
    <br>
    <?php $this->load->view('layouts/date-range')?>
  <?php if(isset($withdraws) && !empty($withdraws)):?>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_content" id="print-list">
            <h1><center> List of Withdrawals</center></h1>
            <br />
            <table id="datatable-buttons" class="table table-striped table-bordered">
              <thead>
                <tr>
                  <th>Trans Date</th>
                  <th>Account #</th>
                  <th>Client Name</th>
                  <th>Previous Amount</th>
                  <th>Withdrawal Amount</th>
                  <th>Balance</th>
                  <!-- <th>Action</th> -->
                </tr>
              </thead>
              <tbody>
                <?php foreach($withdraws as $d){ ?>
                <tr>
                  <td><?php echo date('j F,Y',strtotime($d->created_at)); ?></td>
                  <td><?php echo $d->cno; ?></td>
                  <td><?php echo $d->fname.' '.$d->lname; ?></td>
                  <td><?php echo number_format((float)$d->main_bals,2); ?></td>
                  <td><?php echo number_format((float)$d->w_amnt,2); ?></td>
                  <td><?php echo !empty($d->bals) ? number_format((float)$d->bals,2) : '0.00'; ?></td>
                  <!-- <td><a href="<?php //echo base_url('edit-withdrawal/'.$d->id)?>"><span class="fa fa-pencil"> Edit</span></a></td> -->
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
        window.location = '<?php echo base_url('withdrawals-list/'); ?>'+ $('#mydate')[0].value;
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

<!--Profile Modal -->
<div class="modal fade" id="profileDetails" tabindex="-1" role="dialog" aria-labelledby="imageDetailsLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imageDetailsLabel">Patient Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="#" method="POST" enctype="multipart/form-data">
        <div class="modal-body" id="profile_details"> 
            
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </form>
    </div>
  </div>
</div>