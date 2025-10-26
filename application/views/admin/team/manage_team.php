<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h3 class="mb-0 text-success">🗂 Manage Gallery</h3>
        <a href="<?= site_url('admin/add_notice'); ?>" class="btn btn-primary btn-sm">+ Add New Notice</a>
    </div>

    <!-- Flash messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php elseif ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <!-- Notices Table -->
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th>Name</th>
                        <th>Designation</th>
                        <th width="10%">Image</th>
                        <th width="10%">Edit</th>
                        <th width="10%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($team_members)): $i = 1; ?>
                        <?php foreach ($team_members as $member): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $member->name; ?></td>
                                <td><?= $member->designation; ?></td>
                                <td>
                                    <img src="<?= base_url('/uploads/team/' . $member->photo); ?>" alt="<?=  $member->name; ?>" class="img-fluid" style="max-width: 80px; max-height: 80px;">
                                </td>
                                <td><a href="<?= site_url('admin/edit_team/'.$member->id); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a></td>
                                
                                <td class="text-center">
                                    <a href="<?= site_url('admin/delete_team/'.$member->id); ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to delete this team member?');">
                                        🗑 Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No notices found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

