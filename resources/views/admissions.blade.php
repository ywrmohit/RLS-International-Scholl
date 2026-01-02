<x-layout title="Admissions">
    <x-section style="padding-top: 150px; background: linear-gradient(to right, #F8F9FA, #FFFFFF);">
        <x-section-header title="Join RLS International" subtitle="We are excited to welcome new families to our community. Begin your journey today." />
    </x-section>

    <x-section>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem;">
            <!-- Process Steps -->
            <div>
                <h2 style="margin-bottom: 2rem;">How to Apply</h2>
                
                <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
                    <div style="width: 40px; height: 40px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">1</div>
                    <div>
                        <h4>Submit Inquiry</h4>
                        <p style="color: var(--text-muted);">Fill out the form on this page or visit us to register your interest.</p>
                    </div>
                </div>
                
                 <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
                    <div style="width: 40px; height: 40px; background: var(--secondary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">2</div>
                    <div>
                        <h4>Campus Tour & Application</h4>
                        <p style="color: var(--text-muted);">Visit our state-of-the-art campus and submit the formal application.</p>
                    </div>
                </div>
                
                 <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
                    <div style="width: 40px; height: 40px; background: var(--secondary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">3</div>
                    <div>
                        <h4>Assessment</h4>
                        <p style="color: var(--text-muted);">A comprehensive assessment to understand your child's learning needs.</p>
                    </div>
                </div>
                
                 <div style="display: flex; gap: 1.5rem; margin-bottom: 2rem;">
                    <div style="width: 40px; height: 40px; background: var(--secondary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; flex-shrink: 0;">4</div>
                    <div>
                        <h4>Enrollment</h4>
                        <p style="color: var(--text-muted);">Welcome to the family! Complete the enrollment formalities.</p>
                    </div>
                </div>
            </div>

            <!-- Inquiry Form -->
            <div class="glass" style="padding: 2.5rem; border-radius: var(--radius-lg);">
                <h3 style="margin-bottom: 1.5rem;">Inquiry Form</h3>
                <form action="#">
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Parent Name</label>
                        <input type="text" placeholder="John Doe" style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; font-family: inherit;">
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Email Address</label>
                        <input type="email" placeholder="john@example.com" style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; font-family: inherit;">
                    </div>
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Phone</label>
                        <input type="tel" placeholder="+1 (555) 000-0000" style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; font-family: inherit;">
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Interested Grade</label>
                        <select style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; background: white;">
                            <option>Kindergarten</option>
                            <option>Primary School</option>
                            <option>Middle School</option>
                            <option>High School</option>
                        </select>
                    </div>
                    
                    <button type="button" class="btn btn-primary" style="width: 100%; justify-content: center;">Submit Inquiry</button>
                </form>
            </div>
        </div>
    </x-section>
</x-layout>
