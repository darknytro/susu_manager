<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>Ref</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($deposits as $dep): ?>
        <tr>
            <td><?= $dep->account_no ?></td>
            <td><?= number_format($dep->dep_amnt, 2) ?></td>
            <td><?= date("d M, Y H:i:s", strtotime($dep->created_at)) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
