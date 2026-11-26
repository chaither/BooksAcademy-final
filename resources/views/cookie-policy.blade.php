@extends('layouts.web')

@section('title', 'Cookie Policy — Books Academy')
@section('meta_title', 'Cookie Policy — Books Academy LLC')
@section('meta_description', 'Read the Cookie Policy for Books Academy LLC, explaining what cookies are, how we use them, and how visitors can manage their cookie preferences.')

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
            COOKIE POLICY
        </h1>
        <p class="mt-6 text-base sm:text-lg text-slate-300 max-w-3xl mx-auto leading-relaxed">
            This Cookie Policy explains what cookies are, how Books Academy LLC may use them, and how visitors can manage their cookie preferences.
        </p>
    </section>

    <!-- Policy Document Card -->
    <section class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
        <div class="rounded-2xl bg-[#0B0F17] border border-[#C4A052]/25 shadow-[0_20px_60px_rgba(0,0,0,0.65)] overflow-hidden">
            <div class="h-[2px] w-full bg-gradient-to-r from-transparent via-[#C4A052] to-transparent"></div>

            <div class="p-6 sm:p-10 md:p-12 space-y-8 text-base leading-relaxed text-slate-300">
                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">1. Introduction</h2>
                    <p>Books Academy LLC uses cookies and similar technologies on its website to improve website functionality, understand visitor activity, enhance user experience, and support the operation of our online services.</p>
                    <p>This Cookie Policy explains what cookies are, how we may use them, and how visitors can manage their cookie preferences.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">2. What Are Cookies?</h2>
                    <p>Cookies are small text files stored on your computer, smartphone, tablet, or other internet-connected device when you visit a website.</p>
                    <p>They help websites recognize returning visitors, remember certain preferences, improve navigation, and collect information about how visitors interact with website pages.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-4">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">3. Types of Cookies We May Use</h2>

                    <div class="space-y-1.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#C4A052]">A. Essential Cookies</h3>
                        <p>These cookies are necessary for the basic operation and security of our website. They may support website navigation, security features, and essential functionality.</p>
                    </div>

                    <div class="space-y-1.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#C4A052]">B. Functional Cookies</h3>
                        <p>These cookies help remember visitor preferences and settings to provide a more convenient browsing experience.</p>
                    </div>

                    <div class="space-y-1.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#C4A052]">C. Analytics and Performance Cookies</h3>
                        <p>These cookies may collect information about how visitors use our website, including pages visited, browsing activity, and general website performance. This information helps us understand and improve our website.</p>
                    </div>

                    <div class="space-y-1.5">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-[#C4A052]">D. Marketing and Advertising Cookies</h3>
                        <p>Where implemented, these cookies may help measure promotional activities, understand visitor interactions with marketing content, and support relevant advertising.</p>
                    </div>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">4. How We Use Cookies</h2>
                    <p>Books Academy LLC may use cookies and similar technologies to:</p>
                    <ul class="list-disc pl-6 space-y-1.5 marker:text-[#C4A052]">
                        <li>Maintain website functionality and security.</li>
                        <li>Improve website navigation and performance.</li>
                        <li>Understand visitor traffic and website usage.</li>
                        <li>Remember certain preferences and settings.</li>
                        <li>Evaluate the effectiveness of promotional activities.</li>
                        <li>Improve the overall experience of website visitors.</li>
                    </ul>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">5. Third-Party Cookies</h2>
                    <p>Some cookies may be placed by third-party services integrated into our website.</p>
                    <p>These may include website analytics providers, embedded content providers, advertising platforms, or other technology services.</p>
                    <p>Third-party providers may process information according to their own privacy policies and cookie practices. Books Academy LLC does not control all cookies placed by external providers.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">6. Managing Cookie Preferences</h2>
                    <p>Visitors can manage or disable cookies through their internet browser settings.</p>
                    <p>Most browsers allow users to:</p>
                    <ul class="list-disc pl-6 space-y-1.5 marker:text-[#C4A052]">
                        <li>View stored cookies.</li>
                        <li>Delete existing cookies.</li>
                        <li>Block certain or all cookies.</li>
                        <li>Receive notifications when cookies are being placed.</li>
                    </ul>
                    <p>Please note that disabling certain cookies may affect the functionality or performance of some website features.</p>
                    <p>Where required by applicable law, we will provide an appropriate cookie consent mechanism before placing non-essential cookies.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">7. Data and Privacy</h2>
                    <p>Information collected through cookies may include device information, browser type, IP address, pages visited, and website interaction data.</p>
                    <p>Our collection and use of personal information through cookies are also governed by our <a href="{{ route('privacy-policy') }}" class="text-[#C4A052] hover:text-[#E5D3B3] underline underline-offset-4 transition-colors">Privacy Policy</a>.</p>
                    <p>We do not sell personal information collected through cookies in exchange for money.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">8. Updates to This Cookie Policy</h2>
                    <p>Books Academy LLC may update this Cookie Policy from time to time to reflect changes in website technology, business practices, third-party services, or applicable legal requirements.</p>
                    <p>Any updates will be published on this page with a revised effective date.</p>
                </section>

                <div class="h-px bg-[#C4A052]/15"></div>

                <section class="space-y-3">
                    <h2 class="text-xl sm:text-2xl font-serif font-semibold text-[#E5D3B3]">9. Contact Information</h2>
                    <p>For questions or concerns regarding this Cookie Policy or our website privacy practices, please contact Books Academy LLC through the contact information published on our official website.</p>
                    <p>
                        Website:
                        <a href="https://booksacademy.net/" target="_blank" rel="noopener noreferrer"
                            class="text-[#C4A052] hover:text-[#E5D3B3] underline underline-offset-4 transition-colors font-medium">
                            https://booksacademy.net/
                        </a>
                    </p>
                    <p>Books Academy LLC is committed to maintaining transparency regarding website technologies and respecting the privacy preferences of its visitors.</p>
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
