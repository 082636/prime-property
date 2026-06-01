@extends('layouts.public')

@section('title', 'Tentang Kami')

@section('content')
<!-- Hero Section -->
<section class="relative h-[707px] flex items-center justify-center overflow-hidden">
    <img class="absolute inset-0 w-full h-full object-cover grayscale-[0.2]" src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1600&q=85" alt="Modern skyscraper">
    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
    <div class="relative z-10 text-center px-4">
        <span class="text-[#e4c278] uppercase tracking-[0.3em] text-[12px] font-semibold mb-4 block">Legacy of Excellence</span>
        <h1 class="text-white text-[48px] leading-[1.1] tracking-[-0.02em] font-semibold max-w-[800px] mx-auto">Elevating the Art of High-End Living</h1>
    </div>
</section>

<!-- Company Profile Section -->
<section class="py-16 px-[48px] max-w-[1440px] mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
        <div class="md:col-span-5 space-y-4">
            <h2 class="text-[32px] leading-[1.2] tracking-[-0.02em] font-semibold">Where Heritage Meets Modern Precision</h2>
            <p class="text-[#444748] text-[16px] leading-[1.6]">Founded on the principles of architectural integrity and financial rigor, Prime Property Enterprise represents the pinnacle of luxury real estate. For over four decades, we have curated an exclusive portfolio that transcends traditional property investment, treating every estate as a unique masterpiece of modern engineering.</p>
            <p class="text-[#444748] text-[16px] leading-[1.6]">Our approach is technical, data-driven, yet deeply rooted in the traditions of bespoke service. We don't just sell property; we orchestrate legacy assets for the world's most discerning families and institutions.</p>
        </div>
        <div class="md:col-span-7 grid grid-cols-2 gap-4 h-[500px]">
            <div class="rounded-xl overflow-hidden relative group">
                <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800&q=85" alt="Luxury living room">
            </div>
            <div class="space-y-4">
                <div class="h-1/2 rounded-xl overflow-hidden relative group">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://images.unsplash.com/photo-1600573472550-8090b5e0745e?w=800&q=85" alt="Marble and bronze details">
                </div>
                <div class="h-[calc(50%-16px)] rounded-xl overflow-hidden relative group">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" src="https://images.unsplash.com/photo-1600566753086-00f18f6bae34?w=800&q=85" alt="Architectural plans">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="bg-[#eeeeee] py-16">
    <div class="max-w-[1440px] mx-auto px-[48px]">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 bg-white p-10 border border-[#c4c7c7] rounded-xl flex flex-col justify-between">
                <div>
                    <span class="text-[#745b1b] uppercase tracking-widest text-[12px] font-semibold mb-4 block">Our Vision</span>
                    <h3 class="text-[32px] leading-[1.2] tracking-[-0.02em] font-semibold mb-6">To redefine the global standard of architectural excellence and sustainable luxury.</h3>
                </div>
                <p class="text-[#444748] text-[16px] leading-[1.6] max-w-2xl">We envision a world where luxury is not defined by excess, but by the perfect harmony of form, function, and environmental stewardship. Prime Property aims to be the silent architect behind the world's most significant private estates.</p>
            </div>
            <div class="bg-[#1a1a1a] text-white p-10 rounded-xl flex flex-col justify-center text-center">
                <span class="text-[#e4c278] uppercase tracking-widest text-[12px] font-semibold mb-4 block">Our Mission</span>
                <p class="text-[18px] font-semibold italic leading-[1.4]">"To provide an uncompromising platform for the acquisition and preservation of generational wealth through architectural mastery."</p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-16 px-[48px] max-w-[1440px] mx-auto">
    <div class="text-center mb-16">
        <h2 class="text-[32px] leading-[1.2] tracking-[-0.02em] font-semibold mb-2">The Pillars of Prime</h2>
        <p class="text-[#444748] max-w-[600px] mx-auto">Guided by a philosophy of precision and absolute discretion.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
        <div class="group">
            <div class="w-16 h-16 bg-[#f3f3f3] flex items-center justify-center rounded mb-6 group-hover:bg-[#ffdc8e] transition-colors duration-300">
                <span class="material-symbols-outlined text-[#C9A961] text-[32px]">verified_user</span>
            </div>
            <h4 class="text-[18px] font-semibold mb-4">Absolute Integrity</h4>
            <p class="text-[#444748] text-[14px] leading-[1.5]">Honesty is our foundational asset. We operate with radical transparency in every transaction, ensuring trust is built over decades, not days.</p>
        </div>
        <div class="group">
            <div class="w-16 h-16 bg-[#f3f3f3] flex items-center justify-center rounded mb-6 group-hover:bg-[#ffdc8e] transition-colors duration-300">
                <span class="material-symbols-outlined text-[#C9A961] text-[32px]">architecture</span>
            </div>
            <h4 class="text-[18px] font-semibold mb-4">Architectural Rigor</h4>
            <p class="text-[#444748] text-[14px] leading-[1.5]">We value the science of structure. Every property in our portfolio must meet rigorous standards of engineering and aesthetic balance.</p>
        </div>
        <div class="group">
            <div class="w-16 h-16 bg-[#f3f3f3] flex items-center justify-center rounded mb-6 group-hover:bg-[#ffdc8e] transition-colors duration-300">
                <span class="material-symbols-outlined text-[#C9A961] text-[32px]">visibility_off</span>
            </div>
            <h4 class="text-[18px] font-semibold mb-4">Unseen Luxury</h4>
            <p class="text-[#444748] text-[14px] leading-[1.5]">Luxury should be effortless and quiet. We focus on the details that are felt rather than seen, from acoustic engineering to seamless tech integration.</p>
        </div>
        <div class="group">
            <div class="w-16 h-16 bg-[#f3f3f3] flex items-center justify-center rounded mb-6 group-hover:bg-[#ffdc8e] transition-colors duration-300">
                <span class="material-symbols-outlined text-[#C9A961] text-[32px]">public</span>
            </div>
            <h4 class="text-[18px] font-semibold mb-4">Future Heritage</h4>
            <p class="text-[#444748] text-[14px] leading-[1.5]">We curate properties that will stand the test of time, both physically and culturally, ensuring they remain relevant for generations to come.</p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="mb-16 px-[48px] max-w-[1440px] mx-auto">
    <div class="bg-[#e2e2e2] rounded-xl p-16 text-center flex flex-col items-center">
        <h2 class="text-[32px] md:text-[48px] leading-[1.1] tracking-[-0.02em] font-semibold mb-6">Begin Your Journey</h2>
        <p class="text-[#444748] max-w-[500px] mb-10">Consult with our Senior Partners for a private viewing of our off-market portfolio.</p>
        <div class="flex flex-col md:flex-row gap-4">
            <a href="{{ route('contact') }}" class="bg-[#1a1a1a] text-white px-10 py-4 text-[12px] font-semibold tracking-[0.05em] uppercase rounded transition-all hover:opacity-90 active:scale-95">Inquiry Portfolio</a>
            <a href="{{ route('contact') }}" class="border border-[#1a1a1a] text-[#1a1a1a] px-10 py-4 text-[12px] font-semibold tracking-[0.05em] uppercase rounded transition-all hover:bg-[#1a1a1a] hover:text-white active:scale-95">Our Process</a>
        </div>
    </div>
</section>
@endsection
