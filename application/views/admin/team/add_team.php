
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h3 class="mb-0 text-primary">📢 Add Team Member</h3>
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
            <form action="<?= site_url('admin/upload_team_member'); ?>" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label fw-bold">Member Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter member name" required>
                </div>
                 <div class="mb-3">
                    <label class="form-label fw-bold">Select Designation</label>
                    <select name="designation" id="designation" class="form-select" required>
                        <option value="">Select Designation</option>
                        <option value="Provost">Provost</option>
                        <option value="House Tutor">House Tutor</option>
                        <option value="Assistant House Tutor">Assistant House Tutor</option>
                        <option value="Section Officer">Section Officer</option>
                        <option value="Assistant Registrar">Assistant Registrar</option>
                        <option value="Deputy Registrar">Deputy Registrar</option>
                        <option value="Office Secretary Cum Computer Operator">Office Secretary Cum Computer Operator</option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Upload Photo (JPG, PNG, etc.)</label>
                    <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png" >
                </div>

                <button type="submit" class="btn btn-primary px-4">Submit</button>
            </form>
        </div>
    </div>
</div>


