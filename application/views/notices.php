<!-- Notices Section -->
<section id="notices" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold section-title"> All Notices of JnU Hall</h2>
    </div>

    <div class="notice-board mt-4">
      <ul class="list-group">
        <?php if(!empty($notices)): ?>
          <?php foreach($notices as $notice): ?>
            <li class="list-group-item d-flex align-items-center justify-content-between py-3 shadow-sm mb-2 rounded">
              
              <!-- Left: Date -->
              <div class="notice-date" style="width: 200px;">
                <?= date('M d, Y', strtotime($notice->date)) ?>
              </div>

              <!-- Middle: Notice Title -->
              <div class="notice-title flex-grow-1 px-3">
                <strong><?= $notice->title ?></strong>
              </div>

              <!-- Right: View Button -->
              <div class="notice-view">
                <a href="<?= base_url('/uploads/notices/' . $notice->file); ?>" target="_blank" class="btn btn-sm btn-primary" style="background:#6d1142;border:none;">
                View
                </a>
              </div>

            </li>
          <?php endforeach; ?>
        <?php else: ?>
          <li class="list-group-item text-center text-muted">No notices available.</li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</section>


<!-- Optional CSS for styling -->
<style>
  #notices .list-group-item {
    transition: transform .2s, box-shadow .2s;
    cursor: pointer;
  }

  #notices .list-group-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  }

  .notice-date {
    margin-left: 20px;
    font-weight: bold;
    color: #6d1142; 
  }

  .notice-title {
    font-size: 1rem;
  }

  .notice-view .btn {
    min-width: 70px;
    margin-right: 20px;
    font-weight: bold;
  }

  @media (max-width: 576px) {
    .list-group-item {
      flex-direction: column;
      align-items: flex-start;
    }
    .notice-date {
      margin-bottom: 5px;
    }
    .notice-view {
      margin-top: 5px;
    }
  }
</style>