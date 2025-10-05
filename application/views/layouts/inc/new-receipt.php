

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title">
              <div>
                <h3>New Stock Updates <small style="color:red;">Details of all part numbers (original & OEM)</small></h3>
              </div>
            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Stock Update Info <small></small></h2>
                    <a class="btn btn-success" href="<?php echo base_url('new-item/');?>">Add New Product</a>
                    <ul class="nav navbar-right panel_toolbox">
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                    <p class="text-muted font-13 m-b-30">
                      Update stock quantity of part numbers
                    </p>
                    <table id="datatable-buttons" class="table table-stripped table-bordered">
                      <thead>
                        <tr>
                          <th>Part #</th>
                          <th>Description</th>
                          <th>Qty Instock</th>
                          <th>Unit Price</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if($parts){
                          foreach($parts as $part)
                        { 
                        ;?>
                        <tr>
                          <td><?php echo $part->name ;?></td>
                          <td><?php echo $part->p_desc ;?></td>
                          <td><?php echo $part->qty ;?></td>
                          <td><?php echo $part->sprice ;?></td>
                          <td>
                            <a href="<?php echo base_url('update-quantity/'.$part->id)?>" id="<?php echo $part->id?>"><i class="fa fa-plus"></i> Update Quantity</a>
                          </td>
                        </tr>
                        <?php
                          }
                        }                        
                        ;?>
                      </tbody>
                    </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /page content -->

        <!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content col-md-5">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Part Quantity</h4>
      </div>
      <div class="modal-body">
        <form action="<?php echo base_url('adQty');?>" method="post">
          <input type="hidden" name="p_id" value="<?php echo $part->id;?>">
          <div class="form-group">
              <div class="text-center">
                <label for="quantity">Enter Quantity</label>
                <input type="number" id="qty" name="qty" class="form-control" required>
              </div>
          </div>
          <div class="ln_solid"></div>
          <div class="form-group"><center>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-success" name="btnSave">Save</button></center>
          </div>    
        </form>
      </div>
      <div class="modal-footer">  
      </div>
    </div>
  </div>
</div>

      