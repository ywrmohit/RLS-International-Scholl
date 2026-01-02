<x-layout title="Mandatory Disclosure">
    <x-section style="padding-top: 150px;">
        <x-section-header title="Mandatory Disclosure" subtitle="Information required by CBSE / Regulatory Authorities" />

        <div class="glass" style="padding: 2rem; border-radius: var(--radius-lg); overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 600px;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--primary); text-align: left;">
                        <th style="padding: 1rem; color: var(--secondary);">S.No</th>
                        <th style="padding: 1rem; color: var(--secondary);">Information</th>
                        <th style="padding: 1rem; color: var(--secondary);">Details</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid var(--light-gray);">
                        <td style="padding: 1rem; font-weight: 600;">1</td>
                        <td style="padding: 1rem;">Name of the School</td>
                        <td style="padding: 1rem; color: var(--text-muted);">RLS International School</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--light-gray);">
                        <td style="padding: 1rem; font-weight: 600;">2</td>
                        <td style="padding: 1rem;">Affiliation No.</td>
                        <td style="padding: 1rem; color: var(--text-muted);">12345678</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--light-gray);">
                        <td style="padding: 1rem; font-weight: 600;">3</td>
                        <td style="padding: 1rem;">School Code</td>
                        <td style="padding: 1rem; color: var(--text-muted);">AB1234</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--light-gray);">
                        <td style="padding: 1rem; font-weight: 600;">4</td>
                        <td style="padding: 1rem;">Complete Address</td>
                        <td style="padding: 1rem; color: var(--text-muted);">123 Education Lane, Academic City, State - 110001</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--light-gray);">
                        <td style="padding: 1rem; font-weight: 600;">5</td>
                        <td style="padding: 1rem;">Principal Name & Qualification</td>
                        <td style="padding: 1rem; color: var(--text-muted);">Dr. Sarah Smith, M.A., B.Ed, Ph.D</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--light-gray);">
                        <td style="padding: 1rem; font-weight: 600;">6</td>
                        <td style="padding: 1rem;">School Email ID</td>
                        <td style="padding: 1rem; color: var(--text-muted);">info@rls.edu</td>
                    </tr>
                    <tr style="border-bottom: 1px solid var(--light-gray);">
                        <td style="padding: 1rem; font-weight: 600;">7</td>
                        <td style="padding: 1rem;">Contact Details</td>
                        <td style="padding: 1rem; color: var(--text-muted);">+1 (555) 123-4567</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 3rem; display: grid; gap: 2rem; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
            <x-bento-item>
                <h4 class="text-primary">Documents</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 0.5rem;">
                        <a href="{{ asset('documents/affiliation_letter.pdf') }}" target="_blank" style="color: var(--secondary); text-decoration: underline;">
                            <i class="fas fa-file-pdf" style="color: #e74c3c; margin-right: 5px;"></i> Copies of Affiliation Letters
                        </a>
                    </li>
                    <li style="margin-bottom: 0.5rem;">
                        <a href="{{ asset('documents/society_registration.pdf') }}" target="_blank" style="color: var(--secondary); text-decoration: underline;">
                            <i class="fas fa-file-pdf" style="color: #e74c3c; margin-right: 5px;"></i> Society Registration Certificate
                        </a>
                    </li>
                    <li style="margin-bottom: 0.5rem;">
                        <a href="{{ asset('documents/noc.pdf') }}" target="_blank" style="color: var(--secondary); text-decoration: underline;">
                            <i class="fas fa-file-pdf" style="color: #e74c3c; margin-right: 5px;"></i> No Objection Certificate (NOC)
                        </a>
                    </li>
                    <li style="margin-bottom: 0.5rem;">
                        <a href="{{ asset('documents/building_plan.pdf') }}" target="_blank" style="color: var(--secondary); text-decoration: underline;">
                            <i class="fas fa-file-pdf" style="color: #e74c3c; margin-right: 5px;"></i> Approved Building Plan
                        </a>
                    </li>
                    <li style="margin-bottom: 0.5rem;">
                        <a href="{{ asset('documents/building_plan_map.pdf') }}" target="_blank" style="color: var(--secondary); text-decoration: underline;">
                            <i class="fas fa-file-pdf" style="color: #e74c3c; margin-right: 5px;"></i> Approved Building Plan (Map of Building)
                        </a>
                    </li>
                </ul>
            </x-bento-item>
            
             <x-bento-item>
                <h4 class="text-primary">Academic</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 0.5rem;">
                        <a href="{{ asset('documents/fee_structure.pdf') }}" target="_blank" style="color: var(--secondary); text-decoration: underline;">
                            <i class="fas fa-file-pdf" style="color: #e74c3c; margin-right: 5px;"></i> Fee Structure
                        </a>
                    </li>
                    <li style="margin-bottom: 0.5rem;">
                        <a href="{{ asset('documents/academic_calendar.pdf') }}" target="_blank" style="color: var(--secondary); text-decoration: underline;">
                            <i class="fas fa-file-pdf" style="color: #e74c3c; margin-right: 5px;"></i> Annual Academic Calendar
                        </a>
                    </li>
                    <li style="margin-bottom: 0.5rem;">
                        <a href="{{ asset('documents/smc_list.pdf') }}" target="_blank" style="color: var(--secondary); text-decoration: underline;">
                            <i class="fas fa-file-pdf" style="color: #e74c3c; margin-right: 5px;"></i> List of School Management Committee
                        </a>
                    </li>
                </ul>
            </x-bento-item>
        </div>
    </x-section>
</x-layout>
