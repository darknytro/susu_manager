<script src="<?php echo base_url('assets') ;?>/vendors/jquery/dist/jquery.min.js"></script>
<!-- pag9content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3><?php echo (@$order)? 'Modify - '.$order->id : 'New Order'; ?></h3>
      </div>
    </div>
    <div class="title_right">
      <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
        <div class="input-group">
            <input type="text" class="form-control" id="input-filter" placeholder="Search Products">
            <span class="input-group-btn">
            <button class="btn btn-default" id="filter-items" type="submit">Go!</button>
          </span>
        </div>
      </div>
    </div> 
    <div class="clearfix"></div>
    <div class="row">
      <div class="col-md-7">
        <div class="x_panel">
          <div class="x_content">
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" method="POST" action="<?php echo base_url('saveOrderPharm'); ?>">
              <div class="row">
              </div>
              <br>
              <div class="text" style="color:red; font-weight:bolder;">
                <?php 
                    echo 'To add product to cart click "ADD TO CART" button';
                ;?>
              </div><br />
              <table class="table">
                <tr>
                  <th>Product</th>
                  <!-- <th>Dosage</th> -->
                  <th>Quantity</th>
                  <th>Price</th>
                  <th>Amount</th>
                  <th>Action</th>
                </tr>
                <tbody id="order-table"> 
                </tbody>
              </table>
              <div class="ln_solid"></div>
              <div class="ln_solid"></div>
              <div class="form-group">
                <div class="col-md-12 text-center">
                  <button type="submit" class="btn btn-success" name="btnSaveOrder">Submit</button>
                  <a href="<?php echo base_url('pharmCart');?>" class="btn btn-danger">Empty Cart</a>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div class="col-md-5">
        <div class="x_panel">
          <div class="x_content drugs-content">
            <h2>Products Lists</h2>
            <div class="row itemsHOLDER">
              <?php if(isset($items) && !empty($items)):?>
                  <table class="table table-striped" id="searchTable" width="100%">
                      <th>Name</th>
                      <!-- <th>Description</th> -->
                      <th>Stock</th>
                      <th>Price</th>
                      <th>Action</th>
                    <tbody>
                    <?php foreach($items as $i => $item):?>
                      <tr>
                        <td><?php echo $item->name?></td>
                        <!-- <td><input type="text" name="desc" value="<?php //echo $item->p_desc?>"></td> -->
                        <td><?php echo $item->qty?></td>
                        <td><?php echo $item->sprice?></td>
                        <td><button href="#" class="menu-wraper add_cart btn-round btn-success" data-index="<?php echo $i;  ?>" data-productid="<?php echo $item->id ?>" data-productname="<?php echo $item->name ?>" data-price="<?php echo $item->sprice ?>" data-desc="<?php echo $item->p_desc ?>" data-qty="<?php echo $item->qty ?>"><i class="fa fa-plus"></i> Add</button></td>
                      </tr>
                    <?php endforeach;?>
                    </tbody>
                  </table>
              <?php else: ?>
                  <p>No items in stock.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- /page content -->
<script>
  $(document).ready(function(){
    $("#input-filter").on("keyup",function(){
      var value = $(this).val().toLowerCase();
        $(".itemsHOLDER tr").filter(function(){
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
      });
    });
  });
</script>

<script type="text/javascript">

    // var items = JSON.parse('<?php //echo str_replace("'", '&apos;', json_encode($items)); ?>');

    window.addEventListener('load', function(){


      $(document).ready(function(){

        $('.add_cart').click(function(){
          var id    = $(this).data("productid");
          var name  = $(this).data("productname");
          var price = $(this).data("price");
          // var desc = $(this).data("desc");
          var qty = 1;
          var mqty = $(this).data("qty");

          if((qty != ' ' && qty > 0) && (qty <= mqty)){
            $.ajax({
              url : "<?php echo base_url();?>addPharm",
              method : "POST",
              data : {id: id, name: name, price: price, qty: qty},
              success: function(data){
                $('#order-table').html(data);
              }
            });
          } else {
            alert("Please update your quantity");
          }        

        });

        
        $('#order-table').load("<?php echo base_url('load_cart_pharm');?>");

        
        $(document).on('click','.remove_cart',function(){
          var row_id = $(this).attr("id");
          if (confirm("Are you sure to remove this item?")){
            $.ajax({
              url : "<?php echo site_url('removePharm');?>",
              method : "POST",
              data : {row_id : row_id},
              success :function(data){
                alert("Item removed from cart");
                  $('#order-table').html(data);
              }
          });
          } else {
            return false;
          } 
          
        });

        $('#paid').keyup(function(event) {
          diff();
        });

        function diff(){
          var paid = $('#paid').val();
          var oAmount = $('#order-amount').val();

          $('#diff').val(parseFloat(oAmount).val() - parseFloat(paid).val());

        }

      });

  });

</script>
