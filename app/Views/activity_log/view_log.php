<?php
echo view('page_heading');
?>
    <table class="table table-striped">
        <tr><td>ID</td><td><?php echo $record['id'] ?></td></tr>
        <tr><td>Date Time</td><td><?php echo date('D, d M Y H:i:s T',strtotime($record['date_time'])) ?></td></tr>
        <tr><td>IP Address</td><td><?php echo $record['ip_address'] ?></td></tr>
        <tr><td>User</td><td><?php echo $record['first_name'].' '.$record['other_names'] ?></td></tr>
        <tr><td>Activity</td><td><?php echo $record['activity'] ?></td></tr>
        <tr><td>Comment</td><td><?php echo $record['comment'] ?></td></tr>
    </table>
