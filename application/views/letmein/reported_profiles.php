<?= showMsg(); ?>
<?= getBredcrum(ADMIN, array('#' => 'Reported Profiles')); ?>
<div class="row margin-bottom-10">
    <div class="col-md-8">
        <h2 class="no-margin"><i class="fa fa-book"></i> <strong>Reported </strong> Profiles</h2>
    </div>
</div>
<table class="table table-bordered datatable" id="table-1">
    <thead>
        <tr>
            <th width="5%" class="text-center">Sr#</th>
            <th width="15%" class="text-center">Reported By</th>
            <th width="15%" class="text-center">Sitter</th>
            <th >Reason</th>
            <th width="90">Date</th>
            <th width="100" class="text-center">&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if (count($rows) > 0): 
                $count = 0; 
                foreach ($rows as $row):
        ?>
                <tr class="odd gradeX">
                    <td class="text-center"><?= ++$count; ?></td>
                    <td class="text-center">
                        <b><a href="<?= site_url('admin/owners/manage/'.$row->mem_id)?>" target="_blank"><?= get_mem_name($row->mem_id); ?></a></b>
                    </td>
                    <td class="text-center">
                        <b><a href="<?= site_url('admin/sitters/manage/'.$row->profile_id)?>" target="_blank"><?= $row->mem_fname.' '.$row->mem_lname; ?></a></b>
                    </td>
                    <td><?= $row->reason?></td>
                    <td><?= format_date($row->date,'M d Y h:i:s A'); ?></td>
                    <td class="text-center">
                        <a href="<?= site_url(ADMIN.'/sitters/delete_report/'.$row->id); ?>" onclick="return confirm('Are you sure to delete this report?');" class="btn btn-primary" >Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>