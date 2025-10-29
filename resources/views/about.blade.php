@extends('layouts.app')

@section('title', 'About - Company')
@section('body-class', 'about-page')

@section('content')

    <!-- Page Title -->
    <div class="page-title accent-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">About</h1>
        </div>
    </div>

    <!-- About Section -->
    <section id="about" class="about section">
        <div class="container">
            <div class="row position-relative">
                <div class="col-lg-7 about-img" data-aos="zoom-out" data-aos-delay="200">
                    <img src="{{ asset('assets/img/about.jpg') }}" alt="Tentang Kami" loading="lazy">
                </div>

                <div class="col-lg-7 col-12" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="inner-title">Mewujudkan Inovasi yang Berdampak</h2>
                    <div class="our-story">
                        <h4>Est 2025</h4>
                        <h3>Our Story</h3>
                        <p>Innovative hadir untuk menghadirkan solusi digital yang canggih dan bermakna, menjembatani ide menjadi dampak nyata bagi bisnis dan masyarakat.</p>
                        <ul>
                            <li><i class="bi bi-check-circle"></i> <span>Menghadirkan solusi digital yang inovatif dan berkelanjutan</span></li>
                            <li><i class="bi bi-check-circle"></i> <span>Berfokus pada kualitas, kreativitas, dan pengalaman pengguna</span></li>
                            <li><i class="bi bi-check-circle"></i> <span>Berkomitmen membangun kolaborasi jangka panjang dengan klien</span></li>
                        </ul>
                        <div class="watch-video d-flex align-items-center position-relative">
                            <i class="bi bi-play-circle"></i>
                            <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox stretched-link">Watch Video</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="skills section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Our Skills</h2>
            <p>Kami menggabungkan kreativitas, teknologi, dan strategi untuk menciptakan solusi digital yang efektif dan
                berdampak.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row skills-content skills-animation">
                <div class="col-lg-6 col-12">
                    @foreach (['Web Development' => 100, 'UI/UX Design' => 90, 'Mobile App Development' => 75] as $skill => $value)
                        <div class="progress">
                            <span class="skill"><span>{{ $skill }}</span> <i class="val">{{ $value }}%</i></span>
                            <div class="progress-bar-wrap">
                                <div class="progress-bar" role="progressbar" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="col-lg-6 col-12">
                    @foreach (['Digital Marketing' => 80, 'Branding & Creative Design' => 65, 'Content Management' => 90] as $skill => $value)
                        <div class="progress">
                            <span class="skill"><span>{{ $skill }}</span> <i class="val">{{ $value }}%</i></span>
                            <div class="progress-bar-wrap">
                                <div class="progress-bar" role="progressbar" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Clients Section -->
    <section id="clients" class="clients section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Clients</h2>
            <p>Kami dipercaya oleh berbagai brand dan perusahaan untuk menghadirkan solusi digital yang inovatif dan
                berdampak nyata.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-0 clients-wrap">
                @for ($i = 1; $i <= 8; $i++)
                    <div class="col-xl-3 col-md-4 col-sm-6 col-12 client-logo">
                        <img src="{{ asset('assets/img/clients/client-' . $i . '.png') }}" class="img-fluid" alt="Client {{ $i }}" loading="lazy">
                    </div>
                @endfor
            </div>
        </div>
    </section>

@endsection
