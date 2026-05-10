<?= showMsg(); ?>
<?= getBredcrum(ADMIN, array('#' => 'Cancelled Booking Management')); ?>
<div class="row margin-bottom-10">
    <div class="col-md-12">
        <h2 class="no-margin"><i class="entypo-list"></i> Manage <?php if ($this->uri->segment(4) > 0): ?><strong>" <?= ucwords($member_row->mem_fname.' '.$member_row->mem_lname); ?> "</strong> <?php endif; ?>Cancelled Bookings</h2>
    </div>
</div>
<table class="table table-bordered datatable" id="table-1">
    <thead>
        <tr>
            <th width="5%" class="text-center">Booking No</th>
            <th>Owner</th>
            <th>Sitter</th>
            <th class="sortBy" data-order="desc">Date</th>
            <th>Owner Amount</th>
            <th>Status</th>
            <th>Cancelled</th>
            <th>&nbsp;</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($rows) > 0): $count = 0; ?>
            <?php foreach ($rows as $row): ?>
                <tr class="odd gradeX">
                    <!-- <td class="text-center"><?= ++$count; ?></td> -->
                    <td class="text-center"><?= num_size($row->id); ?></td>
                    <td><b><a href="<?= site_url(ADMIN.'/owners/manage/'.$row->owner_id); ?>" target="_blank"><?= get_mem_name($row->owner_id); ?></a></b></td>
                    <td><b><a href="<?= site_url(ADMIN.'/sitters/manage/'.$row->sitter_id); ?>" target="_blank"><?= get_mem_name($row->sitter_id); ?></a></b></td>
                    <td><?= format_date($row->date, 'm/d/Y h:i:m a'); ?></td>
                    <td><?= format_amount(calc_booking_total($row, 'owner', true)); ?></td>
                    <td><?= get_booking_status($row->status); ?></td>
                    <td><span class="miniLbl <?= empty($row->canceled) ? 'green' : 'red';?>"><?= get_yes_no($row->canceled)?></span></td>
                    <td class="text-center">
                        <a href="<?= site_url(ADMIN.'/bookings/detail/'.$row->id); ?>" class="btn btn-primary btn-sm">Detail</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
