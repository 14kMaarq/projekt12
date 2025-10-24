<?= $this->extend('layout/template'); ?>
<?= $this->section("content");?>

<h1 class="text-center pb-3"> Mapy</h1>
        <div id="specialCarousel" class="carousel slide" data-bs-ride="carousel">
         
          <!-- Carousel items -->
          <div class="carousel-inner">
           
            <div class="carousel-item active">
              <div class="d-flex">
                <!-- Levá polovina - fotka -->
                <div class="w-50">
                  <img src="<?= base_url('OBARZEK/ascent.webp');?> " class="d-block w-100" alt="Ascent">
                </div>
                <!-- Pravá polovina - text -->
                <div class="w-50 d-flex flex-column justify-content-center p-4 bg-light">
                  <h3>Ascent</h3>
                  <p>Mapa Ascent se nachází v italském prostředí, inspirovaném Benátkami. Je typická svým otevřeným středem (midem), který je klíčový pro kontrolu hry. Obě strany – útočníci i obránci – se snaží mid ovládnout, protože z něj se dá dobře rotovat na oba planty
                    .</p>
                </div>
              </div>
            </div>
           
            <div class="carousel-item">
              <div class="d-flex">
                <div class="w-50">
                  <img src="<?= base_url('OBARZEK/haven.webp');?>" class="d-block w-100" alt="Haven">
                </div>
                <div class="w-50 d-flex flex-column justify-content-center p-4 bg-light">
                  <h3>Haven</h3>
                  <p>Mapa Haven se odlišuje tím, že má tři spike site (A, B a C), což ji činí velmi dynamickou a nutí obránce rozdělit síly.</p>
                </div>
              </div>
            </div>
           
            <div class="carousel-item">
              <div class="d-flex">
                <div class="w-50">
                  <img src="<?= base_url('OBARZEK/bind.webp');?>" class="d-block w-100" alt="Bind">
                </div>
                <div class="w-50 d-flex flex-column justify-content-center p-4 bg-light">
                  <h3>Bind</h3>
                  <p>Mapa Bind je unikátní díky svým teleportům, které umožňují rychlé rotace mezi planty. Neexistuje zde klasický mid, takže rotace jsou omezené jen na teleporty a klasické běhy.</p>
                </div>
              </div>
            </div>
     
          </div>
     
          <!-- Controls -->
          <button class="carousel-control-prev " type="button" data-bs-target="#specialCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon p-4"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#specialCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon p-4"></span>
          </button>
     
          <!-- Indicators pod carouselem -->
          <div class="carousel-indicators mt-3">
            <button type="button" data-bs-target="#specialCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#specialCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#specialCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
          </div>
        </div>

<?= $this->endSection();?>