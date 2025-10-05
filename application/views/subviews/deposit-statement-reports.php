<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="row">
      <div class="col-md-12">
        <h1>Deposits Statement Report</h1>
        Deposits from: <?php echo date('j F, Y', strtotime(@$from)).' - '.date('j F, Y', strtotime(@$to)); ?><br/>
        <a href="<?php echo base_url('deposits-statement-report/')?>" class="btn btn-danger">Back</a>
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
                <?php 
                  $gross = $this->db->where("created_at >= '$from' AND created_at <= '$to 23:59:59'")->select_sum('dep_amnt')->get('transactions')->result();
                ?>
            <h2 class="text-center"> Deposits Statement Report</h2>
            <h5 class="text-center"> Deposits from: <?php echo date('j F, Y', strtotime(@$from)).' - '.date('j F, Y', strtotime(@$to)); ?></h5><br />
            <hr>
            <?php if(isset($deposits) && !empty($deposits)):?>
          	<table  class="table">
              <thead>
                <tr>
                  <th>Deposit Date</th>
                  <th>Agent Name</th>
                  <th>Account Name</th>
                  <th>Account #</th>
                  <th>Deposit Amount</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  $tsum = 0;
                  $qsum = 0;
                ;?>
              	<?php foreach($deposits as $d){ ?>
                <tr>
                  <td><?php echo date('j, F',strtotime($d->created_at)); ?></td>
                  <td><?php echo $d->afn.' '.$d->aln.' - '.$d->agent_id; ?></td>
                  <td><?php echo $d->fname.' '.$d->lname; ?></td>
                  <td><?php echo $d->cno;?></td>
                  <td><?php echo number_format((float)$d->dep_amnt,2); $qsum += (float) $d->dep_amnt;?></td>
                </tr>
                <?php }; ?>
                <tr>
                  <td style="font-weight:bolder;color:black;" colspan="1">Total Deposits: </td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td style="font-weight:bolder;color:black;"><?php echo number_format($qsum,2);?></td>
                </tr>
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
      <button class="print-section btn btn-success">Print List</button>
		<a href="<?php echo base_url('deposits-statement-report/')?>" class="btn btn-danger">Back</a>
    </div>
  </div>
</div>
<!-- /page content -->
<script type="text/javascript">
  window.addEventListener('load', function () {

    $('#filter-go').on('click', function (e) {
            e.preventDefault();
            window.location = '<?php echo base_url('deposits-statement-report/'); ?>' + $('#mydate')[0].value;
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