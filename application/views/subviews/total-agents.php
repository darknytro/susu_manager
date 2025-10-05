<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="row">
      <div class="col-md-12">
        <h1>TOTAL AGENTS LIST</h1>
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
            <h2 class="text-center"> Agents Total List</h2>
            <hr>
            <?php if(isset($agents) && !empty($agents)):?>
          	<table  class="table">
              <thead>
                <tr>
                  <th>Agent Name</th>
                  <th>Agent Code</th>
                  <th>Contact #</th>
                  <th>Assigned Number</th>
                </tr>
              </thead>
              <tbody>
                <?php 
                  $tsum = 0;
                  $qsum = 0;
                ;?>
              	<?php foreach($agents as $d){ ?>
                <tr>
                  <td><?php echo $d->fname.' '.$d->lname; ?></td>
                  <td><?php echo $d->agent_id;?></td>
                  <td><?php echo $d->contact_no;?></td>
                  <td><?php echo $d->assigned_no;?></td>
                </tr>
                <?php }; ?>
                <tr>
                  <td style="font-weight:bolder;color:black;" colspan="1">Total Agents: </td>
                  <td></td>
                  <td></td>
                  <?php $ret = $this->db->get('agents')->num_rows()?>
                  <td style="font-weight:bolder;color:black;"><?php echo number_format($ret,2);?></td>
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
    </div>
  </div>
</div>
<!-- /page content -->
<script type="text/javascript">
  window.addEventListener('load', function () {

    $('#filter-go').on('click', function (e) {
            e.preventDefault();
            window.location = '<?php echo base_url('view-customers/'.$this->uri->segment(2).'/'); ?>' + $('#mydate')[0].value;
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