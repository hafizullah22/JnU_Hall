<!-- Gallery Section -->
<section id="gallery" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold section-title mb-1">Photo Gallery of JnU Hall</h2>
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

