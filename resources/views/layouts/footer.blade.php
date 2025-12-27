<footer class="footer mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center">
                    <span class="me-2" style="font-size: 1.5rem;">✈️</span>
                    Travel Agency
                </h5>
                <p class="text-white-50">Your trusted partner for unforgettable travel experiences. Discover the world with us and create memories that last a lifetime.</p>
            </div>
            <div class="col-md-2 mb-4">
                <h6 class="fw-bold mb-3">Quick Links</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="{{ route('packages.index') }}" class="text-white-50 text-decoration-none">Packages</a></li>
                    <li class="mb-2"><a href="{{ route('destinations.index') }}" class="text-white-50 text-decoration-none">Destinations</a></li>
                    <li class="mb-2"><a href="{{ route('blog.index') }}" class="text-white-50 text-decoration-none">Blog</a></li>
                </ul>
            </div>
            <div class="col-md-2 mb-4">
                <h6 class="fw-bold mb-3">Company</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-white-50 text-decoration-none">Contact</a></li>
                    <li class="mb-2"><a href="{{ route('faq') }}" class="text-white-50 text-decoration-none">FAQ</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h6 class="fw-bold mb-3">Contact Info</h6>
                <p class="text-white-50 mb-2 d-flex align-items-center">
                    <span class="me-2">📧</span>
                    info@travelagency.com
                </p>
                <p class="text-white-50 mb-2 d-flex align-items-center">
                    <span class="me-2">📞</span>
                    +1 (555) 123-4567
                </p>
                <p class="text-white-50 mb-0 d-flex align-items-center">
                    <span class="me-2">📍</span>
                    123 Travel Street, Adventure City
                </p>
            </div>
        </div>
        <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
        <div class="row">
            <div class="col-md-12 text-center">
                <p class="text-white-50 mb-0">&copy; {{ date('Y') }} Travel Agency. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>
