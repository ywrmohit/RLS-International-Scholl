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
                        <a href="tel:+919896246722"><i class="fas fa-phone" style="width: 20px;"></i> +91 98962 46722</a>
                    </div>
                    <div>
                        <strong style="color:white; display:block; margin-bottom: 0.3rem;">Gharaunda Branch</strong>
                        <a href="#"><i class="fas fa-map-marker-alt" style="width: 20px;"></i> Gharaunda City</a>
                        <a href="tel:+918684053200"><i class="fas fa-phone" style="width: 20px;"></i> +91 86840 53200</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.1); text-align: center; font-size: 0.9rem; opacity: 0.6;">
            &copy; {{ date('Y') }} RLS International School. All rights reserved. Code by <a href="https://visualtenx.com">Visual Tenx</a>.
        </div>
    </div>
</footer>
