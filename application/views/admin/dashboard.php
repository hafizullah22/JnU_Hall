<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h2 class="text-primary mb-0">Admin Dashboard</h2>
        <span class="text-muted">Welcome, <strong><?= $this->session->userdata('username'); ?></strong></span>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php endif; ?>

    <div class="row g-4 mt-2">
        <div class="col-md-4">
            <a href="<?= site_url('admin/add_notice'); ?>" class="text-decoration-none text-dark">
                <div class="card card-hover shadow-sm text-center border-0">
                    <div class="card-body py-5">
                        <h4 class="text-primary">📢 Add Notice</h4>
                        <p class="text-muted mb-0">Upload a new university notice.</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= site_url('admin/manage_notices'); ?>" class="text-decoration-none text-dark">
                <div class="card card-hover shadow-sm text-center border-0">
                    <div class="card-body py-5">
                        <h4 class="text-success">🗂 Manage Notices</h4>
                        <p class="text-muted mb-0">Edit or delete existing notices.</p>
                    </div>
                </div>
            </a>
        </div>
         <div class="row g-4 mt-2">
            <div class="col-md-4">
            <a href="<?= site_url('admin/add_image'); ?>" class="text-decoration-none text-dark">
                <div class="card card-hover shadow-sm text-center border-0">
                    <div class="card-body py-5">
                        <h4 class="text-primary">📢 Add Image</h4>
                        <p class="text-muted mb-0">Upload a new university image.</p>
                    </div>
                </div>
            </a>
            </div>

            <div class="col-md-4">
            <a href="<?= site_url('admin/manage_gallery'); ?>" class="text-decoration-none text-dark">
                <div class="card card-hover shadow-sm text-center border-0">
                    <div class="card-body py-5">
                        <h4 class="text-success">🗂 Manage Gallery</h4>
                        <p class="text-muted mb-0">Edit or delete existing gallery images.</p>
                    </div>
                </div>
            </a>
        </div>

   
    </div>
</div>