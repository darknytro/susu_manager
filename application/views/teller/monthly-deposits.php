<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="row">
      <div class="col-md-12">
        <h1>Deposit Reportings</h1>
        <?php $this->load->view('layouts/date-range-years')?>
      </div>
    </div>
    <div class="clearfix"></div>
    <div class="row center">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <div id="print-table" class="col-md-12">
            <?php foreach ($settings as $set) {?>
                 <div class="details-header text-center" >
                    <h3><?php echo $set->name; ?></h3>
                    <?php echo $set->address?>, <?php echo $set->location?><br />
                    <?php echo $set->cnum?><br /> 
                    <p class="text-center"><?php echo $set->email?></p>
                    <p></p>
                 </div>
                <?php }?>
                <br />
                <div class="text-center">
                  <?php 
                    $inf = $this->db->where('account_no',$customer_id)->get('clientele')->row();
                  ?>
                  <h3>Customer Name: <?= $inf->fname.' '.$inf->lname?></h3>
                  <h4>Account #: <?= $customer_id?></h3>
                  <h4>Actual Balance: <?= number_format($inf->account_bal,2)?></h4>
                </div>
            <?php if(isset($monthly) && !empty($monthly)):?>
                <div class="text-center">
                    <h3>Monthly Deposits - <?= $year ?></h3>
                </div>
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
                                      onclick="loadMonthDetails(<?= $customer_id ?>, <?= $year ?>, <?= $row->month ?>)">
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
      <!-- <button class="print-section btn btn-success">Print List</button> -->
		<a href="<?php echo base_url('tellers/customer-lists/')?>" class="btn btn-danger">Back</a>
    </div>
  </div>
</div>
<!-- /page content -->

<!-- Withdrawal Modal -->
<div class="modal fade" id="withdrawModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= base_url('tellers/make-withdrawal/'.$customer_id) ?>" method="post" class="modal-content">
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
</script>
<script type="text/javascript">
  window.addEventListener('load', function () {

    $('#filter-go').on('click', function (e) {
            e.preventDefault();
            window.location = '<?php echo base_url('tellers/deposit-reports/'.$this->uri->segment(3).'/'); ?>' + $('#mydate')[0].value;
    });

    $('.print-section').on('click', function(event) {
      event.preventDefault();

     var head = document.getElementsByTagName('head')[0].innerHTML;
     var mywindow = window.open('', 'PRINT', 'height=500,width=800');

      mywindow.document.write(head);
      mywindow.document.write($('#print-table').html());

      mywindow.document.close(); // necessary for IE >= 10
      mywindow.focus(); // necessary for IE >= 10
      
      mywindow.addEventListener('load', function () {
        mywindow.print(); 
        mywindow.close(); 
      }); 
      

    });

  });
</script>