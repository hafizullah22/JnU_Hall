<!-- Our Team Section -->
<section id="team" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center">Our Provosts</h2>
    
    <div class="row g-4">

      <?php if (!empty($provosts_list)): ?>
        <?php foreach ($provosts_list as $member): ?>
          <div class="col-md-4">
            <div class="card text-center p-4">
              <img src="<?= base_url('uploads/team/' . $member->photo) ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
              <h5 class="mt-3"><?= htmlspecialchars($member->name, ENT_QUOTES) ?></h5>
              <p class="text-black ">
                <?php
                  echo $member->designation;
                ?>
              </p>
              <p class="text-black ">
                <?php
                 echo "From : " . $member->start . " To : " . $member->end;
                ?>
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted">No team members available.</p>    
      <?php endif; ?>
    </div>
  </div>

  
</section>