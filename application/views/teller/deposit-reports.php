<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="row">
      <div class="col-md-12">
        <h1>Deposit Reportings</h1>
        <?php $this->load->view('layouts/date-range')?>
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
            <?php if(isset($deposits) && !empty($deposits)):?>
                <div class="text-center">
                    <h2>Deposit Report for <?= $customer->fname . " " . $customer->lname ?> </h2>
                    <p><strong>Account No:</strong> <?= $customer->account_no ?></p>
                </div>

                <table class="table table-bordered table-striped mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Deposit Ref</th>
                            <th>Amount</th>
                            <th>Agent ID</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($deposits)): ?>
                            <?php foreach ($deposits as $i => $d): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= $d->deposit_ref ?></td>
                                    <td>₵<?= number_format($d->deposit_amnt, 2) ?></td>
                                    <td><?= $d->agent_id ?></td>
                                    <td><?= date('d M Y H:i', strtotime($d->created_at)) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center">No deposits found</td></tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="2">Total Deposits</th>
                            <th colspan="3">₵<?= number_format($total, 2) ?></th>
                        </tr>
                    </tfoot>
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
      <button class="print-section btn btn-success">Print List</button>
		<a href="<?php echo base_url('tellers/generate-reports/')?>" class="btn btn-danger">Back</a>
    </div>
  </div>
</div>
<!-- /page content -->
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