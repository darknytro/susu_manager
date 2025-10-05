<h4>Commission Breakdown</h4>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Cycle</th>
            <th>Base Deposit</th>
            <th>Commission</th>
            <th>Start Date</th>
            <th>End Date</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach($details as $row): ?>
        <tr>
            <td><?= $row->cycle_no; ?></td>
            <td><?= number_format($row->base_deposit, 2); ?></td>
            <td><?= number_format($row->commission_amount, 2); ?></td>
            <td><?= $row->start_date; ?></td>
            <td><?= $row->end_date; ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
