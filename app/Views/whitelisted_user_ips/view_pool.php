<?php
echo view('page_heading');
?>
<table class="table table-striped table-hover">
    <tr><td>ID</td><td><?php echo $record['id'] ?></td></tr>
    <tr><td>Pool Name</td><td><?php echo $record['name'] ?></td></tr>
    <tr><td>Date & Time Created</td><td><?php echo date('D, d M Y H:i:s T',strtotime($record['date_time_created'])) ?></td></tr>
    <tr><td>Created By</td><td><?php echo $record['created_by']?></td></tr>
    <tr>
        <td colspan="2">
            <?php
            $selected_options=(!empty($record['pool']))?explode(',',$record['pool']):array();
            $list=get_checklist_display(array('selected_options'=>$selected_options,'columns'=>2));
            ?>
            <fieldset>
                <legend>Whitelisted IPs</legend>
                <?php echo $list ?>
            </fieldset>
        </td>
    </tr>
</table>