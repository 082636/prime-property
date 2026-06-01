@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="relative h-[80vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1600&q=85" alt="Luxury property">
        <div class="absolute inset-0 hero-gradient"></div>
    </div>
    <div class="relative z-10 max-w-[1440px] mx-auto px-[48px] w-full text-white">
        <div class="max-w-2xl">
            <h1 class="text-[48px] leading-[1.1] tracking-[-0.02em] font-semibold mb-4">Exclusive Living, Redefined.</h1>
            <p class="text-[16px] leading-[1.6] mb-10 opacity-90">Temukan properti premium pilihan dengan standar tertinggi dalam arsitektur dan kenyamanan hunian.</p>
            <div class="flex gap-4">
                <a href="#featured" class="bg-white text-[#1a1a1a] px-10 py-4 text-[12px] font-semibold tracking-widest uppercase rounded hover:bg-[#eeeeee] transition-colors">Lihat Properti</a>
                <a href="{{ route('contact') }}" class="border border-white text-white px-10 py-4 text-[12px] font-semibold tracking-widest uppercase rounded hover:bg-white/10 transition-colors">Hubungi Kami</a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Properties -->
@if($featuredProperties->isNotEmpty())
<section id="featured" class="py-16 max-w-[1440px] mx-auto px-[48px]">
    <div class="flex flex-col md:flex-row justify-between items-end mb-10">
        <div>
            <span class="text-[#745b1b] text-[12px] font-semibold tracking-widest uppercase">Koleksi Terbaik</span>
            <h2 class="text-[32px] leading-[1.2] tracking-[-0.02em] font-semibold mt-1">Properti Unggulan</h2>
        </div>
        <a href="{{ route('listings') }}" class="text-[#1a1a1a] text-[12px] font-semibold tracking-widest uppercase border-b border-[#1a1a1a] hover:opacity-70 transition-opacity pb-1">Lihat Semua</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($featuredProperties as $property)
        <div class="group bg-white border border-[#c4c7c7] overflow-hidden rounded-sm hover:border-[#1a1a1a] transition-all duration-500">
            <div class="aspect-[4/3] overflow-hidden relative">
                @if($property->thumbnail_url)
                <img src="{{ $property->thumbnail_url }}" alt="{{ $property->nama_property }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                @else
                <div class="w-full h-full bg-[#eeeeee] flex items-center justify-center text-[#c4c7c7]">
                    <span class="material-symbols-outlined text-5xl">image</span>
                </div>
                @endif
                @if($property->status === 'In Stock')
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-2 py-1 text-[12px] font-semibold text-[#1a1a1a]">TERSEDIA</div>
                @else
                <div class="absolute top-4 right-4 bg-[#1a1a1a]/80 text-white px-2 py-1 text-[12px] font-semibold">TERJUAL</div>
                @endif
            </div>
            <div class="p-6">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="text-[18px] font-semibold leading-[1.4]">{{ $property->nama_property }}</h3>
                    <span class="text-[12px] font-semibold text-[#745b1b]">Rp {{ number_format($property->price, 0, ',', '.') }}</span>
                </div>
                <p class="text-[14px] text-[#444748] mb-4">{{ $property->tipe }} &middot; {{ $property->tingkat }} Lantai &middot; {{ implode(', ', array_slice($property->kawasan, 0, 2)) }}</p>
                <div class="flex items-center gap-4 pt-4 border-t border-[#c4c7c7] text-[#444748]">
                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">straighten</span>
                        <span class="text-[11px] font-medium">{{ $property->lebar }}&times;{{ $property->panjang }} m</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">compass_calibration</span>
                        <span class="text-[11px] font-medium">{{ implode(', ', $property->hadap) }}</span>
                    </div>
                    @if($property->carport)
                    <div class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">garage</span>
                        <span class="text-[11px] font-medium">Carport</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Why Choose Us -->
<section class="bg-[#eeeeee] py-16">
    <div class="max-w-[1440px] mx-auto px-[48px]">
        <div class="text-center mb-16">
            <span class="text-[#745b1b] text-[12px] font-semibold tracking-widest uppercase">Standar Prime</span>
            <h2 class="text-[32px] leading-[1.2] tracking-[-0.02em] font-semibold mt-1">Mengapa Memilih Kami</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="p-6 bg-white border-l-4 border-[#745b1b] flex flex-col justify-between hover:shadow-lg transition-shadow">
                <div>
                    <span class="material-symbols-outlined text-[#745b1b] text-[40px] mb-4">verified_user</span>
                    <h3 class="text-[18px] font-semibold mb-2">Akses Eksklusif</h3>
                    <p class="text-[14px] text-[#444748]">Akses ke properti eksklusif yang tidak tersedia untuk publik umum.</p>
                </div>
            </div>
            <div class="p-6 bg-white border-l-4 border-[#745b1b] flex flex-col justify-between hover:shadow-lg transition-shadow">
                <div>
                    <span class="material-symbols-outlined text-[#745b1b] text-[40px] mb-4">insights</span>
                    <h3 class="text-[18px] font-semibold mb-2">Presisi Penilaian</h3>
                    <p class="text-[14px] text-[#444748]">Analisis pasar teknis dan penilaian properti untuk pertumbuhan aset yang akurat.</p>
                </div>
            </div>
            <div class="p-6 bg-white border-l-4 border-[#745b1b] flex flex-col justify-between hover:shadow-lg transition-shadow">
                <div>
                    <span class="material-symbols-outlined text-[#745b1b] text-[40px] mb-4">handshake</span>
                    <h3 class="text-[18px] font-semibold mb-2">Layanan Koncierge</h3>
                    <p class="text-[14px] text-[#444748]">Manajemen white-glove untuk seluruh proses akuisisi atau divestasi properti.</p>
                </div>
            </div>
            <div class="p-6 bg-white border-l-4 border-[#745b1b] flex flex-col justify-between hover:shadow-lg transition-shadow">
                <div>
                    <span class="material-symbols-outlined text-[#745b1b] text-[40px] mb-4">domain</span>
                    <h3 class="text-[18px] font-semibold mb-2">Jaringan Global</h3>
                    <p class="text-[14px] text-[#444748]">Kemitraan dengan broker elit di pusat investasi global utama.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 relative overflow-hidden bg-[#1a1a1a] text-white">
    <div class="absolute inset-0 opacity-10">
        <img class="w-full h-full object-cover grayscale" src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=85" alt="">
    </div>
    <div class="relative z-10 max-w-[1440px] mx-auto px-[48px] text-center py-10">
        <h2 class="text-[48px] leading-[1.1] tracking-[-0.02em] font-semibold mb-4">Temukan Properti Impian Anda.</h2>
        <p class="text-[16px] leading-[1.6] mb-10 max-w-2xl mx-auto opacity-80">Tim kami siap memberikan konsultasi eksklusif untuk properti terbaik sesuai kebutuhan Anda.</p>
        <div class="flex flex-col md:flex-row justify-center gap-4">
            <a href="{{ route('contact') }}" class="bg-[#745b1b] text-white px-10 py-4 text-[12px] font-semibold tracking-widest uppercase rounded hover:opacity-90 transition-opacity">Jadwalkan Konsultasi</a>
            <a href="#featured" class="border border-white/30 text-white px-10 py-4 text-[12px] font-semibold tracking-widest uppercase rounded hover:bg-white/10 transition-colors">Lihat Properti</a>
        </div>
    </div>
</section>

<script>
    var cards = document.querySelectorAll('.border-l-4');
    cards.forEach(function(card) {
        card.addEventListener('mouseenter', function() {
            card.style.transform = 'translateY(-4px)';
        });
        card.addEventListener('mouseleave', function() {
            card.style.transform = 'translateY(0)';
        });
        card.style.transition = 'transform 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
    });
</script>
@endsection
