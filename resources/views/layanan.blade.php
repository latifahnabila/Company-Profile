@extends('layouts.app')

@section('title', 'About - Company')
@section('body-class', 'about-page')

@section('content')

    <!-- ======= Page Title ======= -->
    <div class="page-title accent-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Services</h1>

        </div>
    </div><!-- End Page Title -->

    <!-- ======= Services Section ======= -->
    <section id="services" class="services section">

        <div class="container section-title" data-aos="fade-up">
            <h2>Services</h2>
            <p>Kami menghadirkan berbagai layanan digital terintegrasi untuk membantu bisnis Anda tumbuh, beradaptasi, dan
                unggul di era teknologi.</p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="row gy-4">

                <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-item item-cyan position-relative">
                        <div class="icon">
                            <i class="bi bi-activity"></i>
                        </div>
                        <a href="service-details.html" class="stretched-link">
                            <h3>Digital Strategy</h3>
                        </a>
                        <p>Kami membantu bisnis menyusun strategi digital yang efektif untuk mencapai target pasar dan memperkuat kehadiran online.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-item item-orange position-relative">
                        <div class="icon">
                            <i class="bi bi-broadcast"></i>
                        </div>
                        <a href="service-details.html" class="stretched-link">
                            <h3>Web Development</h3>
                        </a>
                        <p>Membangun website profesional, cepat, dan responsif yang mencerminkan identitas brand serta mendukung pertumbuhan bisnis.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-item item-teal position-relative">
                        <div class="icon">
                            <i class="bi bi-easel"></i>
                        </div>
                        <a href="service-details.html" class="stretched-link">
                            <h3>Mobile App Development</h3>
                        </a>
                        <p>Menciptakan aplikasi mobile berbasis Android & iOS dengan performa tinggi dan desain user-friendly untuk pengalaman terbaik pengguna.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-item item-red position-relative">
                        <div class="icon">
                            <i class="bi bi-bounding-box-circles"></i>
                        </div>
                        <a href="service-details.html" class="stretched-link">
                            <h3>UI/UX Design</h3>
                        </a>
                        <p>Merancang antarmuka yang menarik dan intuitif agar pengguna merasa nyaman berinteraksi dengan produk digital Anda.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-aos="fade-up" data-aos-delay="500">
                    <div class="service-item item-indigo position-relative">
                        <div class="icon">
                            <i class="bi bi-calendar4-week"></i>
                        </div>
                        <a href="service-details.html" class="stretched-link">
                            <h3>Digital Marketing</h3>
                        </a>
                        <p>Meningkatkan jangkauan dan konversi bisnis melalui strategi pemasaran digital seperti SEO, SEM, dan social media marketing.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-6 col-12" data-aos="fade-up" data-aos-delay="600">
                    <div class="service-item item-pink position-relative">
                        <div class="icon">
                            <i class="bi bi-chat-square-text"></i>
                        </div>
                        <a href="service-details.html" class="stretched-link">
                            <h3>IT Consulting & Maintenance</h3>
                        </a>
                        <p>Memberikan dukungan teknis, perawatan sistem, dan konsultasi teknologi untuk memastikan bisnis Anda selalu optimal dan aman.</p>
                    </div>
                </div>

            </div>
        </div>

    </section><!-- End Services Section -->


    </main><!-- End #main -->

@endsection
