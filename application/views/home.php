
<!-- Hero Section Slider -->
<section id="hero" class="mt-5">
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
      
      <div class="carousel-item active">
        <img src="<?= base_url('assets/images/image_01.jpg') ?>" class="d-block w-100" alt="University Building">
        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
          <h1>জগন্নাথ বিশ্ববিদ্যালয় ছাত্রী হল</h1>
          
        </div>
      </div>

      <div class="carousel-item">
        <img src="<?= base_url('assets/images/image_2.jpg') ?>" class="d-block w-100" alt="Female students">
        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
          <h1>আমাদের হলের সুবিধা</h1>
          <p>আধুনিক সুবিধা এবং নিরাপদ পরিবেশ</p>
          <a href="#facilities" class="btn btn-light">বিস্তারিত দেখুন</a>
        </div>
      </div>

      <div class="carousel-item">
        <img src="<?= base_url('assets/images/C3.jpg') ?>" class="d-block w-100" alt="Library">
        <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-3">
          <h1>শিক্ষা ও গবেষণার জন্য সেরা</h1>
          <p>শান্ত অধ্যয়ন কক্ষ এবং আধুনিক গ্রন্থাগার</p>
          <a href="#about" class="btn btn-light">আরও জানুন</a>
        </div>
      </div>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>

    <!-- Indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
  </div>
</section>

<!-- About Section -->
<section id="about" class="py-5">
  <div class="container text-center">
    <h2 class="section-title">About Us Nawab Faizunnesa Choudhurani Hall</h2>
    <p class="text-black">Nawab Faizunnesa Choudhurani Hall is the only female residential hall of Jagannath University, Dhaka. It was originally named Bangamata Sheikh Fazilatunnesa Mujib Hall, but following student demands and syndicate approval, the university officially renamed it on 24 June 2025 to honor Nawab Begum Faizunnesa Choudhurani (1834–1903), the first woman in South Asia to receive the title “Nawab.” Faizunnesa was a pioneering educationist, philanthropist, and social reformer who established schools, colleges, and hospitals for women in Bengal during the 19th century. Renaming the hall after her reflects recognition of her lifelong dedication to women’s education and empowerment, aligning with the hall’s role as a residential space for female students at Jagannath University.</p>
  </div>
  <div class="text-center">
    <a href="<?= site_url('JnUHall/about'); ?>" class="btn btn-primary" style="background:#6d1142;border:none;">Read More</a>
  </div>
</section>

<!-- Message from Provost -->
<section id="provost" class="bg-light py-5">
  <div class="container">
    <h2 class="section-title text-center ">Message from the Provost</h2> 
    <div class="row align-items-center mt-4">
          <div class="col-md-4 text-center">
            <img src="<?= base_url('assets/images/provost.jpg') ?>" class="rounded-circle shadow" alt="Provost" width="200" height="200">
            <h5 class="mt-3">Professor Dr. Anjue Mane Ara</h5>
            <p class="text-black">Provost</p>
          </div>
          <div class="col-md-8">
            <p class="text-black text-justify">
              Welcome to Nawab Faizunnesa Choudhurani Hall, Jagannath University. We take pride in offering a secure, comfortable, and supportive residential environment for our female students. This hall is more than just a place to stay—it is a vibrant community where students can pursue their academic goals, develop leadership qualities, and build lifelong values. We are committed to ensuring the highest standards of safety, well-being, and discipline, so that every resident can focus wholeheartedly on learning and personal growth.

Inspired by the legacy of Nawab Faizunnesa Choudhurani, a pioneer of women’s education and empowerment in Bengal, our mission is to carry forward her vision by creating opportunities for our students to flourish both academically and socially. Through a blend of academic support, extracurricular activities, and a nurturing atmosphere, we encourage our students to cultivate confidence, responsibility, and resilience.

We warmly welcome all residents and assure them of our continuous efforts to make this hall a true home away from home, where every student can prepare for a brighter, successful future.
            </p>
          </div>
    </div>
  </div>
</section>

<!-- Notices Section -->
<section id="notices" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold section-title">Notices</h2>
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


<!-- Our Team Section -->
<section id="team" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center">Our Team</h2>
    
    <div class="row g-4">
      
      <?php if (!empty($team_members)): ?>
        <?php foreach ($team_members as $member): ?>
          <div class="col-md-4">
            <div class="card text-center p-4">
              <img src="<?= base_url('uploads/team/' . $member->photo) ?>" class="rounded-circle mx-auto shadow" alt="<?= htmlspecialchars($member->name, ENT_QUOTES) ?>" width="200" height="200">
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

  <div class="text-center mt-4">
    <a href="<?= site_url('JnUHall/administration'); ?>" class="btn btn-primary" style="background:#6d1142;border:none;">View All Team Members</a> 
  </div>
</section>

<!-- Facilities Section -->
<section id="facilities" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center">Our Facilities</h2>
    <div class="row g-4 mt-4">
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <img src="<?= base_url('assets/images/security.png') ?>" class="mx-auto" alt="Security">
          <h5 class="mt-3">24/7 Security</h5>
          <p class="text-muted">Ensuring safety with round-the-clock security and CCTV monitoring.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <img src="<?= base_url('assets/images/dining.png') ?>" class="mx-auto" alt="Dining">
          <h5 class="mt-3">Dining Services</h5>
          <p class="text-muted">Nutritious meals served daily in a clean and hygienic dining hall.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4 text-center">
          <img src="<?= base_url('assets/images/library.png') ?>" class="mx-auto" alt="Library">
          <h5 class="mt-3">Study Spaces</h5>
          <p class="text-muted">Quiet study rooms and access to university resources.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Gallery Section -->
