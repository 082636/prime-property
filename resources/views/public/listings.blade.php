@extends('layouts.public')

@section('title', 'Daftar Properti')

@section('content')
<section class="relative h-[40vh] flex items-center overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=85" alt="">
        <div class="absolute inset-0 hero-gradient"></div>
    </div>
    <div class="relative z-10 max-w-[1440px] mx-auto px-[48px] w-full text-white">
        <div class="max-w-2xl">
            <h1 class="text-[40px] leading-[1.1] tracking-[-0.02em] font-semibold mb-3">Daftar Properti</h1>
            <p class="text-[16px] leading-[1.6] opacity-90">Temukan properti premium pilihan yang sesuai dengan kebutuhan Anda.</p>
        </div>
    </div>
</section>

<section class="max-w-[1440px] mx-auto px-[48px] py-12">
    <form method="GET" action="{{ route('listings') }}" class="bg-white border border-[#c4c7c7] rounded-xl p-6 mb-10">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <div>
                <label class="block text-[11px] font-semibold text-[#444748] uppercase tracking-widest mb-1.5">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama properti..." class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[13px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#444748] uppercase tracking-widest mb-1.5">Tipe</label>
                <select name="tipe" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[13px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    <option value="">Semua</option>
                    <option value="Ruko" @selected(request('tipe') === 'Ruko')>Ruko</option>
                    <option value="Villa" @selected(request('tipe') === 'Villa')>Villa</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#444748] uppercase tracking-widest mb-1.5">Status</label>
                <select name="status" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[13px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    <option value="">Semua</option>
                    <option value="In Stock" @selected(request('status') === 'In Stock')>Tersedia</option>
                    <option value="Sold Out" @selected(request('status') === 'Sold Out')>Terjual</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#444748] uppercase tracking-widest mb-1.5">Siap</label>
                <select name="siap" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[13px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    <option value="">Semua</option>
                    <option value="Siap Huni" @selected(request('siap') === 'Siap Huni')>Siap Huni</option>
                    <option value="Siap Kosong" @selected(request('siap') === 'Siap Kosong')>Siap Kosong</option>
                    <option value="Siap Huni Renovasi" @selected(request('siap') === 'Siap Huni Renovasi')>Siap Huni Renovasi</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#444748] uppercase tracking-widest mb-1.5">Harga Max</label>
                <input type="number" name="harga_max" value="{{ request('harga_max') }}" placeholder="Rp..." class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[13px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-[#1a1a1a] text-white px-4 py-2 text-[11px] font-semibold tracking-widest uppercase rounded-lg hover:opacity-90 transition-all">
                    Cari
                </button>
            </div>
        </div>
    </form>

    @if(request()->anyFilled(['search', 'tipe', 'status', 'siap', 'harga_max']))
    <div class="mb-6 text-[13px] text-[#444748]">
        Menampilkan hasil pencarian untuk
        @foreach(['search' => 'kata kunci', 'tipe' => 'tipe', 'status' => 'status', 'siap' => 'kondisi', 'harga_max' => 'harga maks'] as $key => $label)
            @if(request($key))<span class="inline-flex items-center gap-1 ml-2 px-2.5 py-1 rounded-lg bg-[#e8e8e8] text-[#1a1c1c] font-medium">{{ $label }}: {{ request($key) }} <a href="{{ url()->current() }}?{{ http_build_query(array_merge(request()->except([$key, 'page']))) }}" class="hover:text-[#745b1b]">&times;</a></span>@endif
        @endforeach
        <a href="{{ route('listings') }}" class="ml-3 text-[#745b1b] hover:underline font-medium">Reset</a>
    </div>
    @endif

    @if($properties->isEmpty())
    <div class="text-center py-20">
        <span class="material-symbols-outlined text-[64px] text-[#c4c7c7] mb-4">search_off</span>
        <h3 class="text-[20px] font-semibold text-[#1a1c1c]">Tidak ada properti ditemukan</h3>
        <p class="text-[14px] text-[#444748] mt-1">Coba ubah kata kunci atau filter pencarian Anda.</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($properties as $property)
        <a href="{{ route('property.detail', $property) }}" class="group bg-white border border-[#c4c7c7] overflow-hidden rounded-sm hover:border-[#1a1a1a] hover:shadow-lg transition-all duration-500 block">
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
        </a>
        @endforeach
    </div>

    <div class="mt-10">{{ $properties->links() }}</div>
    @endif
</section>
@endsection
