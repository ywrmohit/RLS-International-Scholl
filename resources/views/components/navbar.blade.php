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
