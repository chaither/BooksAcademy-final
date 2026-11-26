@extends('layouts.web')

@section('title', 'Terms & Conditions — Books Academy')
@section('meta_title', 'Terms & Conditions — Books Academy LLC')
@section('meta_description', 'Read the Terms & Conditions for Books Academy LLC, covering our services, orders, payment, fulfillment, client responsibilities, and intellectual property.')

@section('content')
<div class="min-h-screen bg-[#06080b] text-[#F8F5EE] relative overflow-hidden">
    <!-- Subtle Background Glow -->
    <div class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 w-[900px] h-[420px] rounded-full bg-[#C4A052]/10 blur-[140px]"></div>

    <!-- Header Section -->
    <section class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 sm:pt-20 pb-10 text-center">
        <div class="inline-flex items-center justify-center gap-4 mb-5">
            <span class="h-[1px] w-10 bg-[#C4A052]"></span>
            <span class="text-xs font-bold uppercase tracking-[0.28em] text-[#C4A052]">Books Academy LLC</span>
            <span class="h-[1px] w-10 bg-[#C4A052]"></span>
        </div>
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-serif font-semibold text-[#F8F5EE] tracking-wide">
            TERMS AND CONDITIONS
        </h1>
        <p class="mt-6 text-base sm:text-lg text-slate-300 max-w-3xl mx-auto leading-relaxed">
            Please review these Terms &amp; Conditions carefully before accessing our website, purchasing our services, or entering into a service agreement with Books Academy LLC.
        </p>
    </section>

    <!-- Policy Document Card -->
    <section class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
        <div class="rounded-2xl bg-[#0B0F17] border border-[#C4A052]/25 shadow-[0_20px_60px_rgba(0,0,0,0.65)] overflow-hidden">
            <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-[#C4A052] to-transparent"></div>

            <div class="p-6 sm:p-10 md:p-12 space-y-8 text-base leading-relaxed text-slate-300">
                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">1. Acceptance of Terms</h2>
                    <p>By accessing our website, contacting Books Academy LLC, purchasing our services, or entering into a service agreement with us, you agree to these Terms &amp; Conditions. If you do not agree, please refrain from purchasing or using our services.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">2. Our Services</h2>
                    <p>Books Academy LLC provides professional book marketing, promotional services, book rebranding, publicity, marketing consultation, and related services to authors, book owners, and clients.</p>
                    <p>Services may vary depending on the package or custom arrangement purchased. The specific scope, deliverables, fees, and estimated timelines will be communicated through the applicable proposal, invoice, or written agreement.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">3. Orders and Payment</h2>
                    <p>Orders are subject to confirmation and acceptance by Books Academy LLC. Clients agree to pay the fees specified in their proposals, invoices, or service agreements. Payment terms, installment arrangements, and applicable fees will be communicated before or at the time of purchase.</p>
                    <p>Clients are responsible for providing accurate billing and contact information and for ensuring that payments are authorized.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">4. Service Fulfillment</h2>
                    <p>Services are performed according to the agreed scope of work. Fulfillment may involve project preparation, marketing materials, promotional activities, consultations, campaign coordination, reports, and other deliverables, depending on the service purchased.</p>
                    <p>Estimated timelines are provided where applicable. Timelines may be affected by project complexity, client approvals, missing information, third-party coordination, or other circumstances outside our reasonable control.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">5. Client Responsibilities</h2>
                    <p>Clients agree to:</p>
                    <ul class="list-disc pl-6 space-y-1.5 marker:text-[#C4A052]">
                        <li>Provide accurate information and materials necessary for the project.</li>
                        <li>Ensure they have the rights or permissions to submit materials for use.</li>
                        <li>Respond to requests for approvals, clarification, or information in a reasonable timeframe.</li>
                        <li>Review deliverables and notify us of concerns within a reasonable timeframe.</li>
                        <li>Refrain from submitting unlawful, misleading, infringing, or unauthorized materials.</li>
                    </ul>
                    <p>Delays caused by incomplete information or delayed client responses may affect fulfillment schedules.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">6. Marketing Results</h2>
                    <p>Books Academy LLC provides professional marketing, promotional, publicity, and related services. We do not guarantee specific book sales, bestseller rankings, revenue, audience engagement, bookstore orders, media coverage, or other commercial outcomes unless a specific guarantee is expressly stated in a signed written agreement.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">7. Cancellations and Refunds</h2>
                    <p>Cancellation and refund requests are handled in accordance with our <a href="{{ route('refund-policy') }}" class="text-[#C4A052] hover:text-[#E5D3B3] underline underline-offset-4 transition-colors">Refund Policy</a> and the applicable signed service agreement. The amount of any eligible refund may depend on the services already performed, deliverables completed, third-party costs incurred where applicable, and the terms of the client&rsquo;s agreement.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">8. Intellectual Property</h2>
                    <p>Clients retain ownership of their original books, manuscripts, and materials, subject to any separate written agreement. Ownership and usage rights for marketing materials, creative work, designs, campaign assets, and other deliverables are governed by the applicable service agreement and any additional written terms. Clients may not use third-party copyrighted materials without appropriate permission.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">9. Communication</h2>
                    <p>We may communicate with clients by email and other contact channels provided during onboarding or purchase. Clients are responsible for keeping their contact information current and checking communications relating to their projects.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">10. Limitation of Liability</h2>
                    <p>To the extent permitted by applicable law, Books Academy LLC shall not be responsible for indirect or consequential losses arising from marketing outcomes, third-party platforms, bookstore decisions, audience behavior, or circumstances beyond our reasonable control. Nothing in these Terms excludes liability that cannot legally be excluded.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">11. Privacy</h2>
                    <p>We collect, use, and safeguard customer information in accordance with our <a href="{{ route('privacy-policy') }}" class="text-[#C4A052] hover:text-[#E5D3B3] underline underline-offset-4 transition-colors">Privacy Policy</a>.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">12. Changes to These Terms</h2>
                    <p>We may update these Terms &amp; Conditions from time to time. Updated terms will be published on our website with a revised effective date. Changes will not retroactively alter an existing signed agreement unless legally permitted or agreed upon.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">13. Contact</h2>
                    <p>For questions regarding these Terms &amp; Conditions, services, or orders, please contact Books Academy LLC through the contact information published on our official website.</p>
                    <p>
                        Website:
                        <a href="https://booksacademy.net/" target="_blank" rel="noopener noreferrer"
                            class="text-[#C4A052] hover:text-[#E5D3B3] underline underline-offset-4 transition-colors font-medium">
                            https://booksacademy.net/
                        </a>
                    </p>
                    <p>By placing an order, you acknowledge that you have reviewed and agreed to the applicable terms and service conditions.</p>
                </section>

                <div class="pt-6 border-t border-[#C4A052]/20 flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ url('/') }}"
                        class="inline-flex items-center gap-2 text-sm font-medium text-slate-300 hover:text-[#C4A052] transition-colors">
                        &larr; Back to Home
                    </a>
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg bg-[#C4A052] hover:bg-[#b08d42] text-[#06080b] text-xs font-bold uppercase tracking-wider transition-colors">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
