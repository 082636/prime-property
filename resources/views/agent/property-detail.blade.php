@extends('layouts.agent')

@section('title', $property->nama_property)

@section('content')
<div class="mb-6">
    <a href="{{ route('agent.dashboard') }}" class="inline-flex items-center gap-1.5 text-[14px] text-[#444748] hover:text-[#1a1c1c] transition-colors">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        @if($property->images->isNotEmpty())
        @php $imageUrls = $property->images->map(fn($i) => $i->url())->values(); @endphp
        <div class="bg-white border border-[#c4c7c7] rounded-xl overflow-hidden">
            <div class="relative" data-gallery='{{ $imageUrls->toJson() }}'>
                <div class="aspect-[16/9] bg-[#e2e2e2] relative">
                    @foreach($imageUrls as $idx => $url)
                    <img src="{{ $url }}" data-index="{{ $idx }}" class="gallery-image absolute inset-0 w-full h-full object-cover transition-opacity duration-300 {{ $idx === 0 ? 'opacity-100' : 'opacity-0' }}">
                    @endforeach
                    <div class="absolute top-4 right-4 flex items-center gap-1.5">
                        @foreach($imageUrls as $idx => $url)
                        <button data-index="{{ $idx }}" class="gallery-dot w-2 h-2 rounded-full transition-colors {{ $idx === 0 ? 'bg-[#745b1b]' : 'bg-white/60' }}"></button>
                        @endforeach
                    </div>
                    <button class="gallery-prev absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/80 flex items-center justify-center hover:bg-white transition-colors shadow {{ count($imageUrls) <= 1 ? 'hidden' : '' }}">
                        <span class="material-symbols-outlined text-[#1a1c1c]">chevron_left</span>
                    </button>
                    <button class="gallery-next absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white/80 flex items-center justify-center hover:bg-white transition-colors shadow {{ count($imageUrls) <= 1 ? 'hidden' : '' }}">
                        <span class="material-symbols-outlined text-[#1a1c1c]">chevron_right</span>
                    </button>
                </div>
                @if(count($imageUrls) > 1)
                <div class="flex gap-2 p-3 overflow-x-auto">
                    @foreach($imageUrls as $idx => $url)
                    <button data-index="{{ $idx }}" class="gallery-thumb w-16 h-12 shrink-0 rounded-lg overflow-hidden transition-all {{ $idx === 0 ? 'ring-2 ring-[#745b1b]' : 'ring-1 ring-[#c4c7c7]' }}">
                        <img src="{{ $url }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        @push('scripts')
        <script>
            document.querySelectorAll('[data-gallery]').forEach(function(el) {
                var images = el.querySelectorAll('.gallery-image');
                var dots = el.querySelectorAll('.gallery-dot');
                var thumbs = el.querySelectorAll('.gallery-thumb');
                var prev = el.querySelector('.gallery-prev');
                var next = el.querySelector('.gallery-next');
                var current = 0;

                function show(index) {
                    images.forEach(function(img, i) {
                        img.classList.toggle('opacity-100', i === index);
                        img.classList.toggle('opacity-0', i !== index);
                    });
                    dots.forEach(function(dot, i) {
                        dot.classList.toggle('bg-[#745b1b]', i === index);
                        dot.classList.toggle('bg-white/60', i !== index);
                    });
                    thumbs.forEach(function(thumb, i) {
                        thumb.classList.toggle('ring-2', i === index);
                        thumb.classList.toggle('ring-[#745b1b]', i === index);
                        thumb.classList.toggle('ring-1', i !== index);
                        thumb.classList.toggle('ring-[#c4c7c7]', i !== index);
                    });
                    current = index;
                }

                if (prev) prev.addEventListener('click', function() { show(current > 0 ? current - 1 : images.length - 1); });
                if (next) next.addEventListener('click', function() { show(current < images.length - 1 ? current + 1 : 0); });
                dots.forEach(function(dot) { dot.addEventListener('click', function() { show(parseInt(this.dataset.index)); }); });
                thumbs.forEach(function(thumb) { thumb.addEventListener('click', function() { show(parseInt(this.dataset.index)); }); });
            });
        </script>
        @endpush
        @endif

        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6">
            <div class="flex items-start justify-between mb-6">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-[12px] font-semibold px-2.5 py-1 rounded-lg bg-[#e8e8e8] text-[#444748]">{{ $property->tipe }}</span>
                        <span class="text-[14px] text-[#444748]">{{ $property->unit ? 'Unit '.$property->unit : '' }}</span>
                    </div>
                    <h1 class="text-[24px] font-semibold text-[#1a1c1c]" style="font-weight: 500;">{{ $property->nama_property }}</h1>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-[14px] text-[#444748]">{{ implode(', ', $property->kawasan) }}</span>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[24px] font-semibold text-[#745b1b]" style="font-weight: 500;">Rp {{ number_format($property->price, 0, ',', '.') }}</p>
                    <span class="inline-block mt-1 text-[12px] font-semibold px-2.5 py-1 rounded-lg {{ $property->status === 'In Stock' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $property->status }}</span>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 bg-[#f3f3f3] rounded-xl">
                <div>
                    <p class="text-[14px] text-[#444748]">Ukuran</p>
                    <p class="text-[14px] font-semibold text-[#1a1c1c] mt-0.5">{{ $property->lebar }} × {{ $property->panjang }} m</p>
                </div>
                <div>
                    <p class="text-[14px] text-[#444748]">Hadap</p>
                    <p class="text-[14px] font-semibold text-[#1a1c1c] mt-0.5">{{ implode(', ', $property->hadap) }}</p>
                </div>
                <div>
                    <p class="text-[14px] text-[#444748]">Tingkat</p>
                    <p class="text-[14px] font-semibold text-[#1a1c1c] mt-0.5">{{ $property->tingkat }}</p>
                </div>
                <div>
                    <p class="text-[14px] text-[#444748]">Carport</p>
                    <p class="text-[14px] font-semibold text-[#1a1c1c] mt-0.5">{{ $property->carport ? 'Ya' : 'Tidak' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6">
            <h2 class="text-[18px] font-semibold text-[#1a1c1c] mb-4">Informasi Detail</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="flex items-center justify-between py-2 border-b border-[#c4c7c7]">
                    <span class="text-[14px] text-[#444748]">Group</span>
                    <span class="text-[14px] font-semibold text-[#1a1c1c]">{{ $property->group ?? '—' }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-[#c4c7c7]">
                    <span class="text-[14px] text-[#444748]">Siap</span>
                    <span class="text-[14px] font-semibold text-[#1a1c1c]">{{ $property->siap }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-[#c4c7c7]">
                    <span class="text-[14px] text-[#444748]">Tipe</span>
                    <span class="text-[14px] font-semibold text-[#1a1c1c]">{{ $property->tipe }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-[#c4c7c7]">
                    <span class="text-[14px] text-[#444748]">Featured</span>
                    <span class="text-[14px] font-semibold text-[#1a1c1c]">{{ $property->featured ? 'Ya' : 'Tidak' }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-[#c4c7c7]">
                    <span class="text-[14px] text-[#444748]">Kawasan</span>
                    <span class="text-[14px] font-semibold text-[#1a1c1c]">{{ implode(', ', $property->kawasan) }}</span>
                </div>
                <div class="flex items-center justify-between py-2">
                    <span class="text-[14px] text-[#444748]">Status</span>
                    <span class="text-[12px] font-semibold px-2.5 py-1 rounded-lg {{ $property->status === 'In Stock' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $property->status }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-4">
        @if($property->maps_link)
        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6">
            <h3 class="text-[14px] font-semibold text-[#1a1c1c] mb-3">Lokasi</h3>
            <a href="{{ $property->maps_link }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-3 bg-[#f3f3f3] rounded-xl text-[14px] font-semibold text-[#1a1c1c] hover:bg-[#e2e2e2] transition-colors">
                <span class="material-symbols-outlined text-[16px]">map</span>
                Lihat di Google Maps
            </a>
        </div>
        @endif

        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6">
            <h3 class="text-[14px] font-semibold text-[#1a1c1c] mb-3">Ringkasan</h3>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-[14px] text-[#444748]">Harga/m²</span>
                    <span class="text-[14px] font-semibold text-[#1a1c1c]">Rp {{ number_format($property->price / max($property->lebar * $property->panjang, 1), 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-[14px] text-[#444748]">Luas Tanah</span>
                    <span class="text-[14px] font-semibold text-[#1a1c1c]">{{ $property->lebar * $property->panjang }} m²</span>
                </div>
            </div>
        </div>

        @if(auth()->user()->isSuperadmin())
        <div class="bg-white border border-[#c4c7c7] rounded-xl p-5 space-y-3">
            <a href="{{ route('agent.property.edit', $property) }}" class="flex items-center justify-center gap-2 w-full bg-[#1a1c1c] text-white px-4 py-3 rounded-lg text-[12px] font-semibold hover:opacity-90 transition-opacity">
                <span class="material-symbols-outlined text-[16px]">edit</span>
                Edit Properti
            </a>
            <form method="POST" action="{{ route('agent.property.destroy', $property) }}" onsubmit="return confirm('Yakin hapus properti {{ $property->nama_property }}? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="flex items-center justify-center gap-2 w-full border border-red-200 text-red px-4 py-3 rounded-lg text-[12px] font-semibold hover:bg-red-50 transition-colors">
                    <span class="material-symbols-outlined text-[16px]">delete</span>
                    Hapus Properti
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection
