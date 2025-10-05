
        <!-- /top navigation -->
        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="row top_tiles" style="display: inline-block;">
              <div class="animated flipInY col-lg-2 col-md-2 col-sm-2 col-xs-3">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        $rest = $this->db->where("created_at >= CURDATE()")->get('trans_count')->num_rows();
                        $cal = $rest * 0.02;
                        echo number_format((float)$rest,2);
                      ?>
                    </div>
                  <p>Hits Balance</p>
                  <!-- <p>All Clients Count</p> -->
                </div>
              </div>
              <div class="animated flipInY col-lg-2 col-md-2 col-sm-2 col-xs-3">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        $rest = $this->db->where("created_at >= CURDATE()")->get('trans_count')->num_rows();
                        echo number_format((float)$rest,2);
                      ?>
                    </div>
                  <p>Today Hits Count</p>
                  <!-- <p>All Clients Count</p> -->
                </div>
              </div>
              <div class="animated flipInY col-lg-2 col-md-2 col-sm-2 col-xs-3">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        $rest = $this->db->get('clientele')->num_rows();
                        echo number_format($rest);
                      ?>
                    </div>
                  <p>Total Clients</p>
                  <!-- <p>All Clients Count</p> -->
                </div>
              </div>
              <div class="animated flipInY col-lg-2 col-md-2 col-sm-2 col-xs-3">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        $ags = $this->db->get('agents')->num_rows();
                        echo number_format($ags);
                      ?>
                    </div>
                  <p>Total Agents</p>
                  <!-- <p>All Agents Count</p> -->
                </div>
              </div>
              <div class="animated flipInY col-lg-2 col-md-2 col-sm-2 col-xs-3">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        $projs = $this->db->where('trans_status','complete')->get('transactions')->num_rows();
                        echo number_format($projs);
                      ?>
                    </div>
                  <p>Total No. Deposits</p>
                  <!-- <p>All Deposits Count</p> -->
                </div>
              </div>
              <div class="animated flipInY col-lg-2 col-md-2 col-sm-2 col-xs-3">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        $projs = $this->db->where("created_at >= '$from' AND created_at <= '$to 23:59:59'")->where('trans_status','complete')->get('transactions')->num_rows();
                        echo number_format($projs,2);
                      ?>
                    </div>
                  <p><?php echo date('F')?> Deposits</p>
                  <!-- <p><?php //echo date('F')?> Deposits Count</p> -->
                </div>
              </div>
              <div class="animated flipInY col-lg-2 col-md-2 col-sm-2 col-xs-3" style="color:blue">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        $projs = $this->db->where("created_at >= CURDATE()")->where('trans_status','complete')->get('transactions')->num_rows();
                        echo number_format($projs);
                      ?>
                    </div>
                  <p>Deposits Today</p>
                  <!-- <p>Today Deposits Count</p> -->
                </div>
              </div>
              <div class="animated flipInY col-lg-3 col-md-3 col-sm-3 col-xs-6" style="color:purple;font-size:9px">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        $proj = $this->db->select_sum('dep_amnt')->where("created_at >= '$from' AND created_at <= '$to 23:59:59'")->where('trans_status','complete')->get('transactions')->result();
                        echo number_format((float)$proj[0]->dep_amnt,2);
                      ?>
                  </div>
                  <p><?php echo date('F')?> Total Deposits</p>
                  <!-- <p><?php //echo date('F')?> Deposits Count</p> -->
                </div>
              </div>
              <div class="animated flipInY col-lg-3 col-md-3 col-sm-3 col-xs-6" style="color:green">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px" >
                    <span><b></b></span>
                    <?php
                      $amnt = $this->db->select_sum('dep_amnt')->where('created_at >= CURDATE()')->get('transactions')->result();
                      echo number_format((float)$amnt[0]->dep_amnt,2);
                    ?>
                    </div>
                  <p>Deposits Value Today </p>
                  <!-- <p>Today's Total Deposits</p> -->
                </div>
              </div>
              <div class="animated flipInY col-lg-2 col-md-2 col-sm-2 col-xs-3" style="color:red">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        $projs = $this->db->select_sum('w_amnt')->get('withdrawals')->result();
                        echo number_format($projs[0]->w_amnt,2);
                      ?>
                    </div>
                  <p><?php echo date('F')?> Withdrawals Value </p>
                  <p>Total <?php echo date('F')?> Withdrawals</p>
                </div>
              </div>
              <?php
                  $this->db->where("transactions.created_at >= CURDATE()");
                  $this->db->where('transactions.trans_status','complete');
                  $this->db->select('transactions.id,transactions.agent_ref,SUM(transactions.dep_amnt) as totals,agents.id as aid,agents.agent_id,agents.fname,agents.lname');
                  $this->db->join('agents','agents.agent_id = transactions.agent_ref','left');
                  $this->db->group_by('aid','ASC');
                  $agents = $this->db->get('transactions')->result();
              ?>
              <?php foreach($agents as $ag):?>
              <div class="animated flipInY col-lg-3 col-md-3 col-sm-3 col-xs-6" style="font-weight:bolder;color:black">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="font-size:25px">
                    <span><b></b> </span>
                      <?php
                        echo number_format($ag->totals,2);
                      ?>
                    </div>
                  <p><?php echo $ag->fname.' '.$ag->lname?> Deposits</p>
                  <!-- <p>Today's Total Deposits</p> -->
                </div>
              </div>
              <?php endforeach;?>
            </div> 
          </div>
          <hr>
        </div>
        <!-- /page content -->
        

        