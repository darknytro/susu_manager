
        <!-- /top navigation -->

        <!-- page content -->
        <div class="right_col" role="main">
          <div class="">
            <div class="row top_tiles">
              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count">
                    <span><b></b> </span>
                    <?php 
                        $q = $this->db->get('orders')->num_rows();
                        echo $q;
                      ?>
                    </div>
                  <h3>Total No. of Sales</h3>
                  <p>All Sales Count</p>
                </div>
              </div>
              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count">
                    <span><b>GHS</b> </span>
                      <?php 
                        $this->db->select_sum('order_amnt');
                        $q = $this->db->get('orders')->result();
                        echo number_format($q[0]->order_amnt);
                      ?>
                  </div>
                  <h3><a href="<?php echo base_url('pos-sales')?>">Total Orders Amount</a></h3>
                  <p>Sum of all orders</p>
                </div>
              </div>
              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="color:red;font-weight:bolder;">
                    <span><b>GHS</b></span>
                      <?php 
                        $this->db->select_sum('exp_amnt'); 
                        $t = $this->db->get('expense')->result();
                        echo number_format($t[0]->exp_amnt);
                      ?>
                  </div>
                  <h3><a href="<?php echo base_url('expenses')?>">Total Expenditures</a></h3>
                  <p>Expenses this month</p>
                </div>
              </div>
              <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="tile-stats">
                  <div class="icon"></div>
                  <div class="count" style="color:green;font-weight:bolder;">
                    <span><b></b></span>
                    <?php 
                        $q = $this->db->get('customers')->num_rows();
                        echo $q;
                      ?>
                  </div>
                  <h3>Registered Clients</h3>
                  <p>Number of registered clients</p>
                </div>
              </div>
            </div>
            <div class="row"></div>
          </div>
        </div>
        <!-- /page content -->

        