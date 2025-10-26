
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h3 class="mb-0 text-primary">📢 Edit Team Member</h3>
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
            <form action="<?= site_url('admin/update_team/' . $member->id); ?>" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label fw-bold">Member Name</label>
                    <input type="text" name="name" class="form-control" value="<?= $member->name; ?>" required>
                </div>
                 <div class="mb-3">
                    <label class="form-label fw-bold">Member Role</label>
                    <input type="text" name="designation" class="form-control" value="<?= $member->designation; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Upload Image (JPG, PNG, etc.)</label>
                    <input type="file" name="photo" class="form-control" accept=".jpg,.png">
                </div>
                 <div class="mb-3">
                    <label class="form-label fw-bold">Employee Type</label>
                    <select name="employee_type" class="form-select" required>
                        <option value="1" <?= ($member->employee_type == 1) ? 'selected' : ''; ?>>Current</option>
                        <option value="2" <?= ($member->employee_type == 2) ? 'selected' : ''; ?>>Past</option>
                    </select>
                </div>
                <?php if ($member->employee_type == 2): ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Start Date</label>
                        <input type="date" name="start" class="form-control" value="<?= $member->start; ?>" >
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">End Date</label>
                        <input type="date" name="end" class="form-control" value="<?= $member->end; ?>" >
                    </div>
                <?php endif; ?>
                 <div class="mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="1" <?= ($member->status == 1) ? 'selected' : ''; ?>>Show</option>
                        <option value="2" <?= ($member->status == 2) ? 'selected' : ''; ?>>Hide</option>
                    </select>
                    
                </div>

                <button type="submit" class="btn btn-primary px-4">Update Team Member</button>
            </form>
        </div>
    </div>
</div>


