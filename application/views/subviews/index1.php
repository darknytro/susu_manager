
        <!-- /top navigation -->
        <!-- New Content -->
        <div class="right_col" role="main">
          <div class="row">
            <div class="tile_count">
              <div class="col-md-3 col-sm-5  tile_stats_count">
                <span class="count_top"><i class="fa fa-users"></i> Total Clients</span>
                <div class="count">
                  <?php
                    $rest = $this->db->get('clientele')->num_rows();
                    echo number_format($rest);
                  ?>
                </div>
                <span class="count_bottom"><i class="green">Clients Registered</i></span>
              </div>
              <div class="col-md-3 col-sm-5  tile_stats_count">
                <span class="count_top"><i class="fa fa-user"></i> Total Agents</span>
                <div class="count">
                  <?php
                    $ags = $this->db->get('agents')->num_rows();
                    echo number_format($ags);
                  ?>
                </div>
                <span class="count_bottom"><i class="green">Registered Agents</i></span>
              </div>
              <!-- <div class="col-md-2 col-sm-4  tile_stats_count">
                <span class="count_top"><i class="fa fa-bars"></i> Deposit Counts</span>
                <div class="count green">
                  <?php
                    // $projs = $this->db->where('trans_status','complete')->get('transactions')->num_rows();
                    // echo number_format($projs);
                  ?>
                </div>
                <span class="count_bottom"><i class="green">All Deposits Count</i></span>
              </div> -->
              <div class="col-md-3 col-sm-5  tile_stats_count">
                <span class="count_top"><i class="fa fa-fax"></i> <?php echo date('F')?> Deposits</span>
                <div class="count">
                  <?php
                    $projs = $this->db->where("created_at >= '$from' AND created_at <= '$to 23:59:59'")->where('trans_status','complete')->get('transactions')->num_rows();
                    echo number_format($projs);
                  ?>
                </div>
                <span class="count_bottom"><i class="red"><?php echo date('F')?> Deposits</i> </span>
              </div>
              <div class="col-md-3 col-sm-5  tile_stats_count">
                <span class="count_top"><i class="fa fa-file"></i> Deposits Today</span>
                <div class="count">
                  <?php
                    $projs = $this->db->where("created_at >= CURDATE()")->where('trans_status','complete')->get('transactions')->num_rows();
                    echo number_format($projs);
                  ?>
                </div>
                <span class="count_bottom"><i class="green">Today Deposits</i></span>
              </div>
              <div class="col-md-3 col-sm-5  tile_stats_count">
                <span class="count_top"><i class="fa fa-signal"></i> <?php echo date('F')?> Deposits</span>
                <div class="count">
                  <?php
                    $proj = $this->db->select_sum('dep_amnt')->where("created_at >= '$from' AND created_at <= '$to 23:59:59'")->where('trans_status','complete')->get('transactions')->result();
                    echo number_format($proj[0]->dep_amnt,2);
                  ?>
                </div>
                <span class="count_bottom"><i class="green"><?php echo date('F')?> Totals</i></span>
              </div>
            </div>
          </div>
        </div>
        <!-- End New Content -->
        <!-- New Content -->
        <div class="right_col" role="main">
          <div class="row" style="display: inline-block;" >
            <div class="tile_count">
              <?php
                  $this->db->select('transactions.id,transactions.agent_ref,SUM(transactions.dep_amnt) as totals,agents.id as aid,agents.agent_id,agents.fname,agents.lname');
                  $this->db->join('agents','agents.agent_id = transactions.agent_ref','left');
                  $this->db->where("transactions.created_at >= CURDATE()");
                  $this->db->where('transactions.trans_status','complete');
                  $this->db->group_by('aid','ASC');
                  $agents = $this->db->get('transactions')->result();
              ?>
              <?php foreach($agents as $ag):?>
              <div class="col-md-2 col-sm-4  tile_stats_count">
                <span class="count_top"><i class="fa fa-fax"></i><?php echo $ag->fname.' '.$ag->lname?> Deposits</span>
                <div class="count">
                  <?php
                    echo number_format($ag->totals,2);
                  ?>
                </div>
                <span class="count_bottom"><i class="red"><?php echo $ag->fname?> Collections</i> </span>
              </div>
              <?php endforeach;?>
            </div>
          </div>
        </div>
        <!-- End New Content -->
        <!-- page content -->

        <!-- /page content -->
        

        