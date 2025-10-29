@extends('layouts.app')

@section('title', 'Contact')
@section('body-class', 'contact-page')

@section('content')

    <!-- Page Title -->
    <div class="page-title accent-background">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">Contact</h1>
        </div>
    </div>

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="mb-5">
            <div style="width: 100%; height: 300px; max-width: 100%; position: relative;">
                <iframe style="width: 100%; height: 100%; border: 0;"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.4486057159867!2d106.80730787360564!3d-6.334053593651187!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ecd2ebf185fd%3A0xe7356c88fb1dcbe!2sJl.%20Raya%20Pajajaran%20No.108%2C%20Baranangsiang%2C%20Kec.%20Bogor%20Tim.%2C%20Kota%20Bogor%2C%20Jawa%20Barat%2016143!5e0!3m2!1sen!2sid!4v1730045037000!5m2!1sen!2sid"
                    frameborder="0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <div class="container" data-aos="fade">
            <div class="row gy-5 gx-lg-5">

                <div class="col-lg-4 col-12">
                    <div class="info">
                        <h3>Get in touch</h3>
                        <p>Kami siap membantu mewujudkan ide digital Anda. Hubungi tim Innovative untuk konsultasi, kerja sama, atau pertanyaan seputar layanan kami.</p>

                        <div class="info-item d-flex">
                            <i class="bi bi-geo-alt flex-shrink-0"></i>
                            <div>
                                <h4>Location:</h4>
                                <p>Jl. Raya Pajajaran No. 108, Bogor, Jawa Barat 16143</p>
                            </div>
                        </div>

                        <div class="info-item d-flex">
                            <i class="bi bi-envelope flex-shrink-0"></i>
                            <div>
                                <h4>Email:</h4>
                                <p>hello@innovative.id</p>
                            </div>
                        </div>

                        <div class="info-item d-flex">
                            <i class="bi bi-phone flex-shrink-0"></i>
                            <div>
                                <h4>Call:</h4>
                                <p>+62 812 3456 7890</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-12">
                    <form action="#" method="post" class="php-email-form">
                        <div class="row">
                            <div class="col-md-6 col-12 form-group">
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6 col-12 form-group mt-3 mt-md-0">
                                <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <input type="text" class="form-control" name="subject" placeholder="Subject" required>
                        </div>
                        <div class="form-group mt-3">
                            <textarea class="form-control" name="message" placeholder="Message" required></textarea>
                        </div>
                        <div class="text-center mt-3">
                            <button type="submit">Send Message</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

@endsection
