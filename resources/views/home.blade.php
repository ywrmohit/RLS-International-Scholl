<x-layout title="Home">
    <!-- Hero Section -->
    <x-section class="hero-split">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; min-height: calc(100vh - 80px);">
            <!-- Content Side -->
            <div class="hero-content-split">
                <h1 style="margin-bottom: 1.5rem; line-height: 1.1;">Shaping Future <span class="text-primary">Leaders</span></h1>
                <p style="font-size: 1.25rem; color: var(--text-muted); margin-bottom: 2.5rem;">
                    Experience world-class education with a curriculum designed to inspire, challenge, and empower the next generation of global citizens.
                </p>
                <div style="display: flex; gap: 1rem;">
                    <a href="{{ url('/admissions') }}" class="btn btn-primary">Start Application</a>
                    <a href="{{ url('/about') }}" class="btn btn-outline">Discover RLS</a>
                </div>
                
                <div style="margin-top: 3rem; display: flex; gap: 2rem; border-top: 1px solid var(--light-gray); padding-top: 1.5rem;">
                    <div>
                        <strong style="display: block; font-size: 1.5rem; color: var(--secondary);">100%</strong>
                        <span style="font-size: 0.9rem; color: var(--text-muted);">Success Rate</span>
                    </div>
                    <div>
                        <strong style="display: block; font-size: 1.5rem; color: var(--secondary);">25:1</strong>
                        <span style="font-size: 0.9rem; color: var(--text-muted);">Student Ratio</span>
                    </div>
                </div>
            </div>

            <!-- Slider Side -->
            <div class="hero-slider-container" style="position: relative; height: 600px; border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-lg);">
                <div class="slide active" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 1; transition: opacity 1s ease;">
                    <img src="{{ asset('images/slider/students.png') }}" alt="Students" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="slide" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; transition: opacity 1s ease;">
                    <img src="{{ asset('images/slider/campus.png') }}" alt="Campus" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="slide" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; transition: opacity 1s ease;">
                    <img src="{{ asset('images/slider/lab.png') }}" alt="Science Lab" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="slide" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; transition: opacity 1s ease;">
                    <img src="{{ asset('images/slider/sports.png') }}" alt="Sports" style="width: 100%; height: 100%; object-fit: cover;">
                </div>

            </div>
        </div>
    </x-section>

    @push('scripts')
    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        if(slides.length > 0) {
            function nextSlide() {
                slides[currentSlide].style.opacity = 0;
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].style.opacity = 1;
            }
            setInterval(nextSlide, 4000);
        }
    </script>
    @endpush

    <!-- Stats Section -->
    <x-section class="bg-surface">
        <div class="bento-grid" style="grid-template-rows: auto; gap: 2rem; display: flex; justify-content: space-around; flex-wrap: wrap;">
            <div class="stat-card" style="flex: 1; min-width: 250px;">
                <div class="stat-number">28+</div>
                <div style="color: var(--text-muted); font-weight: 500;">Years of Excellence</div>
            </div>
            <div class="stat-card" style="flex: 1; min-width: 250px;">
                <div class="stat-number">1500+</div>
                <div style="color: var(--text-muted); font-weight: 500;">Students Enrolled</div>
            </div>
            <div class="stat-card" style="flex: 1; min-width: 250px;">
                <div class="stat-number">100%</div>
                <div style="color: var(--text-muted); font-weight: 500;">College Acceptance</div>
            </div>
        </div>
    </x-section>

    <!-- About / Bento Grid -->
    <x-section>
        <x-section-header title="Why Choose RLS?" subtitle="A holistic approach to education that goes beyond textbooks." />
        
        <div class="bento-grid">
            <x-bento-item large image="https://images.unsplash.com/photo-1509062522246-3755977927d7?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80">
                <div style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); position: absolute; bottom: 0; left: 0; width: 100%; padding: 2rem; color: white;">
                    <h3>Academic Excellence</h3>
                    <p>Our students consistently rank in the top percentile globally.</p>
                </div>
            </x-bento-item>
            
            <x-bento-item>
                <i class="fas fa-basketball-ball fa-2x text-primary" style="margin-bottom: 1rem;"></i>
                <h4>Sports Academy</h4>
                <p style="font-size: 0.9rem; color: var(--text-muted);">State-of-the-art facilities for athletic development.</p>
            </x-bento-item>
            
            <x-bento-item>
                <i class="fas fa-palette fa-2x text-primary" style="margin-bottom: 1rem;"></i>
                <h4>Arts & Culture</h4>
                <p style="font-size: 0.9rem; color: var(--text-muted);">Nurturing creativity through music, drama, and visual arts.</p>
            </x-bento-item>
            
            <x-bento-item wide>
                <div style="display: flex; gap: 2rem; align-items: center;">
                    <div style="flex: 1;">
                        <h4 class="text-primary">Global Perspective</h4>
                        <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1rem;">International exchange programs and a diverse student body prepare students for a connected world.</p>
                        <a href="{{ url('/academics') }}" style="font-weight: 600; color: var(--secondary);">Learn More &rarr;</a>
                    </div>
                    <div style="flex: 1;">
                        <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Global" style="border-radius: var(--radius-md);">
                    </div>
                </div>
            </x-bento-item>
        </div>
    </x-section>

    <!-- Principal's Message -->
    <x-section>
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 4rem; align-items: center;">
            <div style="position: relative;">
                <div style="position: absolute; top: -20px; left: -20px; width: 100px; height: 100px; background: var(--accent); opacity: 0.2; border-radius: 50%; z-index: -1;"></div>
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-1.2.1&auto=format&fit=crop&w=600&q=80" alt="Principal" style="border-radius: var(--radius-md); box-shadow: var(--shadow-lg);">
            </div>
            <div>
                <h4 class="text-primary" style="text-transform: uppercase; letter-spacing: 2px; font-size: 0.9rem;">From the Principal's Desk</h4>
                <h2 style="margin-bottom: 1.5rem;">Fostering Excellence, Building Character</h2>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem; font-size: 1.1rem; line-height: 1.8;">
                    "At RLS International, we believe that education is not just about filling a bucket, but lighting a fire. Our mission is to empower every student to discover their potential and become responsible global citizens. We invite you to join our vibrant learning community."
                </p>
                <div>
                    <strong style="display: block; font-family: 'Outfit', sans-serif; font-size: 1.2rem;">Dr. Elizabeth Carter</strong>
                    <span style="color: var(--text-muted);">Principal, RLS International School</span>
                </div>
            </div>
        </div>
    </x-section>

    <!-- Upcoming Events -->
    <x-section class="bg-surface">
        <div style="display: flex; justify-content: space-between; align-items: end; margin-bottom: 3rem;">
            <div>
                <h2 class="text-primary" style="margin-bottom: 0.5rem;">Upcoming Events</h2>
                <p style="color: var(--text-muted);">Don't miss out on the action at RLS.</p>
            </div>
            <a href="#" class="btn btn-outline" style="border-color: var(--text-muted); color: var(--text-main);">View Calendar</a>
        </div>

        <div class="events-scroll" style="display: flex; gap: 2rem; overflow-x: auto; padding-bottom: 2rem; scroll-snap-type: x mandatory;">
            <!-- Event 1 -->
            <div class="event-card glass" style="min-width: 350px; scroll-snap-align: start; padding: 1.5rem; border-radius: var(--radius-md); background: white;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <div style="background: var(--primary); color: white; padding: 0.5rem 1rem; border-radius: 8px; text-align: center;">
                        <span style="display: block; font-weight: 800; font-size: 1.2rem;">15</span>
                        <span style="font-size: 0.8rem; text-transform: uppercase;">Aug</span>
                    </div>
                    <span style="font-size: 0.8rem; background: #e3f2fd; color: #1565c0; padding: 0.2rem 0.6rem; border-radius: 20px;">Sports</span>
                </div>
                <h4 style="margin-bottom: 0.5rem;">Annual Sports Meet 2026</h4>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">Join us for a day of athletic excellence and team spirit at our main stadium.</p>
                <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; gap: 1rem;">
                    <span><i class="far fa-clock"></i> 9:00 AM</span>
                    <span><i class="fas fa-map-marker-alt"></i> School Grounds</span>
                </div>
            </div>

            <!-- Event 2 -->
            <div class="event-card glass" style="min-width: 350px; scroll-snap-align: start; padding: 1.5rem; border-radius: var(--radius-md); background: white;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <div style="background: var(--secondary); color: white; padding: 0.5rem 1rem; border-radius: 8px; text-align: center;">
                        <span style="display: block; font-weight: 800; font-size: 1.2rem;">22</span>
                        <span style="font-size: 0.8rem; text-transform: uppercase;">Sep</span>
                    </div>
                    <span style="font-size: 0.8rem; background: #fff3e0; color: #e65100; padding: 0.2rem 0.6rem; border-radius: 20px;">Academic</span>
                </div>
                <h4 style="margin-bottom: 0.5rem;">Science & Innovation Fair</h4>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">Showcasing the brilliant projects and inventions by our young scientists.</p>
                <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; gap: 1rem;">
                    <span><i class="far fa-clock"></i> 10:00 AM</span>
                    <span><i class="fas fa-map-marker-alt"></i> Auditorium</span>
                </div>
            </div>

            <!-- Event 3 -->
            <div class="event-card glass" style="min-width: 350px; scroll-snap-align: start; padding: 1.5rem; border-radius: var(--radius-md); background: white;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <div style="background: var(--accent); color: var(--secondary); padding: 0.5rem 1rem; border-radius: 8px; text-align: center;">
                        <span style="display: block; font-weight: 800; font-size: 1.2rem;">05</span>
                        <span style="font-size: 0.8rem; text-transform: uppercase;">Oct</span>
                    </div>
                    <span style="font-size: 0.8rem; background: #e8f5e9; color: #2e7d32; padding: 0.2rem 0.6rem; border-radius: 20px;">Cultural</span>
                </div>
                <h4 style="margin-bottom: 0.5rem;">Annual Day Celebrations</h4>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">A grand evening of music, dance, and drama performed by students.</p>
                <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; gap: 1rem;">
                    <span><i class="far fa-clock"></i> 5:00 PM</span>
                    <span><i class="fas fa-map-marker-alt"></i> Main Theatre</span>
                </div>
            </div>
            
            <!-- Event 4 -->
            <div class="event-card glass" style="min-width: 350px; scroll-snap-align: start; padding: 1.5rem; border-radius: var(--radius-md); background: white;">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                    <div style="background: var(--primary); color: white; padding: 0.5rem 1rem; border-radius: 8px; text-align: center;">
                        <span style="display: block; font-weight: 800; font-size: 1.2rem;">10</span>
                        <span style="font-size: 0.8rem; text-transform: uppercase;">Nov</span>
                    </div>
                    <span style="font-size: 0.8rem; background: #f3e5f5; color: #7b1fa2; padding: 0.2rem 0.6rem; border-radius: 20px;">Workshop</span>
                </div>
                <h4 style="margin-bottom: 0.5rem;">Parenting in Digital Age</h4>
                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">An exclusive workshop for parents on managing digital wellness.</p>
                <div style="font-size: 0.8rem; color: var(--text-muted); display: flex; gap: 1rem;">
                    <span><i class="far fa-clock"></i> 11:00 AM</span>
                    <span><i class="fas fa-map-marker-alt"></i> Seminar Hall</span>
                </div>
            </div>
        </div>
    </x-section>

    <!-- Top Champs Section -->
    <x-section>
        <x-section-header title="Our Top Champs" subtitle="Celebrating academic excellence and outstanding achievements." />
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
            <!-- Student 1 -->
            <div class="glass" style="text-align: center; padding: 2rem; border-radius: var(--radius-md); transition: transform 0.3s ease;">
                <div style="width: 100px; height: 100px; margin: 0 auto 1rem; border-radius: 50%; overflow: hidden; border: 3px solid var(--primary);">
                    <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80" alt="Student" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h4 style="margin-bottom: 0.2rem;">Aditi Sharma</h4>
                <div style="color: var(--primary); font-weight: 700; font-size: 1.2rem; margin-bottom: 0.5rem;">98.5%</div>
                <p style="font-size: 0.8rem; color: var(--text-muted);">Class XII, Science</p>
                <span style="font-size: 0.7rem; background: #e3f2fd; color: #1565c0; padding: 0.2rem 0.6rem; border-radius: 20px; display: inline-block; margin-top: 0.5rem;">District Topper</span>
            </div>

            <!-- Student 2 -->
            <div class="glass" style="text-align: center; padding: 2rem; border-radius: var(--radius-md); transition: transform 0.3s ease;">
                <div style="width: 100px; height: 100px; margin: 0 auto 1rem; border-radius: 50%; overflow: hidden; border: 3px solid var(--secondary);">
                    <img src="https://images.unsplash.com/photo-1488426862026-3ee34a7d66df?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80" alt="Student" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h4 style="margin-bottom: 0.2rem;">Rohan Gupta</h4>
                <div style="color: var(--primary); font-weight: 700; font-size: 1.2rem; margin-bottom: 0.5rem;">97.2%</div>
                <p style="font-size: 0.8rem; color: var(--text-muted);">Class XII, Commerce</p>
                <span style="font-size: 0.7rem; background: #fff3e0; color: #e65100; padding: 0.2rem 0.6rem; border-radius: 20px; display: inline-block; margin-top: 0.5rem;">School Topper</span>
            </div>

            <!-- Student 3 -->
            <div class="glass" style="text-align: center; padding: 2rem; border-radius: var(--radius-md); transition: transform 0.3s ease;">
                <div style="width: 100px; height: 100px; margin: 0 auto 1rem; border-radius: 50%; overflow: hidden; border: 3px solid var(--primary);">
                    <img src="https://images.unsplash.com/photo-1517849845537-4d257902454a?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80" alt="Student" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h4 style="margin-bottom: 0.2rem;">Priya Singh</h4>
                <div style="color: var(--primary); font-weight: 700; font-size: 1.2rem; margin-bottom: 0.5rem;">96.8%</div>
                <p style="font-size: 0.8rem; color: var(--text-muted);">Class X</p>
                <span style="font-size: 0.7rem; background: #e8f5e9; color: #2e7d32; padding: 0.2rem 0.6rem; border-radius: 20px; display: inline-block; margin-top: 0.5rem;">Perfect 100 (Math)</span>
            </div>
            
             <!-- Student 4 -->
            <div class="glass" style="text-align: center; padding: 2rem; border-radius: var(--radius-md); transition: transform 0.3s ease;">
                <div style="width: 100px; height: 100px; margin: 0 auto 1rem; border-radius: 50%; overflow: hidden; border: 3px solid var(--secondary);">
                    <img src="https://images.unsplash.com/photo-1542909168-82c3e7fdca5c?ixlib=rb-1.2.1&auto=format&fit=crop&w=300&q=80" alt="Student" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h4 style="margin-bottom: 0.2rem;">Arjun Kumar</h4>
                <div style="color: var(--primary); font-weight: 700; font-size: 1.2rem; margin-bottom: 0.5rem;">National Gold</div>
                <p style="font-size: 0.8rem; color: var(--text-muted);">Athletics</p>
                <span style="font-size: 0.7rem; background: #f3e5f5; color: #7b1fa2; padding: 0.2rem 0.6rem; border-radius: 20px; display: inline-block; margin-top: 0.5rem;">Sports Champ</span>
            </div>
        </div>
    </x-section>

     <!-- FAQ Section -->
    <x-section class="bg-surface">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: start;">
            <div>
                <x-section-header title="Frequently Asked Questions" subtitle="Common questions from parents and students." align="left" />
                <p style="margin-bottom: 2rem; color: var(--text-muted);">
                    Can't find what you're looking for? Reach out to our admissions team directly.
                </p>
                <a href="{{ url('/contact') }}" class="btn btn-primary">Contact Us</a>
            </div>
            
            <div class="faq-container">
                <!-- FAQ 1 -->
                <details style="margin-bottom: 1rem; background: white; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm);">
                    <summary style="padding: 1.5rem; cursor: pointer; font-weight: 600; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                        What is the admission procedure?
                        <i class="fas fa-chevron-down text-primary" style="font-size: 0.8rem;"></i>
                    </summary>
                    <div style="padding: 0 1.5rem 1.5rem; color: var(--text-muted); line-height: 1.6;">
                        Our admission process involves an inquiry, a campus visit, an assessment for the student, and a final interaction with the Principal. You can start by filling the online inquiry form.
                    </div>
                </details>

                <!-- FAQ 2 -->
                <details style="margin-bottom: 1rem; background: white; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm);">
                    <summary style="padding: 1.5rem; cursor: pointer; font-weight: 600; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                        Does the school provide transport facilities?
                        <i class="fas fa-chevron-down text-primary" style="font-size: 0.8rem;"></i>
                    </summary>
                    <div style="padding: 0 1.5rem 1.5rem; color: var(--text-muted); line-height: 1.6;">
                        Yes, RLS International School provides a fleet of safe, GPS-enabled buses covering Karnal, Gharaunda, and surrounding villages.
                    </div>
                </details>

                <!-- FAQ 3 -->
                <details style="margin-bottom: 1rem; background: white; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm);">
                    <summary style="padding: 1.5rem; cursor: pointer; font-weight: 600; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                        What curriculum does the school follow?
                        <i class="fas fa-chevron-down text-primary" style="font-size: 0.8rem;"></i>
                    </summary>
                    <div style="padding: 0 1.5rem 1.5rem; color: var(--text-muted); line-height: 1.6;">
                        We follow the CBSE curriculum, integrated with modern teaching methodologies including project-based learning and digital assignments.
                    </div>
                </details>
                
                 <!-- FAQ 4 -->
                <details style="margin-bottom: 1rem; background: white; border-radius: var(--radius-md); overflow: hidden; box-shadow: var(--shadow-sm);">
                    <summary style="padding: 1.5rem; cursor: pointer; font-weight: 600; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                        Are there extracurricular activities?
                        <i class="fas fa-chevron-down text-primary" style="font-size: 0.8rem;"></i>
                    </summary>
                    <div style="padding: 0 1.5rem 1.5rem; color: var(--text-muted); line-height: 1.6;">
                        Absolutely! We offer a wide range of activities including Cricket, Basketball, Music, Dance, Dramatics, Robotics, and Debate clubs.
                    </div>
                </details>
            </div>
        </div>
    </x-section>

    <!-- Testimonials -->
    <x-section>
        <x-section-header title="Voices of RLS" />
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <x-bento-item>
                <div style="color: var(--primary); font-size: 2rem; margin-bottom: 1rem;">&ldquo;</div>
                <p style="font-style: italic; color: var(--text-main); margin-bottom: 1.5rem;">"The faculty really cares about each child's individual growth. It's more than just a school; it's a community."</p>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 50px; height: 50px; background: #ddd; border-radius: 50%; overflow: hidden;">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Parent">
                    </div>
                    <div>
                        <h5 style="margin-bottom: 0;">Sarah Jenkins</h5>
                        <p style="font-size: 0.8rem; color: var(--text-muted);">Parent, Grade 5</p>
                    </div>
                </div>
            </x-bento-item>
            
             <x-bento-item>
                <div style="color: var(--primary); font-size: 2rem; margin-bottom: 1rem;">&ldquo;</div>
                <p style="font-style: italic; color: var(--text-main); margin-bottom: 1.5rem;">"I found my passion for science here. The labs are amazing and the teachers push you to think critically."</p>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 50px; height: 50px; background: #ddd; border-radius: 50%; overflow: hidden;">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Student">
                    </div>
                    <div>
                        <h5 style="margin-bottom: 0;">David Chen</h5>
                        <p style="font-size: 0.8rem; color: var(--text-muted);">Alumni, Class of '24</p>
                    </div>
                </div>
            </x-bento-item>
            
             <x-bento-item>
                <div style="color: var(--primary); font-size: 2rem; margin-bottom: 1rem;">&ldquo;</div>
                <p style="font-style: italic; color: var(--text-main); margin-bottom: 1.5rem;">"The balance between academics and sports is perfect. RLS helps you become a well-rounded leader."</p>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <div style="width: 50px; height: 50px; background: #ddd; border-radius: 50%; overflow: hidden;">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Parent">
                    </div>
                    <div>
                        <h5 style="margin-bottom: 0;">Maria Rodriguez</h5>
                        <p style="font-size: 0.8rem; color: var(--text-muted);">Parent, Grade 10</p>
                    </div>
                </div>
            </x-bento-item>
        </div>
    </x-section>

    <!-- Newsletter -->
    <section style="background: var(--primary); padding: 5rem 0; color: white;">
        <div class="container text-center">
            <h2 style="color: white; margin-bottom: 1rem;">Stay Connected</h2>
            <p style="color: rgba(255,255,255,0.9); margin-bottom: 2.5rem; max-width: 500px; margin-left: auto; margin-right: auto;">Subscribe to our newsletter to receive updates on admissions, events, and school news.</p>
            
            <form style="max-width: 500px; margin: 0 auto; display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center;">
                <input type="email" placeholder="Enter your email address" style="flex: 1; min-width: 250px; padding: 1rem 1.5rem; border-radius: 50px; border: none; font-family: inherit; outline: none;">
                <button class="btn" style="background: var(--secondary); color: white; border: none;">Subscribe</button>
            </form>
        </div>
    </section>

    <!-- CTA -->
    <section style="background: var(--secondary); padding: 6rem 0; text-align: center; color: white;">
        <div class="container">
            <h2 style="color: white; margin-bottom: 1.5rem;">Ready to Join Us?</h2>
            <p style="color: rgba(255,255,255,0.8); margin-bottom: 2.5rem; font-size: 1.1rem;">Admissions for the 2026-2027 academic year are now open.</p>
            <a href="{{ url('/contact') }}" class="btn btn-primary" style="background: white; color: var(--primary);">Contact Admissions</a>
        </div>
    </section>
</x-layout>
