<!-- Our Team Section -->
<section id="team" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center">Our Team</h2>
    
    <div class="row g-4">
      
      <?php if (!empty($team_members_provost)): ?>
        <?php foreach ($team_members_provost as $member): ?>
          <div class="col-md-12">
            <div class="card text-center p-4">
              <?php if (!empty($member->photo)): ?>
                <img src="<?= base_url('uploads/team/' . $member->photo) ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
                <?php else: ?>
                <div class="rounded-circle bg-secondary mx-auto d-flex align-items-center justify-content-center" style="width: 200px; height: 200px;">
                  <img src="<?= base_url('uploads/team/avatar.jpg') ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
                </div>
              <?php endif; ?>
             
              <h5 class="mt-3"><?= htmlspecialchars($member->name, ENT_QUOTES) ?></h5>
              <p class="text-black ">
                <?php
                  echo $member->designation;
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

<!-- Our Team Section House Tutor -->
<section id="team" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center">House Tutors</h2>
    <div class="row g-4">
      
      <?php if (!empty($team_members_House_Tutor)): ?>
        <?php foreach ($team_members_House_Tutor as $member): ?>
          <div class="col-md-3">
            <div class="card text-center p-4">
              <?php if (!empty($member->photo)): ?>
                
                <img src="<?= base_url('uploads/team/' . $member->photo) ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
              
                <?php else: ?>
                <div class="rounded-circle bg-secondary mx-auto d-flex align-items-center justify-content-center" style="width: 200px; height: 200px;">
                  <img src="<?= base_url('uploads/team/avatar.jpg') ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
                </div>
              <?php endif; ?>
             
              <h5 class="mt-3"><?= htmlspecialchars($member->name, ENT_QUOTES) ?></h5>
              <p class="text-black ">
                <?php
                  echo $member->designation;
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

<!-- Our Team Section House Tutor -->
<section id="team" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center">Assistant House Tutors</h2>
    <div class="row g-4">

      <?php if (!empty($team_members_Assistant_House_Tutors)): ?>
        <?php foreach ($team_members_Assistant_House_Tutors as $member): ?>
          <div class="col-md-3">
            <div class="card text-center p-4">
              <?php if (!empty($member->photo)): ?>
                
                <img src="<?= base_url('uploads/team/' . $member->photo) ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
              
                <?php else: ?>
                <div class="rounded-circle bg-secondary mx-auto d-flex align-items-center justify-content-center" style="width: 200px; height: 200px;">
                  <img src="<?= base_url('uploads/team/avatar.jpg') ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
                </div>
              <?php endif; ?>
             
              <h5 class="mt-3"><?= htmlspecialchars($member->name, ENT_QUOTES) ?></h5>
              <p class="text-black ">
                <?php
                  echo $member->designation;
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

<!-- Our Team Section Officers and Staff -->
<section id="team" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center">Officers and Staff</h2>
    <div class="row g-4">

      <?php if (!empty($team_members_officers)): ?>
        <?php foreach ($team_members_officers as $member): ?>
          <div class="col-md-3">
            <div class="card text-center p-4">
              <?php if (!empty($member->photo)): ?>
                
                <img src="<?= base_url('uploads/team/' . $member->photo) ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
              
                <?php else: ?>
                <div class="rounded-circle bg-secondary mx-auto d-flex align-items-center justify-content-center" style="width: 200px; height: 200px;">
                  <img src="<?= base_url('uploads/team/avatar.jpg') ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
                </div>
              <?php endif; ?>
             
              <h5 class="mt-3"><?= htmlspecialchars($member->name, ENT_QUOTES) ?></h5>
              <p class="text-black ">
                <?php
                  echo $member->designation;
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