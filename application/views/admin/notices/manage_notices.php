<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h3 class="mb-0 text-success">🗂 Manage Notices</h3>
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
                        <th>Title</th>
                        <th width="10%">File</th>
                        <th width="10%">Edit</th>
                        <th width="10%" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($notices)): $i = 1; ?>
                        <?php foreach ($notices as $notice): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $notice->title; ?></td>
                                <td>
                                    <a href="<?= base_url('/uploads/notices/' . $notice->file); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                     View 
                                    </a>
                                </td>
                                <td><a href="<?= site_url('admin/edit_notice/'.$notice->notice_id); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a></td>
                                
                                <td class="text-center">
                                    <a href="<?= site_url('admin/delete_notice/'.$notice->notice_id); ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to delete this notice?');">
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

