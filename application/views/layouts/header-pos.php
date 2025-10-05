<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>S-SAAS | POS MANAGER </title>

    <!-- Bootstrap -->
    <link href="<?php echo base_url('assets') ;?>/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Multiselect-->
    <link href="<?php echo base_url('assets') ;?>/vendors/bootstrap-multiselect/dist/css/bootstrap-multiselect.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="<?php echo base_url('assets') ;?>/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?php echo base_url('assets') ;?>/vendors/nprogress/nprogress.css" rel="stylesheet">
    <!-- bootstrap-daterangepicker -->
    <link href="<?php echo base_url('assets') ;?>/vendors/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.min.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.structure.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.structure.min.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.theme.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.theme.min.css" rel="stylesheet">
    

    <!-- Custom Theme Style -->
    <link href="<?php echo base_url('assets');?>/build/css/custom.min.css" rel="stylesheet">
    <link href="<?php echo base_url('assets');?>/build/css/custom.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/build/')?>favicon.ico"/>
  </head>

  <body class="nav-sm">
    <div class="container body">
      <div class="main_container">
        <div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <!-- <a href="<?php //echo base_url() ?>" class="site_title"><i class="fa fa-paw"></i> <span>S-PHARM</span></a> -->
            </div>
            <div class="clearfix"></div>
            <!-- menu profile quick info -->
            <?php ;?>
            <div class="profile clearfix">
              <div class="profile_pic">
                <img src="<?php echo base_url('assets/images.png')?>" alt="..." class="img-circle profile_img">
              </div>
              <div class="profile_info">
                <span>Welcome</span>
                <h2><?php echo $this->session->userdata('name').' '.$this->session->userdata('sname')?></h2>
              </div>
            </div>
            <!-- /menu profile quick info -->
            <br />
            <!-- sidebar menu -->
            <!-- <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
                <ul class="nav side-menu">
                  <li><a href="<?php //echo base_url('users/orders/') ?>">ORDERS</a></li>
                </ul>
              </div>
            </div> -->
            <!-- /sidebar menu -->
            <!-- /menu footer buttons -->
            <div class="sidebar-footer hidden-small">
              <a data-toggle="tooltip" data-placement="top" title="Settings">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="FullScreen">
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Lock">
                <span class="glyphicon glyphicon-eye-close" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Logout" href="login">
                <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
              </a>
            </div>
            <!-- /menu footer buttons -->
          </div>
        </div>

        <!-- top navigation -->
        <div class="top_nav">
          <div class="nav_menu">
            <nav>
              <div class="nav toggle">
                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
              </div>

              <ul class="nav navbar-nav navbar-right">
                <li class="">
                  <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                    <img src="<?php echo base_url('assets/images.png')?>" alt=""><?php echo $this->session->userdata('name').' '.$this->session->userdata('sname')?>
                    <span class=" fa fa-angle-down"></span>
                  </a>
                  <ul class="dropdown-menu dropdown-usermenu pull-right">
                    <li><a href="javascript:;"> Profile</a></li>
                    <li><a href="<?php echo base_url('logout') ;?>"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
                  </ul>
                </li>
                <?php
                  $this->db->where('id',$this->session->userdata('branch_id'));
                  $b_id = $this->db->get('branch')->result();
                  $exches = $this->db->get('products')->result();
                ?>
                <?php foreach($exches as $exch):?>
                <li><a href="#" style="background-color:white"><span><?php echo $exch->product_name?> Rate = <?php echo number_format($exch->sell_price,2);?></span></a></li>
                <?php endforeach;?>
                <li><a href="#" style="background-color:yellow;"><span id="ct"><?php echo $b_id[0]->b_name;?></span></a></li>
                <li><a href="<?php echo base_url('index/');?>" class="fa fa-building"> DASHBOARD</a></li>
                <li><a href="<?php echo base_url('new-sale/'.$this->uri->segment(2));?>" class="fa fa-refresh"> REFRESH</a></li>
              </ul>
            </nav>
          </div>
        </div>
        <!-- Loyalty Card Search Modal -->
        <div class="modal fade" id="searchCard" tabindex="-1" role="dialog" aria-labelledby="orderDetailsLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="orderDetailsLabel">Check Loyalty Card Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body" id="searchDetails">
              <div class="row">
                <div class="col-md-7">
                  <div class="form-group">
                    <label >Search Loyalty Card</label><br>
                    <div>
                      <input type="text" name="card_ref" id="search" autofocus class="form-control" placeholder="Search Card Number">
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>
        </div>
        <!-- Branch Product Search Modal -->
        <div class="modal fade" id="searchProduct" tabindex="-1" role="dialog" aria-labelledby="orderDetailsLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="orderDetailsLabel">Search Product from branches</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body" id="searchDetails">
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>
        </div>
