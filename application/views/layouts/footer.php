<!-- footer content -->
        <footer>
          <div class="pull-right">
           <?php echo date("Y");?> &copy; All rights reserved | Developed by: <a href="https://www.techimagegh.com" target="_blank"> Tech Image Solutions Limited</a>
          </div>
          <div class="clearfix"></div>
        </footer>
        <!-- /footer content -->
      </div>
    </div>

    <!-- jQuery -->
    <script src="<?php echo base_url('assets') ;?>/vendors/jquery/dist/jquery.min.js"></script>
    <script src="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.js"></script>
    <script src="<?php echo base_url('assets') ;?>/vendors/jquery-ui-1.13.2/jquery-ui.min.js"></script>
    <!-- <script src="<?php //echo base_url('assets') ;?>/vendors/jquery/dist/jquery-3.2.1.js"></script> -->
    <!-- <script src="<?php //echo base_url('assets') ;?>/vendors/jquery/dist/jquery-3.3.1.min.js"></script> -->
    <!-- <script src="<?php //echo base_url('assets') ;?>/vendors/jquery/dist/jquery-3.3.1.slim.min"></script> --><!-- Bootstrap -->
    <script src="<?php echo base_url('assets') ;?>/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- <script src="<?php //echo base_url('assets') ;?>/vendors/bootstrap/dist/js/bootstrap.js"></script> -->
    <!-- Bootstrap Multiselect-->
    <script href="<?php echo base_url('assets') ;?>/vendors/bootstrap-multiselect/dist/css/bootstrap-multiselect.js"></script>
    <!-- FastClick -->
    <script src="<?php echo base_url('assets') ;?>/vendors/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="<?php echo base_url('assets') ;?>/vendors/nprogress/nprogress.js"></script>
    <!-- Chart.js -->
    <script src="<?php echo base_url('assets') ;?>/vendors/Chart.js/dist/Chart.min.js"></script>
    <!-- jQuery Sparklines -->
    <script src="<?php echo base_url('assets') ;?>/vendors/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
    <!-- Flot -->
    <script src="<?php echo base_url('assets') ;?>/vendors/Flot/jquery.flot.js"></script>
    <script src="<?php echo base_url('assets') ;?>/vendors/Flot/jquery.flot.pie.js"></script>
    <script src="<?php echo base_url('assets') ;?>/vendors/Flot/jquery.flot.time.js"></script>
    <script src="<?php echo base_url('assets') ;?>/vendors/Flot/jquery.flot.stack.js"></script>
    <script src="<?php echo base_url('assets') ;?>/vendors/Flot/jquery.flot.resize.js"></script>
    <!-- Flot plugins -->
    <script src="<?php echo base_url('assets') ;?>/vendors/flot.orderbars/js/jquery.flot.orderBars.js"></script>
    <script src="<?php echo base_url('assets') ;?>/vendors/flot-spline/js/jquery.flot.spline.min.js"></script>
    <script src="<?php echo base_url('assets') ;?>/vendors/flot.curvedlines/curvedLines.js"></script>
    <!-- DateJS -->
    <script src="<?php echo base_url('assets') ;?>/vendors/DateJS/build/date.js"></script>
    <!-- bootstrap-daterangepicker -->
    <script src="<?php echo base_url('assets') ;?>/vendors/moment/min/moment.min.js"></script>
    <script src="<?php echo base_url('assets') ;?>/vendors/bootstrap-daterangepicker/daterangepicker.js"></script>
    <!-- Datatables -->
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-buttons/js/buttons.print.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-responsive-bs/js/responsive.bootstrap.js"></script>
    <script src="<?php echo base_url('assets/vendors/data'); ?>tables.net-scroller/js/dataTables.scroller.min.js"></script>
    <script src="<?php echo base_url('assets'); ?>/vendors/jszip/dist/jszip.min.js"></script>
    <script src="<?php echo base_url('assets'); ?>/vendors/pdfmake/build/pdfmake.min.js"></script>
    <script src="<?php echo base_url('assets'); ?>/vendors/pdfmake/build/vfs_fonts.js"></script>
    
    <!-- Custom Theme Scripts -->
    <script src="<?php echo base_url('assets') ;?>/build/js/custom.min.js"></script>
    <script>
        function myPrinter(){
            window.print();
        }
    </script>
  </body>
  <script>

    $('#datetimepicker6').datetimepicker();
    
    $('#datetimepicker7').datetimepicker({
        useCurrent: false
    });
    
    $("#datetimepicker6").on("dp.change", function(e) {
        $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
    });
    
    $("#datetimepicker7").on("dp.change", function(e) {
        $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
    });
  function date_range_setup() {

    var start = moment('<?php echo (isset($from) && !empty($from)) ? $from : date('Y-m').'-01'; ?>');
    var end = moment('<?php echo (isset($to) && !empty($to)) ? $to : date('Y-m-d'); ?>');

    console.log(moment());

    function cbx(start, end) {
        $('#reportranges span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
        $('#mydate').val(start.format('YYYY-MM-DD') + '/' + end.format('YYYY-MM-DD'));
    }

    $('#reportranges').daterangepicker({
        startDate: start,
        endDate: end,
        ranges: {
           'Today': [moment(), moment()],
           'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
           'Last 7 Days': [moment().subtract(6, 'days'), moment()],
           'Last 30 Days': [moment().subtract(29, 'days'), moment()],
           'This Month': [moment().startOf('month'), moment().endOf('month')],
           'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
           'This Year': [moment().startOf('year'), moment().endOf('year')],
           'Last Year': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')]
        }
    }, cbx);

    cbx(start, end);
  }
  window.addEventListener('load', function () {
    date_range_setup();
  });
</script>
</html>