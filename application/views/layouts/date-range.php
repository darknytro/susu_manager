<div class="title_right">
    <div class="form-group pull-right top_search">
      <div class="input-group">
        <div class="input-group">
          <input type="hidden" class="form-control" id="mydate" placeholder="Pick date" value=""> 
          <div id="reportranges" class="pull-right" style="margin-top: 10px; background: #fff; cursor: pointer; padding: 6px 10px; border: 1px solid #E6E9ED">
                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                <span><?php echo @$from.' - '.@$to; ?></span> <b class="caret"></b>
              </div>
          <span class="input-group-btn" style="padding-top:9px">
            <button class="btn btn-default" id="filter-go" type="submit">Go!</button>
          </span>
      </div>
    </div>
  </div>
</div>
<script>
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
           'Current': [moment().startOf('month'), moment()],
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