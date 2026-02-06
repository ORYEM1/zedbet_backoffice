<?php
echo view('page_heading');
?>
<table class="table table-striped table-hover">
    <tr><td>ID</td><td><?php echo $record['id'] ?></td></tr>
    <tr><td>Date & Time Created</td><td><?php echo date('D, d M Y H:i:s T',strtotime($record['date_time_created'])) ?></td></tr>
    <tr><td>Number</td><td><?php echo $record['number'] ?></td></tr>
    <tr><td>Wallet Name</td><td><?php echo $record['wallet_name'] ?></td></tr>
    <tr><td>Created By</td><td><?php echo $record['created_by'] ?></td></tr>
</table>