@extends('layouts.public')

@section('title', 'Hubungi Kami')

@section('content')
<section class="pt-12 pb-24 px-[16px] md:px-[48px] max-w-[1440px] mx-auto">
    <!-- Header -->
    <header class="mb-16">
        <h1 class="text-[48px] leading-[1.1] tracking-[-0.02em] font-semibold text-[#1a1a1a] mb-4">Connect with our <br>Enterprise Team</h1>
        <p class="text-[16px] leading-[1.6] text-[#444748] max-w-2xl">Expert consultation for high-value real estate portfolios. Our senior partners are available for private viewings and strategic investment planning.</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Contact Info Cards -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white border border-[#c4c7c7] p-6 rounded-lg transition-all hover:border-[#1a1a1a] group">
                <div class="flex items-start gap-4">
                    <div class="p-2 bg-[#e8e8e8] rounded flex items-center justify-center group-hover:bg-[#1a1a1a] group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined">call</span>
                    </div>
                    <div>
                        <p class="text-[12px] font-semibold tracking-[0.05em] uppercase text-[#444748] mb-1">Direct Line</p>
                        <h3 class="text-[18px] font-semibold text-[#1a1a1a]">(021) 1234-5678</h3>
                        <p class="text-[14px] text-[#444748] mt-1">Mon - Fri, 9am - 6pm</p>
                    </div>
                </div>
            </div>
            <div class="bg-white border border-[#c4c7c7] p-6 rounded-lg transition-all hover:border-[#1a1a1a] group">
                <div class="flex items-start gap-4">
                    <div class="p-2 bg-[#e8e8e8] rounded flex items-center justify-center group-hover:bg-[#1a1a1a] group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined">mail</span>
                    </div>
                    <div>
                        <p class="text-[12px] font-semibold tracking-[0.05em] uppercase text-[#444748] mb-1">Inquiries</p>
                        <h3 class="text-[18px] font-semibold text-[#1a1a1a]">info@primeproperty.com</h3>
                        <p class="text-[14px] text-[#444748] mt-1">24/7 Response for partners</p>
                    </div>
                </div>
            </div>
            <div class="bg-white border border-[#c4c7c7] p-6 rounded-lg transition-all hover:border-[#1a1a1a] group">
                <div class="flex items-start gap-4">
                    <div class="p-2 bg-[#e8e8e8] rounded flex items-center justify-center group-hover:bg-[#1a1a1a] group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined">location_on</span>
                    </div>
                    <div>
                        <p class="text-[12px] font-semibold tracking-[0.05em] uppercase text-[#444748] mb-1">Headquarters</p>
                        <h3 class="text-[18px] font-semibold text-[#1a1a1a]">Jl. Contoh No. 123, <br>Jakarta Selatan</h3>
                        <p class="text-[14px] text-[#444748] mt-1">Kunjungi kantor kami</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-8">
            <div class="bg-white border border-[#c4c7c7] p-10 rounded-lg">
                @if (session('success'))
                    <div class="mb-6 bg-[#ecfdf5] border border-[#a7f3d0] text-[#065f46] px-4 py-3 rounded-lg text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">check_circle</span>
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-1">
                            <label class="text-[12px] font-semibold tracking-[0.05em] text-[#444748] px-1">NAMA</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" class="w-full bg-[#f3f3f3] border border-[#c4c7c7] rounded p-4 text-[14px] text-[#1a1a1a] focus:outline-none focus:border-[#1a1a1a] transition-colors placeholder:text-[#c4c7c7]" placeholder="John Doe" required>
                            @error('nama') <p class="text-[#ba1a1a] text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-[12px] font-semibold tracking-[0.05em] text-[#444748] px-1">EMAIL</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-[#f3f3f3] border border-[#c4c7c7] rounded p-4 text-[14px] text-[#1a1a1a] focus:outline-none focus:border-[#1a1a1a] transition-colors placeholder:text-[#c4c7c7]" placeholder="john@example.com" required>
                            @error('email') <p class="text-[#ba1a1a] text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-1">
                            <label class="text-[12px] font-semibold tracking-[0.05em] text-[#444748] px-1">NO. HP</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full bg-[#f3f3f3] border border-[#c4c7c7] rounded p-4 text-[14px] text-[#1a1a1a] focus:outline-none focus:border-[#1a1a1a] transition-colors placeholder:text-[#c4c7c7] font-mono" placeholder="+62 8xx-xxxx-xxxx" required>
                            @error('no_hp') <p class="text-[#ba1a1a] text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-[12px] font-semibold tracking-[0.05em] text-[#444748] px-1">KEPENTINGAN</label>
                            <select class="w-full bg-[#f3f3f3] border border-[#c4c7c7] rounded p-4 text-[14px] text-[#1a1a1a] focus:outline-none focus:border-[#1a1a1a] transition-colors appearance-none">
                                <option>Konsultasi Properti</option>
                                <option>Investasi</option>
                                <option>Kerjasama</option>
                                <option>Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-[12px] font-semibold tracking-[0.05em] text-[#444748] px-1">PESAN</label>
                        <textarea name="pesan" rows="5" class="w-full bg-[#f3f3f3] border border-[#c4c7c7] rounded p-4 text-[14px] text-[#1a1a1a] focus:outline-none focus:border-[#1a1a1a] transition-colors placeholder:text-[#c4c7c7] resize-none" placeholder="Jelaskan kebutuhan properti atau tujuan investasi Anda..." required>{{ old('pesan') }}</textarea>
                        @error('pesan') <p class="text-[#ba1a1a] text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="pt-2">
                        <button type="submit" class="w-full md:w-auto bg-[#1a1a1a] text-white px-10 py-4 text-[12px] font-semibold tracking-[0.05em] uppercase rounded hover:opacity-90 transition-all flex items-center justify-center gap-2">
                            KIRIM PESAN
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <section class="mt-16 relative">
        <div class="w-full h-[500px] rounded-xl overflow-hidden border border-[#c4c7c7] relative">
            <div class="absolute inset-0 bg-[#e8e8e8] flex items-center justify-center">
                <div class="text-center text-[#444748]">
                    <span class="material-symbols-outlined text-5xl mb-2">map</span>
                    <p class="text-sm">Jl. Contoh No. 123, Jakarta Selatan</p>
                </div>
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#f9f9f9]/40 to-transparent"></div>
            <div class="absolute bottom-6 left-6 bg-white p-6 border border-[#c4c7c7] rounded shadow-xl max-w-sm">
                <h4 class="text-[18px] font-semibold text-[#1a1a1a] mb-1">Kantor Pusat</h4>
                <p class="text-[14px] text-[#444748]">Akses melalui lobby utama. Tersedia area parkir untuk tamu di lantai basement.</p>
                <a href="https://maps.google.com" target="_blank" class="mt-4 inline-flex items-center gap-1 text-[12px] font-semibold tracking-[0.05em] text-[#745b1b] hover:underline">
                    BUKA DI GOOGLE MAPS
                    <span class="material-symbols-outlined text-sm">open_in_new</span>
                </a>
            </div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                <div class="relative flex items-center justify-center">
                    <div class="absolute w-12 h-12 bg-[#745b1b]/20 rounded-full animate-ping"></div>
                    <div class="relative w-6 h-6 bg-[#745b1b] border-2 border-white rounded-full shadow-lg"></div>
                </div>
            </div>
        </div>
    </section>
</section>

<!-- WhatsApp Floating Action Button -->
<a href="https://wa.me/6281234567890" target="_blank" class="fixed bottom-6 right-6 z-[100] group">
    <div class="flex items-center gap-4">
        <div class="bg-white border border-[#c4c7c7] py-2 px-4 rounded-full shadow-xl opacity-0 translate-x-4 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300">
            <span class="text-[12px] font-semibold text-[#1a1a1a] whitespace-nowrap">Chat with an Agent</span>
        </div>
        <div class="w-16 h-16 bg-[#ffdf9b] shadow-2xl rounded-full flex items-center justify-center text-[#251a00] transition-transform duration-300 group-hover:scale-110 active:scale-95">
            <span class="material-symbols-outlined text-[32px]" style="font-variation-settings: 'FILL' 1;">chat</span>
        </div>
    </div>
</a>

@push('scripts')
<script>
    var heroImg = document.querySelector('section img');
    if (heroImg) {
        window.addEventListener('scroll', function() {
            var speed = 0.5;
            var yPos = -(window.scrollY * speed);
            heroImg.style.transform = 'translateY(' + (yPos / 10) + 'px)';
        });
    }
</script>
@endpush
@endsection
