<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
      </div>
    </div>

    <div class="clearfix"></div>
    <br>
    <h2>Total Orders Value is : <b>GHS <?php $this->db->select_sum('order_amnt'); $q = $this->db->get('orders')->result(); echo number_format($q[0]->order_amnt);?></b></h2>
	<?php if(isset($orders) && !empty($orders)):?>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel"> 
          <div class="x_content">
            <table id="datatable-buttons" class="table table-striped table-bordered" data-order="[[0, &quot;desc&quot;]]">
              <thead>
                <tr>
                  <th>Order ID</th>
                  <th>Amount</th>
                  <th>Timestamp</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
              	<?php foreach($orders as $order): ?>
              		<tr class="table_row">
	                  <td><?php echo str_pad($order->id, 4, '0', STR_PAD_LEFT) ?></td>
	                  <td><?php echo number_format($order->order_amnt,2); ?></td>
                    <td><?php echo $order->ordered_at; ?></td>
                    <td><a href="<?php echo base_url('receipt-details/'.$order->id); ?>" class="pay"><i class="fa fa-file"></i> View Receipt</a>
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
<script>
  window.addEventListener('load', function () {

    $('#myDatepicker').datetimepicker({
        format: 'YYYY-MM-DD',
        allowInputToggle: true
    });

    $('#filter-go').on('click', function (e) {
        e.preventDefault();
        window.location = '<?php echo base_url('orders/'); ?>' + $('#myDatepicker')[0].value;
    });

  });
</script>
<!-- /page content -->