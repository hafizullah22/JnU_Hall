
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h3 class="mb-0 text-primary">📢 Edit Notices</h3>
        <a href="<?= site_url('admin/dashboard'); ?>" class="btn btn-secondary btn-sm">← Back</a>
    </div>

    <!-- Flash messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php elseif ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <!-- Notice upload form -->
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="<?= site_url('admin/update_notice/' . $notice->notice_id); ?>" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label fw-bold">Notice Title</label>
                    <input type="text" name="title" class="form-control" value="<?= $notice->title; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Upload File (PDF, DOCX, etc.)</label>
                    <input type="file" name="notice_file" class="form-control" accept=".pdf,.doc,.docx" value="<?= $notice->file; ?>">
                </div>

                <button type="submit" class="btn btn-primary px-4">Update Notice</button>
            </form>
        </div>
    </div>
</div>


