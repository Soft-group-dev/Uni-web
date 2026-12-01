@extends('front-end.master')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title light-background">
            <div class="container d-lg-flex justify-content-between align-items-center">
                <h1 class="mb-2 mb-lg-0">Contact</h1>
                <nav class="breadcrumbs">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Contact</li>
                    </ol>
                </nav>
            </div>
        </div><!-- End Page Title -->

        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-main-wrapper">
                    <div class="map-wrapper">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.6224596963502!2d72.35478119006319!3d40.74833226162719!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38bced00307b28c9%3A0x8aceb6f7320b0f78!2sKokand%20University%20Andijan%20branch!5e0!3m2!1sen!2s!4v1761389731299!5m2!1sen!2s"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                    <div class="contact-content">
                        <div class="contact-cards-container" data-aos="fade-up" data-aos-delay="300">
                            <div class="contact-card">
                                <div class="icon-box">
                                    <i class="bi bi-geo-alt"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>Location</h4>
                                    <p>P9X5+8GC, Andijan, Andijan region, Uzbekistan</p>
                                </div>
                            </div>

                            <div class="contact-card">
                                <div class="icon-box">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>Email</h4>
                                    <p>info@kuaf.uz</p>
                                </div>
                            </div>
                            <div class="contact-card">
                                <div class="icon-box">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="contact-text">
                                     <h4>Xalqaro Aloqa</h4>
                                    <p>idp@kuaf.uz</p>
                                </div>
                            </div>

                            <div class="contact-card">
                                <div class="icon-box">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>Call</h4>
                                    <p><a href="tel:+998742002222" class="phone-link"
                                            style=" color: #0b2545;text-decoration: none;font-weight: 500;.phone-link:hover {">+(998)
                                            74 200 22 22</a>
                                    </p>
                                </div>
                            </div>

                            <div class="contact-card">
                                <div class="icon-box">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <div class="contact-text">
                                    <h4>Ish kunlari</h4>
                                    <p>Dushanba - Juma 8:30 - 6:00</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-form-container" data-aos="fade-up" data-aos-delay="400">
                            <h3>Get in Touch</h3>
                            <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiusmod tempor incididunt ut
                                labore et dolore magna aliqua consectetur adipiscing.</p>

                            <form action="{{ route('contact.submit') }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <input type="text" name="name" class="form-control" id="name"
                                            placeholder="Your Name" required="">
                                    </div>
                                    <div class="col-md-6 form-group mt-3 mt-md-0">
                                        <input type="tel" class="form-control" name="phone" id="email"
                                            placeholder="Your Email" required="">
                                    </div>
                                </div>
                                <div class="form-group mt-3">
                                    <input type="text" class="form-control" name="subject" id="subject"
                                        placeholder="Subject" required="">
                                </div>
                                <div class="form-group mt-3">
                                    <textarea class="form-control" name="message" rows="5" placeholder="Message" required=""></textarea>
                                </div>

                                <div class="my-3">
                                    <div class="loading">Loading</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message">Your message has been sent. Thank you!</div>
                                </div>

                                <div class="form-submit">
                                    <button type="submit">Send Message</button>
                                    <div class="social-links">
                                        <a href="https://t.me/kuaf_edu"><i class="bi bi-telegram"></i></a>
                                        <a
                                            href="https://www.facebook.com/people/Kuaf-Uz/61551938848299/?mibextid=qi2Omg&rdid=xI4DbYYzHcg7AfGE&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2FDqygmjco6vYoU5EN%2F%3Fmibextid%3Dqi2Omg"><i
                                                class="bi bi-facebook"></i></a>
                                        <a href="https://www.youtube.com/@kuafuz"><i class="bi bi-youtube"></i></a>
                                        <a href="https://www.instagram.com/kuaf_uz/"><i class="bi bi-instagram"></i></a>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Contact Section -->

    </main>
    <script>
        document.querySelector('input[name="phone"]').addEventListener('input', function(e) {
            // faqat raqamlarni olish
            let x = e.target.value.replace(/\D/g, '').substring(0, 12);

            // 998 bilan boshlanmasa, qo‘shamiz
            if (!x.startsWith('998')) x = '998' + x;

            // Formatlash
            let formatted = '+998';

            if (x.length > 3) formatted += '-' + x.substring(3, 5);
            if (x.length > 5) formatted += '-' + x.substring(5, 8);
            if (x.length > 8) formatted += '-' + x.substring(8, 10);
            if (x.length > 10) formatted += '-' + x.substring(10, 12);

            e.target.value = formatted;
        });
    </script>
@endsection
