<div class="title_right">
    <div class="form-group pull-right top_search">
        <div class="input-group">
            <input type="hidden" class="form-control" id="myyear" placeholder="Pick year" value=""> 
            <div id="yearpicker" class="pull-right" 
                 style="margin-top: 10px; background: #fff; cursor: pointer; padding: 6px 10px; border: 1px solid #E6E9ED">
                <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                <span><?php echo @$from.' - '.@$to; ?></span> <b class="caret"></b>
            </div>
            <span class="input-group-btn" style="padding-top:9px">
                <button class="btn btn-default" id="filter-go" type="submit">Go!</button>
            </span>
        </div>
    </div>
</div>

<!-- daterangepicker + dependencies -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment/min/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.js"></script>

<style>
/* Hide day calendar grid */
.daterangepicker .calendar-table {
    display: none !important;
}
/* Keep only the dropdowns */
.daterangepicker .drp-calendar {
    max-width: 150px;
}
</style>

<script>
function year_picker_setup() {
    var start = moment('<?php echo (isset($from) && !empty($from)) ? $from : date('Y'); ?>', 'YYYY');
    var end = moment('<?php echo (isset($to) && !empty($to)) ? $to : date('Y'); ?>', 'YYYY');

    function cbx(start, end) {
        $('#yearpicker span').html(start.format('YYYY')) + ' - ' + end.format('MMMM D, YYYY');
        $('#myyear').val(start.format('YYYY'))  + '/' + end.format('YYYY-MM-DD');
    }

    $('#yearpicker').daterangepicker({
        singleDatePicker: true,
        showDropdowns: true,
        autoApply: true,
        startDate: start,
        minYear: 2000,  // earliest selectable year
        maxYear: parseInt(moment().format('YYYY')), // latest = current year
        locale: {
            format: "YYYY"
        }
    }, cbx);

    cbx(start,end);
}

 window.addEventListener('load', function () {
    year_picker_setup();
});
</script>
