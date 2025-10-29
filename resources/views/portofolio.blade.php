@extends('layouts.app')

@section('title', 'Portfolio')

@section('content')

    <!-- Page Title -->
    <div class="page-title accent-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Portfolio</h1>
        </div>
    </div>

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">

        <div class="container">

            <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

                <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
                    <li data-filter="*" class="filter-active">All</li>
                    <li data-filter=".filter-app">Website</li>
                    <li data-filter=".filter-product">Mobile App</li>
                    <li data-filter=".filter-branding">Branding</li>
                </ul><!-- End Portfolio Filters -->

                <div class="row g-3 g-lg-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12 portfolio-item isotope-item filter-app">
                        <img src="assets/img/masonry-portfolio/01.jpg" class="img-fluid" alt="Website 1" loading="lazy">
                        <div class="portfolio-info">
                            <h4>Website 1</h4>
                            <a href="assets/img/masonry-portfolio/01.jpg" title="App 1"
                                data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i
                                    class="bi bi-zoom-in"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12 portfolio-item isotope-item filter-product">
                        <img src="assets/img/masonry-portfolio/04.jpg" class="img-fluid" alt="Mobile App 1" loading="lazy">
                        <div class="portfolio-info">
                            <h4>Mobile App 1</h4>
                            <a href="assets/img/masonry-portfolio/04.jpg" title="Product 1"
                                data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i
                                    class="bi bi-zoom-in"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12 portfolio-item isotope-item filter-branding">
                        <img src="assets/img/masonry-portfolio/07.jpg" class="img-fluid" alt="Branding 1" loading="lazy">
                        <div class="portfolio-info">
                            <h4>Branding 1</h4>
                            <a href="assets/img/masonry-portfolio/07.jpg" title="Branding 1"
                                data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i
                                    class="bi bi-zoom-in"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12 portfolio-item isotope-item filter-app">
                        <img src="assets/img/masonry-portfolio/02.jpg" class="img-fluid" alt="Website 2" loading="lazy">
                        <div class="portfolio-info">
                            <h4>Website 2</h4>
                            <a href="assets/img/masonry-portfolio/02.jpg" title="App 2" data-gallery="portfolio-gallery-app"
                                class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12 portfolio-item isotope-item filter-product">
                        <img src="assets/img/masonry-portfolio/05.jpg" class="img-fluid" alt="Mobile App 2" loading="lazy">
                        <div class="portfolio-info">
                            <h4>Mobile App 2</h4>
                            <a href="assets/img/masonry-portfolio/05.jpg" title="Product 2"
                                data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i
                                    class="bi bi-zoom-in"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12 portfolio-item isotope-item filter-branding">
                        <img src="assets/img/masonry-portfolio/08.jpg" class="img-fluid" alt="Branding 2" loading="lazy">
                        <div class="portfolio-info">
                            <h4>Branding 2</h4>
                            <a href="assets/img/masonry-portfolio/08.jpg" title="Branding 2"
                                data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i
                                    class="bi bi-zoom-in"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12 portfolio-item isotope-item filter-app">
                        <img src="assets/img/masonry-portfolio/03.jpg" class="img-fluid" alt="Website 3" loading="lazy">
                        <div class="portfolio-info">
                            <h4>Website 3</h4>
                            <a href="assets/img/masonry-portfolio/03.jpg" title="App 3"
                                data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i
                                    class="bi bi-zoom-in"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12 portfolio-item isotope-item filter-product">
                        <img src="assets/img/masonry-portfolio/06.jpg" class="img-fluid" alt="Mobile App 3" loading="lazy">
                        <div class="portfolio-info">
                            <h4>Mobile App 3</h4>
                            <a href="assets/img/masonry-portfolio/06.jpg" title="Product 3"
                                data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i
                                    class="bi bi-zoom-in"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12 portfolio-item isotope-item filter-branding">
                        <img src="assets/img/masonry-portfolio/09.jpg" class="img-fluid" alt="Branding 3" loading="lazy">
                        <div class="portfolio-info">
                            <h4>Branding 3</h4>
                            <a href="assets/img/masonry-portfolio/09.jpg" title="Branding 3"
                                data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i
                                    class="bi bi-zoom-in"></i></a>
                        </div>
                    </div>

                </div><!-- End Portfolio Container -->

            </div>

        </div>

    </section><!-- /Portfolio Section -->

@endsection
