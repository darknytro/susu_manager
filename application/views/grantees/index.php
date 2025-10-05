
        <!-- /top navigation -->

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="row top_tiles">
              <div class="animated flipInY col-lg-4 col-md-4 col-sm-4 col-xs-6">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count">
                    <span><b></b> </span>
                      <?php
                        $rest = $this->db->get('grantees')->num_rows();
                        echo number_format($rest);
                      ?>
                    </div>
                  <h3>Total No. of Partners</h3>
                  <p>All Partners Count</p>
                </div>
              </div>
              <div class="animated flipInY col-lg-4 col-md-4 col-sm-4 col-xs-6">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count">
                    <span><b></b> </span>
                      <?php
                        $projs = $this->db->get('projects')->num_rows();
                        echo number_format($projs,2);
                      ?>
                    </div>
                  <h3>Total No. Projects</h3>
                  <p>All Projects Count</p>
                </div>
              </div>
              <div class="animated flipInY col-lg-4 col-md-4 col-sm-4 col-xs-6">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count">
                    <span><b></b></span>
                    <?php
                      $amnt = $this->db->select_sum('proj_amnt')->get('projects')->result();
                      echo 'USD '. number_format((float)$amnt[0]->proj_amnt,2);
                    ?>
                    </div>
                  <h3>Total Grants </h3>
                  <p>Total Grants Approved</p>
                </div>
              </div>
            </div> 
          </div>
          <hr>
          <!-- Stats -->
          <div class="row">
              <div class="col-md-12">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>Entries Summary <small>Activity shares</small></h2>
                      <ul class="nav navbar-right panel_toolbox">
                      
                      </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">

                    <div class="row" style="border-bottom: 1px solid #E0E0E0; padding-bottom: 5px; margin-bottom: 5px;">
                      <div class="col-md-7" style="overflow:hidden;">
                        <span class="sparkline_one" style="height: 160px; padding: 10px 25px;">
                          <canvas width="200" height="60" style="display: inline-block; vertical-align: top; width: 94px; height: 30px;"></canvas>
                        </span>
                        <h4 style="margin:18px">Transactional progress</h4>
                      </div>

                      <div class="col-md-5">
                        <div class="row" style="text-align: center;">
                          <div class="col-md-4">
                            <canvas class="canvasDoughnut" height="110" width="110" style="margin: 5px 10px 10px 0"></canvas>
                            <h4 style="margin:0">Business Docs</h4>
                          </div>
                          <div class="col-md-4">
                            <canvas class="canvasDoughnut" height="110" width="110" style="margin: 5px 10px 10px 0"></canvas>
                            <h4 style="margin:0">Finance Docs</h4>
                          </div>
                          <div class="col-md-4">
                            <canvas class="canvasDoughnut" height="110" width="110" style="margin: 5px 10px 10px 0"></canvas>
                            <h4 style="margin:0">Project Amounts</h4>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Stats End -->
        </div>
        <!-- /page content -->

        