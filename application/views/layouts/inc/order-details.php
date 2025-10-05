<!-- pag9content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title">
        <div class="row">          
          <div class="col-md-6 col-md-offset-3">
            <!-- <a href="<?php //echo base_url('new-order') ?>" class="btn  btn-success pull-right" style="margin-top: 10px; ">New Order</a> -->
            <a class="btn btn-danger" href="<?php echo base_url('pharm-orders/');?>">Back to Orders</a>
            <h3><center>Order Receipt Details</center><!-- <?php //echo $orders->id; ?> --></h3>

          </div>
        </div>
      </div>
    </div>

    <div class="clearfix"></div>
     <br>
    <div class="row">
      <div class="col-md-6 col-md-offset-3">
        <div class="x_panel">
          <div class="x_content">
             <div id="print-section" >
                <?php foreach ($settings as $set) {?>
                 <div class="details-header text-center" >
                    <h3><?php echo $set->name; ?></h3>
                    <?php echo $set->address?>, <?php echo $set->location?><br />
                    <?php echo $set->cnum?> / <?php echo '0200808349 / 0244621826'?><br /> 
                    <p class="text-center"><?php echo $set->email?></p>
                    <p style="font-weight: bolder;color:black;">OFFICIAL RECEIPT</p>
                    <p></p>
  				       </div>
                <?php }?>
                 <div id="coupon">
                 <table style="width: 100%; font-size: 14px;">
                    <?php 
                    $id = $this->uri->segment('3');
                    $this->db->where('id', $id);
                    $t = $this->db->get('orders')->result();

                    foreach ($t as $key) {
                    ;?>
                    <tr>
                      <td>Order #:</td>
                      <td style="font-weight: bolder;"><?php echo str_pad($key->id, 4, '0',STR_PAD_LEFT);?></td>
                    </tr>
                    <tr>
                      <td>Timestamp : </td>
                      <td style="font-weight: bolder;"><?php echo $key->ordered_at; ?></td>
                    </tr>
                    <?php ;}?>
                </table>
                <table class="table">
                  <tr style="background-color:black;color:white;">
                  <!-- <tr style=""> -->
                    <th>Product</th>
                    <!-- <th>Dosage</th> -->
                    <th>Unit Price</th>
                    <th>Quantity</th>
                    <th>Amount</th>
                  </tr>
                  <br>
                  <tbody id="order-table">
                    <?php foreach ($orders as $key => $od) :?>
                      <tr>
                        <td><?php echo $od->name; ?></td>
                        <!-- <td><?php //echo $od->p_desc; ?></td> -->
                        <td><?php echo number_format($od->price,2); ?></td>
                        <td><?php echo $od->qty; ?></td>
                        <td><?php echo number_format($od->total_amnt,2); ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                  <tr class="h5">
                    <td colspan="3" style="font-weight: bolder;color:black;"><h4>Total</h4></td>
                    <td style="font-weight:bold;color:black;">GHS <?php echo number_format($od->order_amnt, 2); ?></td>
                  </tr>
                </table>
                </div>
				        <hr>
                <table style="width: 100%; font-size: 14px;">
                    <tr>
                      <td class="text-left">Amount Paid</td>
                      <td class="text-right" style="font-weight: bolder;"><?php echo number_format($od->order_amnt, 2); ?></td>
                    </tr>
                    <tr>
                      <td class="text-left">Change</td>
                      <td class="text-right" style="font-weight: bolder;"><?php echo number_format(00, 2); ?></td>
                    </tr>
                </table>
                <hr>
                <!-- <p>Amount in words: <b style="color:black;"><?php //echo $this->m->ConvertWords($od->order_amnt)?></b></p> -->
                <!-- <p class="text-center">Total amount includes 3% VAT.</p> -->
                <h4 class="text-center">Thank You.</h4>
                <div class="text-center">
                  <img src="<?php  echo base_url('barcode.php?text=RB-'.str_pad(@$od->oid, 5, '0', STR_PAD_LEFT)); ?>" alt="">
                  <img src="<?php  echo base_url('genBarCode'); ?>" alt="">
				        <p style="font-weight:bolder;color:black;">Developed by Tech Image Solutions - 0207 902151</p>
                </div>
      				<style>
      					.no-print{
      						display: none;
      					}
      					
      					@media print{
      						
      					}
                </style>
             </div>
			  
          </div>		   
        </div>
		<?php if(empty($od->printed)): ?>
      <div class="form-group">
        <button class="btn btn-primary print-receipt pull-left" type="button" data-id="<?php echo @$od->id ?>"><i class="fa fa-print"></i> Print Receipt</button>
        <!-- <button class="btn btn-danger print-coupon pull-left" type="button" data-id="<?php //echo @$od->id ?>"><i class="fa fa-print"></i> Print Coupon</button> -->
      </div>
    </div>

    </div>
    <?php endif; ?>
  </div>
</div>
<!-- /page content -->

<script type="text/javascript">
  window.addEventListener('load', function () {

    $('.print-receipt').on('click', function(event) {
      event.preventDefault();
		
     var head = document.getElementsByTagName('head')[0].innerHTML;;
     var mywindow = window.open('', 'PRINT', 'height=500,width=800');

      mywindow.document.write(head);
      mywindow.document.write($('#print-section').html());
      mywindow.document.close(); // necessary for IE >= 10
      mywindow.focus(); // necessary for IE >= 10
      
      mywindow.addEventListener('load', function () {
        mywindow.print(); 
        mywindow.close(); 
      });      

    });

    $('.print-coupon').on('click', function(event) {
      event.preventDefault();
    
     var head = document.getElementsByTagName('head')[0].innerHTML;;
     var mywindow = window.open('', 'PRINT', 'height=500,width=800');

      mywindow.document.write(head);
      mywindow.document.write($('#coupon').html());
      mywindow.document.close(); // necessary for IE >= 10
      mywindow.focus(); // necessary for IE >= 10
      
      mywindow.addEventListener('load', function () {

        mywindow.print(); 
        mywindow.close(); 
      });      

    });
  });

</script>
