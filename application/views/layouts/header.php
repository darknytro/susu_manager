<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>GREAT 15 | SUSU MANAGER </title>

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

    <!-- Custom Theme Style -->
    <link href="<?php echo base_url('assets') ;?>/build/css/custom.min.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/build/css/custom.css" rel="stylesheet">

    <!-- Jquery UI -->

    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.min.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.structure.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.structure.min.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.theme.css" rel="stylesheet">
    <link href="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.theme.min.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/build/')?>favicon.ico"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">
        <div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <a href="<?php echo base_url() ?>" class="site_title"> <span style="font: size 14px;">Great15 Manager</span></a>
            </div>
            <div class="clearfix"></div>
            <!-- menu profile quick info -->
            <?php ;?>
            <div class="profile clearfix">
              <div class="profile_pic">
                <img src="<?php echo base_url('assets/login/g15.jpg')?>" height="40px" width="40px" alt="..." class="img-circle profile_img">
              </div>
              <div class="profile_info">
                <span>Welcome</span>
                <h2><?php echo $this->session->userdata('name').' '.$this->session->userdata('sname')?></h2>
              </div>
            </div>
            <!-- /menu profile quick info -->
            <br />
            <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
                <ul class="nav side-menu">
                  <li><a href="<?php echo base_url('') ?>">DASHBOARD</a></li>
                  <li><a href="#"><i class="fa fa-users"></i> Clients <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url('client-lists/'); ?>">Client List</a></li>
                      <!-- <li><a href="<?php //echo base_url('account-categories/'); ?>">Account Categories</a></li> -->
                      <li><a href="<?php echo base_url('clients-import/'); ?>">Import Clients</a></li>
                    </ul>
                  </li>
                  <li><a href="#"><i class="fa fa-user"></i> Agents <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url('agent-lists/'); ?>">Agent List</a></li>
                      <li><a href="<?php echo base_url('agent-categories/'); ?>">Agent Categories</a></li>
                    </ul>
                  </li>
                  <li><a href="#"><i class="fa fa-building"></i> Deposits <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url('deposit-lists/'); ?>">Deposit List</a></li>
                    </ul>
                  </li>
                  <li><a href="#"><i class="fa fa-briefcase"></i> Withdrawals <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url('withdrawals-list/'); ?>">Withdrawal List</a></li>
                      <!-- <li><a href="<?php //echo base_url('make-withdrawal/'); ?>">Make Withdrawal</a></li> -->
                    </ul>
                  </li>
                  <li><a href="#"><i class="fa fa-bank"></i> Transaction Records <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url('add-deposit/'); ?>">Add Deposit</a></li>
                      <li><a href="<?php echo base_url('transaction-lists/'); ?>">Transaction Lists</a></li>
                    </ul>
                  </li>
                  <li><a href="#"><i class="fa fa-bar-chart"></i> Report Overview <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url('agents-deposit-summary/'); ?>">Agents Deposit Summary</a></li>
                      <li><a href="<?php echo base_url('agent-deposit-reports/'); ?>">Agents Deposit Reports</a></li>
                      <li><a href="<?php echo base_url('current-deposits-report/'); ?>">Today Deposit Reports</a></li>
                      <li><a href="<?php echo base_url('deposits-statement-report/'); ?>">Deposits Statement Report</a></li>
                      <li><a href="<?php echo base_url('withdrawal-report/'); ?>">Withdrawal Reports</a></li>
                      <li><a href="<?php echo base_url('withdrawal-statement-report/'); ?>">Withdrawals Statement Report</a></li>
                      <li><a href="<?php echo base_url('generate-account-statement/'); ?>">Generate Account Statement</a></li>
                      <li><a href="<?php echo base_url('total-agents/'); ?>">Registered Agents</a></li>
                      <li><a href="<?php echo base_url('commission-summary/'); ?>">Commission Summary</a></li>
                    </ul>
                  </li> 
                  <li><a href="#"><i class="fa fa-cog"></i> Adminstrators <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo base_url('all-users/'); ?>">All Users</a></li>
                      <li><a href="<?php echo base_url('new-user/'); ?>">New User</a></li>
                      <li><a href="<?php echo base_url('app-settings/'); ?>">Settings</a></li>
                    </ul>
                  </li>
                  <li class=""><a href="<?php echo base_url('manual/'); ?>"><i class="fa fa-file"></i> User Manual</a></li>
                </ul>
              </div>
            </div>
            <!-- /sidebar menu -->
            <!-- /menu footer buttons -->
            <div class="sidebar-footer hidden-small">
              <a data-toggle="tooltip" data-placement="top" title="Settings" href="<?php echo base_url('app-settings/'); ?>">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Logout" href="<?php echo base_url('logout') ?>">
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
                <li><div id="google_translate_element"></div></li>
              </ul>
            </nav>
          </div>
        </div>
        <!-- Google Translator API -->
        <!-- <script type="text/javascript">
          function googleTranslateElementInit() {
            new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
          }
        </script> -->

        <!-- <script type="text/javascript" src="<?php //echo base_url('assets/build/js/element.js/')?>?cb=googleTranslateElementInit"></script> -->
        <!-- <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script> -->
