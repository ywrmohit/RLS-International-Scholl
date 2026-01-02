<x-layout title="Academics">
    <x-section style="padding-top: 150px;">
        <x-section-header title="Academic Pathways" />
        
        <div style="display: grid; gap: 3rem;">
            <!-- Primary -->
            <x-bento-item style="flex-direction: row; gap: 2rem; align-items: center; border: none; box-shadow: none; background: transparent;">
                <div style="flex: 1;">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3" alt="Primary" style="height: 300px; object-fit: cover; width: 100%; box-shadow: var(--shadow-md); border-radius: var(--radius-md);">
                </div>
                <div style="flex: 1;">
                    <span style="color: var(--primary); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Grades K-5</span>
                    <h2 style="margin-top: 0.5rem;">Primary Years</h2>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Building a strong foundation through curiosity and play. We focus on literacy, numeracy, and social-emotional learning.</p>
                    <ul style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                        <li><i class="fas fa-check text-primary"></i> Inquiry-based learning</li>
                        <li><i class="fas fa-check text-primary"></i> Arts & Crafts</li>
                        <li><i class="fas fa-check text-primary"></i> Digital Literacy</li>
                    </ul>
                </div>
            </x-bento-item>

            <!-- Middle -->
            <x-bento-item style="flex-direction: row-reverse; gap: 2rem; align-items: center; border: none; box-shadow: none; background: transparent;">
                <div style="flex: 1;">
                    <img src="https://images.unsplash.com/photo-1427504746696-ea5abd7dfe5d?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3" alt="Middle" style="height: 300px; object-fit: cover; width: 100%; box-shadow: var(--shadow-md); border-radius: var(--radius-md);">
                </div>
                <div style="flex: 1;">
                    <span style="color: var(--primary); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Grades 6-8</span>
                    <h2 style="margin-top: 0.5rem;">Middle Years</h2>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Fostering independence and critical thinking as students explore complex subjects and discover their passions.</p>
                    <ul style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                        <li><i class="fas fa-check text-primary"></i> STEM Projects</li>
                        <li><i class="fas fa-check text-primary"></i> Foreign Languages</li>
                        <li><i class="fas fa-check text-primary"></i> Debate & Public Speaking</li>
                    </ul>
                </div>
            </x-bento-item>
            
            <!-- Senior -->
            <x-bento-item style="flex-direction: row; gap: 2rem; align-items: center; border: none; box-shadow: none; background: transparent;">
                <div style="flex: 1;">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=800&auto=format&fit=crop&q=60&ixlib=rb-4.0.3" alt="Senior" style="height: 300px; object-fit: cover; width: 100%; box-shadow: var(--shadow-md); border-radius: var(--radius-md);">
                </div>
                <div style="flex: 1;">
                    <span style="color: var(--primary); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;">Grades 9-12</span>
                    <h2 style="margin-top: 0.5rem;">Senior Years</h2>
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Preparing leaders for university and beyond. Specialized streams and rigorous preparation for board exams.</p>
                    <ul style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                        <li><i class="fas fa-check text-primary"></i> Advanced Placement</li>
                        <li><i class="fas fa-check text-primary"></i> Career Counseling</li>
                        <li><i class="fas fa-check text-primary"></i> University Prep</li>
                    </ul>
                </div>
            </x-bento-item>
        </div>
    </x-section>
</x-layout>