<section id="gallery" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold section-title mb-1">Photo Gallery</h2>
    </div>

    <div class="row g-3">
      <?php if (!empty($gallery)): ?>
        <?php foreach ($gallery as $image): ?>
          <div class="col-6 col-sm-4 col-md-3">
            <div class="gallery-item position-relative rounded overflow-hidden shadow-sm">
              <button
                type="button"
                class="border-0 p-0 bg-transparent w-100 h-100 gallery-btn"
                data-image="<?= base_url('uploads/gallery/' . $image->image_url) ?>"
                data-title="<?= htmlspecialchars($image->title, ENT_QUOTES) ?>"
              >
                <img
                  src="<?= base_url('uploads/gallery/' . $image->image_url) ?>"
                  alt="<?= htmlspecialchars($image->title, ENT_QUOTES) ?>"
                  class="img-fluid gallery-thumb w-100 d-block"
                >
                <div class="overlay d-flex align-items-end">
                  <div class="overlay-text w-100 px-2 py-2">
                    <?= htmlspecialchars($image->title, ENT_QUOTES) ?>
                  </div>
                </div>
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center text-muted">No images available.</p>
      <?php endif; ?>
    </div>
  </div>

  <!-- Image Modal -->
  <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-transparent border-0 text-center">
        <div class="position-relative d-inline-block" id="modalWrapper">
          <!-- Bordered image -->
          <img id="modalImage" src="" alt="" 
               class="img-fluid rounded-3 border border-3 border-white shadow-lg" 
               style="max-height:80vh; object-fit:contain;">
          
          <!-- Close button outside border -->
          <button type="button" 
                  id="closeButton"
                  class="btn-close btn-close-white position-absolute" 
                  style="background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 8px;"
                  data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div id="modalTitle" class="text-white mt-3 fs-6"></div>
      </div>
    </div>
  </div>
</section>

<!-- Styles -->
<style>
  .gallery-item { cursor: pointer; border-radius: .5rem; transition: transform .3s ease; }
  .gallery-thumb { height: 200px; object-fit: cover; border-radius: .5rem; transition: transform .3s ease; }
  .gallery-item:hover .gallery-thumb { transform: scale(1.05); }

  .overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0) 55%, rgba(0,0,0,0.5) 100%);
    opacity: 0; transition: opacity .3s ease;
  }
  .gallery-item:hover .overlay { opacity: 1; }
  .overlay-text { color: #fff; font-weight: 600; text-shadow: 0 1px 3px rgba(0,0,0,0.7); }

  .modal-backdrop.show { opacity: 0.9 !important; }

  #closeButton {
    top: 10px;
    right: -30px; /* increase negative value to move farther left */
  }


  @media (max-width: 576px) {
    .gallery-thumb { height: 140px; }
    #closeButton { right: -40px; } /* smaller offset on mobile */
  }
</style>

<!-- Script -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    const closeBtn = document.getElementById('closeButton');
    const bsModal = new bootstrap.Modal(modalEl);

    document.querySelectorAll('.gallery-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const src = this.getAttribute('data-image');
        const title = this.getAttribute('data-title');
        modalImage.src = src;
        modalImage.alt = title;
        modalTitle.textContent = title;

        // Adjust close button offset depending on image width
        modalImage.onload = function () {
          const wrapper = document.getElementById('modalWrapper');
          const imageWidth = modalImage.clientWidth;
          const viewportWidth = window.innerWidth;
          const extraSpace = (viewportWidth - imageWidth) / 2;
          
          // Keep button outside the border comfortably
          const offset = Math.max(extraSpace / 2, 60);
          closeBtn.style.right = `-${offset}px`;
        };

        bsModal.show();
      });
    });

    modalEl.addEventListener('hidden.bs.modal', function () {
      modalImage.src = '';
      modalTitle.textContent = '';
    });
  });
</script>



<!-- Contact Section -->
<section id="contact" class="py-5 bg-light">
  <div class="container">
    <h2 class="section-title text-center">Contact Us</h2>
    <div class="row mt-4">
      <div class="col-md-6">
        <form>
          <div class="mb-3">
            <input type="text" class="form-control" placeholder="Your Name">
          </div>
          <div class="mb-3">
            <input type="email" class="form-control" placeholder="Your Email">
          </div>
          <div class="mb-3">
            <textarea class="form-control" rows="5" placeholder="Your Message"></textarea>
          </div>
          <button class="btn btn-primary w-100" style="background:#6d1142;border:none;">Send Message</button>
        </form>
      </div>
      <div class="col-md-6 text-center">
        <h5 class="mb-3">Hall Office</h5>
        <p>Jagannath University, Dhaka - 1100</p>
        <p>Email: femalehall@jnu.ac.bd</p>
        <p>Phone: +880-123456789</p>
      </div>
    </div>
  </div>
</section>
<!-- End of Home View -->