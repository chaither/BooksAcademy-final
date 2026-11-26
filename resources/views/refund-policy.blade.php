@extends('layouts.web')

@section('title', 'Refund & Cancellation Policy — Books Academy')
@section('meta_title', 'Refund & Cancellation Policy — Books Academy LLC')
@section('meta_description', 'Read the Refund & Cancellation Policy for Books Academy LLC, including customized services, cancellation requests, refund eligibility, and processing details.')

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
            REFUND &amp; CANCELLATION POLICY
        </h1>
        <p class="mt-6 text-base sm:text-lg text-slate-300 max-w-3xl mx-auto leading-relaxed">
            Books Academy LLC values its clients and is committed to providing clear service expectations, transparent communication, and fair handling of refund and cancellation requests.
        </p>
    </section>

    <!-- Policy Document Card -->
    <section class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
        <div class="rounded-2xl bg-[#0B0F17] border border-[#C4A052]/25 shadow-[0_20px_60px_rgba(0,0,0,0.65)] overflow-hidden">
            <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-[#C4A052] to-transparent"></div>

            <div class="p-6 sm:p-10 md:p-12 space-y-8 text-base leading-relaxed text-slate-300">
                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">1. Customized Services</h2>
                    <p>Our services may include book marketing, publicity, rebranding, promotional campaigns, consultations, and other customized services.</p>
                    <p>Because many services are planned or performed specifically for individual clients, fulfillment may begin shortly after an order is confirmed and payment is received.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">2. Cancellation Requests</h2>
                    <p>Clients who wish to cancel an order must submit their request in writing through our official contact channels.</p>
                    <p>Cancellation requests will be reviewed based on the applicable service agreement, project status, work completed, and any relevant costs or commitments already made.</p>
                    <p>Submitting a cancellation request does not automatically guarantee a full refund.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">3. Refund Eligibility</h2>
                    <p>Refund requests are evaluated individually and in accordance with the signed agreement and applicable law.</p>
                    <p>Depending on the circumstances, an eligible refund may take into account:</p>
                    <ul class="list-disc pl-6 space-y-1.5 text-slate-300 marker:text-[#C4A052]">
                        <li>Services not yet performed.</li>
                        <li>Work already completed.</li>
                        <li>Deliverables already provided.</li>
                        <li>Project preparation or resources already committed.</li>
                        <li>Applicable third-party expenses, where disclosed and permitted.</li>
                        <li>The specific terms of the client&rsquo;s service agreement.</li>
                    </ul>
                    <p>Where a project has not started and no non-recoverable costs or commitments have been incurred, the client&rsquo;s refund request will be evaluated accordingly.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">4. Services Already Performed</h2>
                    <p>Services that have already been performed, delivered, or completed may not be refundable to the extent permitted by the applicable agreement and law.</p>
                    <p>If a project is partially completed at the time a cancellation request is received, Books Academy LLC will review the work completed and the remaining unfulfilled services to determine the appropriate resolution.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">5. Delays and Project Concerns</h2>
                    <p>If a client experiences a delay or concern regarding a service, we encourage the client to contact us promptly.</p>
                    <p>We will review the concern, provide an update regarding project status, and work toward a reasonable resolution. Depending on the situation, a resolution may include completing outstanding work, adjusting the fulfillment schedule, or issuing an eligible refund.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">6. How to Request a Refund</h2>
                    <p>Please contact Books Academy LLC through the contact details listed on our official website and provide:</p>
                    <ul class="list-disc pl-6 space-y-1.5 text-slate-300 marker:text-[#C4A052]">
                        <li>Full name</li>
                        <li>Order or invoice number</li>
                        <li>Date of purchase</li>
                        <li>Service or package purchased</li>
                        <li>Reason for the refund or cancellation request</li>
                    </ul>
                    <p>We may request additional information to properly review the request.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">7. Refund Processing</h2>
                    <p>Once a refund has been approved, it will be issued to the original payment method where reasonably possible.</p>
                    <p>The time it takes for the refund to appear in the client&rsquo;s account depends on the payment processor, bank, and card issuer. Books Academy LLC cannot control the time required for a financial institution to post a refund.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">8. Payment Disputes</h2>
                    <p>Clients are encouraged to contact Books Academy LLC directly if they have questions regarding a charge, project, deliverable, or billing concern. We will make reasonable efforts to address the matter promptly and transparently.</p>
                    <p>Clients retain any rights available to them under applicable law and their card issuer&rsquo;s dispute procedures.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">9. Contact</h2>
                    <p>Refund, cancellation, and billing inquiries may be submitted through the official contact information published at:</p>
                    <p>
                        <a href="https://booksacademy.net/" target="_blank" rel="noopener noreferrer"
                            class="text-[#C4A052] hover:text-[#E5D3B3] underline underline-offset-4 transition-colors font-medium">
                            https://booksacademy.net/
                        </a>
                    </p>
                    <p>Books Academy LLC is committed to handling client concerns professionally and reviewing refund requests fairly in accordance with the applicable agreement and law.</p>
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
