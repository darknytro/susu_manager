<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
      
      </div>
    </div>
    <div class="clearfix"></div>
    <br>
  <?php if(isset($customers) && !empty($customers)):?>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_content" id="print-list">
            <h3>Monthly Deposits - <?= $year ?></h3>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Total Deposits</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($monthly as $row): ?>
                    <tr>
                        <td><?= date("F", mktime(0, 0, 0, $row->month, 1)) ?></td>
                        <td><?= number_format($row->total, 2) ?></td>
                        <td>
                            <!-- View Details -->
                            <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#detailsModal" 
                                    onclick="loadMonthDetails(<?= $id ?>, <?= $yr ?>, <?= $row->month ?>)">
                                View Details
                            </button>

                            <!-- Make Withdrawal -->
                            <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#withdrawModal">
                                Make Withdrawal
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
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

<!-- Withdrawal Modal -->
<div class="modal fade" id="withdrawModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= base_url('tellers/make-withdrawal/'.$id) ?>" method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Make Withdrawal</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
            <label>Amount</label>
            <input type="number" name="withdrawal_amount" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Reference</label>
            <input type="text" name="withdrawal_ref" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>

<!-- Month Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Month Deposit Details</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body" id="monthDetails">
            <!-- AJAX content loads here -->
        </div>
    </div>
  </div>
</div>
<script>

  function loadMonthDetails(customerId, year, month) {
      $("#monthDetails").html("Loading...");
      $.get("<?= base_url('tellers/deposits-by-month/') ?>" + customerId + "/" + year + "/" + month, function(data) {
          $("#monthDetails").html(data);
      });
  }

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

