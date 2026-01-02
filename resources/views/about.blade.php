<x-layout title="Our Story">
    <!-- Hero -->
    <x-section class="bg-surface" style="padding-top: 150px;">
        <x-section-header title="Our Legacy" subtitle="Founded on the principles of integrity, innovation, and inclusivity." />
    </x-section>

    <x-section>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div>
                <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" alt="History" style="box-shadow: var(--shadow-lg); border-radius: var(--radius-lg);">
            </div>
            <div>
                <x-section-header title="Since 1995" align="left" />
                <p style="margin-bottom: 1.5rem; color: var(--text-muted);">RLS International School began as a small community initiative and has since blossomed into one of the region's most prestigious educational institutions. We have weathered changes, embraced technology, and remained steadfast in our commitment to student success.</p>
                <div style="display: flex; gap: 2rem;">
                    <div>
                        <h3 class="text-primary">30+</h3>
                        <p style="font-size: 0.9rem;">Years</p>
                    </div>
                    <div>
                        <h3 class="text-primary">5k+</h3>
                        <p style="font-size: 0.9rem;">Alumni</p>
                    </div>
                </div>
            </div>
        </div>
    </x-section>

    <x-section class="bg-surface">
        <div class="bento-grid" style="grid-template-rows: auto; grid-template-columns: repeat(2, 1fr);">
            <x-bento-item>
                <h3 class="text-primary">Our Mission</h3>
                <p>To cultivate a learning environment where every student feels valued, challenged, and inspired to contribute to the global community.</p>
            </x-bento-item>
            <x-bento-item>
                <h3 class="text-primary">Our Vision</h3>
                <p>To be the benchmark for educational excellence, fostering unparalleled academic and personal growth.</p>
            </x-bento-item>
        </div>
    </x-section>
</x-layout>
