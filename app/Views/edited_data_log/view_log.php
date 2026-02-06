<?php
echo view('page_heading');
?>
    <table class="table table-striped">
        <tr><td>ID</td><td><?php echo $record['id'] ?></td></tr>
        <tr><td>Date Time</td><td><?php echo date('D, d M Y H:i:s T',strtotime($record['date_time'])) ?></td></tr>
        <tr><td>IP Address</td><td><?php echo $record['ip_address'] ?></td></tr>
        <tr><td>Table</td><td><?php echo $record['table'] ?></td></tr>
        <tr><td>Record ID</td><td><?php echo $record['record_id'] ?></td></tr>
        <tr><td>User</td><td><?php echo $record['first_name'].' '.$record['other_names'] ?></td></tr>
    </table class="record_display">
    <table style="width: 100%">
        <?php
        $audit_data=json_decode($record['update'],true);
        foreach ($audit_data as $key=>$audit)
        {
            if(is_array($audit['old_value']))
                $audit['old_value']=implode(',',$audit['old_value']);
            if(is_array($audit['new_value']))
                $audit['new_value']=implode(',',$audit['new_value']);
            echo '<tr style="background-color: #ddd !important;"><td colspan="3" style="padding-left: 5px;">'.$key.'</td></tr>';
            echo "<tr><td style='width: 49%; text-align: right'><code class='edited_data'>".$audit['old_value']."</code></td><td style='width: 30px; vertical-align: middle; text-align: center'>=></td><td><code class='edited_data'>
".$audit['new_value']. "</code></td></tr>";
        }
        ?>
    </table>
