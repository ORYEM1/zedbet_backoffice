<?php
echo view('page_heading');
?>
<table class="table table-striped table-hover">
    <tr><td>ID</td><td><?php echo $record['id'] ?></td></tr>
    <tr><td>First Name</td><td><?php echo $record['first_name'] ?></td></tr>
    <tr><td>Other Names</td><td><?php echo $record['other_names'] ?></td></tr>
    <tr><td>Gender</td><td><?php echo $record['gender'] ?></td></tr>
    <tr><td>Phone Number</td><td><?php echo $record['phone_number'] ?></td></tr>
    <tr><td>Email</td><td><?php echo $record['email'] ?></td></tr>
    <tr><td>Username</td><td><?php echo $record['username'] ?></td></tr>
    <tr><td>Role</td><td><?php echo $record['role'] ?></td></tr>
    <tr><td>Role Type</td><td><?php echo $record['role_type'] ?></td></tr>
    <tr><td>Status</td><td><?php echo $statuses[$record['status']]??$record['status'] ?></td></tr>
    <tr><td>Date Registered</td><td><?php echo date('D, d M Y H:i:s T',strtotime($record['date_time_created'])) ?></td></tr>
    <tr><td>Created By</td><td><?php echo $record['created_by'] ?></td></tr>
    <tr><td>Theme</td><td><?php echo $record['theme'] ?></td></tr>
    <tr><td>Comment</td><td><?php echo $record['comment'] ?></td></tr>
    <tr><td>IP Whitelisting</td><td><?php echo $statuses[$record['whitelist_ip']]??$record['whitelist_ip'] ?></td></tr>
    <tr>
        <td colspan="2">
            <?php
            $selected_options=(!empty($allowed_ip_pool['pool']))?explode(',',$allowed_ip_pool['pool']):array();
            $list=get_checklist_display(array('selected_options'=>$selected_options,'columns'=>2));
            ?>
            <fieldset>
                <legend>Whitelisted IPs</legend>
                <?php echo $list ?>
            </fieldset>
        </td>
    </tr>

    <tr>
        <td colspan="2">
            <?php
            $selected_options=(isset($allowed_countries))?array_column($allowed_countries,'country'):array();
            $list=get_checklist_display(array('selected_options'=>$selected_options,'columns'=>2));
            ?>
            <fieldset>
                <legend>Allowed Countries</legend>
                <?php echo $list ?>
            </fieldset>
        </td>
    </tr>
</table>



