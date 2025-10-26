
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <h3 class="mb-0 text-primary">📢 Add Image in Gallery</h3>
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
            <form action="<?= site_url('admin/upload_image'); ?>" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label fw-bold">Image Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter image title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Upload File (JPG, PNG, etc.)</label>
                    <input type="file" name="image_url" class="form-control" accept=".jpg,.jpeg,.png" required>
                </div>

                <button type="submit" class="btn btn-primary px-4">Upload Image</button>
            </form>
        </div>
    </div>
</div>


