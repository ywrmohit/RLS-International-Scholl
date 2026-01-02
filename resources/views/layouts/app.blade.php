<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RLS International School | @yield('title', 'Excellence Redefined')</title>
    
    <!-- Modern Styles -->
    <link rel="stylesheet" href="{{ asset('css/modern.css') }}">
    
    <!-- Icons (Optional: could use Phosphor or Heroicons, simplified here with text/unicode for now or CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    @stack('styles')
</head>
<body>

    <!-- Header -->
    <header class="header" id="mainHeader">
        <div class="container nav">
            <a href="{{ url('/') }}" class="logo">
                <i class="fas fa-graduation-cap" style="color: var(--primary);"></i>
                RLS <span>International</span>
            </a>
            
            <div class="hamburger" id="hamburgerBtn">
                <i class="fas fa-bars"></i>
            </div>

            <nav class="nav-menu" id="navMenu">
                <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
                <a href="{{ url('/about') }}" class="nav-link {{ request()->is('about') ? 'active' : '' }}">Our Story</a>
                <a href="{{ url('/academics') }}" class="nav-link {{ request()->is('academics') ? 'active' : '' }}">Academics</a>
                <a href="{{ url('/admissions') }}" class="nav-link {{ request()->is('admissions') ? 'active' : '' }}">Admissions</a>
                <a href="{{ url('/gallery') }}" class="nav-link {{ request()->is('gallery') ? 'active' : '' }}">Gallery</a>
                <a href="{{ url('/contact') }}" class="nav-link {{ request()->is('contact') ? 'active' : '' }}">Contact</a>
                
                <a href="{{ url('/admissions') }}" class="btn btn-primary" style="margin-left: 20px;">Apply Now</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 4rem;">
                <div>
                    <h3>RLS International</h3>
                    <p style="margin-bottom: 1.5rem;">Shaping minds, building character, and inspiring excellence since 1995. Join our vibrant community of learners.</p>
                    <div style="display: flex; gap: 1rem;">
                        <a href="#"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#"><i class="fab fa-instagram fa-lg"></i></a>
                    </div>
                </div>
                
                <div>
                    <h3>Quick Links</h3>
                    <div class="footer-links">
                        <a href="{{ url('/about') }}">About Us</a>
                        <a href="{{ url('/academics') }}">Curriculum</a>
                        <a href="{{ url('/admissions') }}">Admissions Process</a>
                        <a href="{{ url('/disclosure') }}">Mandatory Disclosure</a>
                        <a href="{{ url('/contact') }}">Contact Us</a>
                    </div>
                </div>
                
                <div>
                    <h3>Contact Info</h3>
                    <div class="footer-links">
                        <div style="margin-bottom: 1rem;">
                            <strong style="color:white; display:block; margin-bottom: 0.3rem;">Kalron Branch</strong>
                            <a href="#"><i class="fas fa-map-marker-alt" style="width: 20px;"></i> Village Kalron, Karnal</a>
                            <a href="#"><i class="fas fa-phone" style="width: 20px;"></i> +91 98123 45678</a>
                        </div>
                        <div>
                            <strong style="color:white; display:block; margin-bottom: 0.3rem;">Gharaunda Branch</strong>
                            <a href="#"><i class="fas fa-map-marker-alt" style="width: 20px;"></i> Gharaunda City</a>
                            <a href="#"><i class="fas fa-phone" style="width: 20px;"></i> +91 98765 43210</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); text-align: center; font-size: 0.9rem; opacity: 0.6;">
                &copy; {{ date('Y') }} RLS International School. All rights reserved. Code by Antigravity.
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Header Scroll Effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('mainHeader');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Mobile Menu Toggle
        const hamburger = document.getElementById('hamburgerBtn');
        const navMenu = document.getElementById('navMenu');
        
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            const icon = hamburger.querySelector('i');
            if(navMenu.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
