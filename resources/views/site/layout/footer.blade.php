
<footer id="footer" class="footer dark-background">

    <div class="footer-top">
        <div class="container">
            <div class="row gy-4">

                <!-- Footer About -->
                <div class="col-lg-4 col-md-6 footer-about">

                    <a href="{{ url('/') }}" class="logo d-flex align-items-center">
                        <span class="sitename">{{ $siteSettings?->name ?: 'MediCare' }}</span>
                    </a>

                    <div class="footer-contact pt-3">
                        <p>{{ $siteSettings?->address ?: 'A108 Adam Street' }}</p>

                        <p class="mt-3">
                            <strong>Phone:</strong>
                            <span>{{ $siteSettings?->mobile ?: '+1 5589 55488 55' }}</span>
                        </p>

                        <p>
                            <strong>Email:</strong>
                            <span>
                                <a href="mailto:{{ $siteSettings?->email ?: 'contact@example.com' }}">
                                    {{ $siteSettings?->email ?: 'contact@example.com' }}
                                </a>
                            </span>
                        </p>
                    </div>

                </div>

                <!-- Useful Links -->
                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Useful Links</h4>

                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/about') }}">About us</a></li>
                        <li><a href="{{ url('/services') }}">Services</a></li>
                        <li><a href="{{ url('/terms') }}">Terms of service</a></li>
                        <li><a href="{{ url('/privacy') }}">Privacy policy</a></li>
                    </ul>
                </div>

                <!-- Our Services -->
                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Our Services</h4>

                    <ul>
                        <li><a href="{{ url('/services') }}">Web Design</a></li>
                        <li><a href="{{ url('/services') }}">Web Development</a></li>
                        <li><a href="{{ url('/services') }}">Product Management</a></li>
                        <li><a href="{{ url('/services') }}">Marketing</a></li>
                        <li><a href="{{ url('/services') }}">Graphic Design</a></li>
                    </ul>
                </div>

                <!-- Additional Links -->
                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Quick Links</h4>

                    <ul>
                        <li><a href="{{ url('/departments') }}">Departments</a></li>
                        <li><a href="{{ url('/medinova/doctors') }}">Our Doctors</a></li>
                        <li><a href="{{ url('/appointment') }}">Appointment</a></li>
                        <li><a href="{{ url('/testimonials') }}">Testimonials</a></li>
                        <li><a href="{{ url('/faq') }}">FAQs</a></li>
                    </ul>
                </div>

                <!-- Support Links -->
                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Support</h4>

                    <ul>
                        <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                        <li><a href="{{ url('/gallery') }}">Gallery</a></li>
                        <li><a href="{{ url('/terms') }}">Terms & Conditions</a></li>
                        <li><a href="{{ url('/privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ url('/contact') }}">Help</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="copyright text-center">

        <div class="container d-flex flex-column flex-lg-row justify-content-center justify-content-lg-between align-items-center">

            <div class="d-flex flex-column align-items-center align-items-lg-start">

                <div>
                    &copy; Copyright
                    <strong><span>{{ $siteSettings?->name ?: 'MediCare' }}</span></strong>.
                    All Rights Reserved
                </div>

                <div class="credits">
                    Designed by
                    <a href="https://bootstrapmade.com/" target="_blank" rel="noopener noreferrer">
                        BootstrapMade
                    </a>
                </div>

            </div>

            <!-- Social Links -->
            <div class="social-links order-first order-lg-last mb-3 mb-lg-0">

                <a href="{{ $siteSettings?->twitter ?: '#' }}" aria-label="Twitter">
                    <i class="bi bi-twitter-x"></i>
                </a>

                <a href="{{ $siteSettings?->facebook ?: '#' }}" aria-label="Facebook">
                    <i class="bi bi-facebook"></i>
                </a>

                <a href="{{ $siteSettings?->instagram ?: '#' }}" aria-label="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>

                <a href="{{ $siteSettings?->linkedin ?: '#' }}" aria-label="LinkedIn">
                    <i class="bi bi-linkedin"></i>
                </a>

            </div>

        </div>
    </div>

</footer>

<!-- Scroll Top -->
<a href="#"
   id="scroll-top"
   class="scroll-top d-flex align-items-center justify-content-center"
   aria-label="Scroll to top">

    <i class="bi bi-arrow-up-short"></i>

</a>

<!-- Vendor JS Files -->
<script src="{{ asset('assets/site/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/site/vendors/php-email-form/validate.js') }}"></script>
<script src="{{ asset('assets/site/vendors/aos/aos.js') }}"></script>
<script src="{{ asset('assets/site/vendors/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/site/vendors/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('assets/site/vendors/purecounter/purecounter_vanilla.js') }}"></script>
<script src="{{ asset('assets/site/vendors/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/site/vendors/isotope-layout/isotope.pkgd.min.js') }}"></script>

<!-- Main JS File -->
<script src="{{ asset('assets/site/js/main.js') }}"></script>

</body>
</html>
