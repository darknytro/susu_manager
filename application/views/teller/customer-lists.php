<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
      <a href="<?php echo base_url('tellers/new-customer/')?>" class="btn btn-primary">Add Customer</a>
      </div>
    </div>
    <div class="clearfix"></div>
    <br>
  <?php if(isset($customers) && !empty($customers)):?>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_content" id="print-list">
            <h1><center> List of Customers</center></h1>
            <br />
            <table id="datatable-buttons" class="table table-striped table-bordered">
              <thead>
                <tr>
                  <th>Agent #</th>
                  <th>Account #</th>
                  <th>Customer Name</th>
                  <th>Phone</th>
                  <th>Account Balance</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($customers as $d){ ?>
                <tr>
                  <td><?php echo $d->agent_id; ?></td>
                  <td><?php echo $d->account_no; ?></td>
                  <td><?php echo $d->fname.' '.$d->lname; ?></td>
                  <td><?php echo $d->contact_no; ?></td>
                  <td><?php echo !empty($d->account_bal) ? number_format((float)$d->account_bal,2) : '0.00'; ?></td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action
                        <span class="caret"></span>
                      </button>
                        <ul class="dropdown-menu">
                          <li><a href="<?php echo base_url('tellers/new-deposit/'.$d->id); ?>">New Deposit</a></li>
                          <li><a href="<?php echo base_url('tellers/client-report/'.$d->account_no); ?>">Client Report</a></li>
                          <li><a href="<?php echo base_url('tellers/edit-customer/'.$d->id); ?>">Edit Profile</a></li>
                        </ul>
                    </div>
                  </td>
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