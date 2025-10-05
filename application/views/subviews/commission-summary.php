<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <!-- <a href="<?php //echo base_url('add-deposit/')?>" class="btn btn-primary">Add Deposit</a> -->
        <h2>Commission Reports</h2>
      </div>
    </div>
    <div class="clearfix"></div>
    <br>
  <?php if(isset($summary) && !empty($summary)):?>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div class="x_content" id="print-list">
            <div class="container">
                <h2>Cumulative Commission Summary</h2>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Account No</th>
                            <th>Deposit Cycles</th>
                            <th>Total Deposits</th>
                            <th>Total Commission</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($summary as $row): ?>
                        <tr>
                            <td><?= $row->fname.' '.$row->lname; ?></td>
                            <td><?= $row->account_no; ?></td>
                            <td><?= $row->cycles; ?></td>
                            <td><?= number_format($row->total_deposits, 2); ?></td>
                            <td><?= number_format($row->total_commission, 2); ?></td>
                            <td>
                                <button class="btn btn-info btn-sm" 
                                    onclick="openDetails(<?= $row->account_no; ?>)">View Details</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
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

    function openDetails(account) {
        $.get("<?= base_url('commission-details/'); ?>" + account, function(data){
            $("#detailsContent").html(data);
            $("#detailsModal").modal('show');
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

    $('#filter-go').on('click', function (e) {
        e.preventDefault();
        window.location = '<?php echo base_url('generate-reports/'.$this->uri->segment(2).'/'); ?>'+ $('#mydate')[0].value;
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

<!-- Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header"><h4 class="modal-title">Commission Details</h4></div>
      <div class="modal-body" id="detailsContent"></div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>