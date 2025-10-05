<!-- page content -->
<div class="right_col" role="main">
  <div class="">
    <div class="page-title">
      <div class="title_left">
        <h3><?php if(isset($_GET['s']) && !empty($_GET['s'])){
			echo 'Seach Results for <em>'.esc($_GET['s']).'</em>';
		}elseif(isset($group)){
			echo 'Customers in '.esc($group->name);
		}else{
			echo 'All Users';
		}	?></h3><br>
      </div>

      <div class="title_right">
        <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right text-right">
          <a href="<?php echo base_url('new-user/') ?>" class="btn btn-success">New User</a><br>
        	
        </div>
      </div>
    </div>

    <div class="clearfix"></div>
	<?php if(isset($accnts) && !empty($accnts)):?>
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
          <!--<div class="x_title">
            <h2>Button Example <small>Users</small></h2>
          </div> -->
          <div class="x_content">
            <table id="datatable-buttons" class="table table-striped table-bordered">
              <thead>
                <tr>
                  <th>Full Name</th>
                  <th>Phone</th>
                  <th>Privilege</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
              	<?php foreach($accnts as $user): ?>
	                  <td><?php echo $user->fname.' '.$user->lname; ?></td>
	                  <td><?php echo $user->cnum; ?></td>
                    <td><?php echo $user->dept_name; ?></td>
                    <td><?php 
                      $cats = array('0' => 'Deactivated', '1' => 'Activated');
                      $bs = set_value('priv', @$user->priv);

                      foreach($cats as $k => $c){
                        if($bs == $k)
                        echo $c;
                      }
                    ?></td>
	                  <td><a href="<?php echo base_url('edit-user/'.$user->id); ?>" class="pay"><i class="fa fa-pencil"></i> Edit</a> | <a href="<?php echo base_url('activate-user/'.$user->id); ?>" class="pay"><i class="fa fa-edit"></i> Change Status</a> | <a href="<?php echo base_url('reset-password/'.$user->id); ?>" class="pay"><i class="fa fa-edit"></i> Reset Password</a>
	                  </td>
	                </tr>
				<?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
	<?php else: ?>
	  	<p>No records found.</p>
	<?php endif; ?>
    </div>
  </div>
</div>
<!-- /page content -->