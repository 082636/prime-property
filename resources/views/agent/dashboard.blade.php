@extends('layouts.agent')

@section('title', $isOverview ? 'Overview' : 'Properti')

@section('content')
@if($isOverview)
<section class="space-y-2">
    <h2 class="text-[48px] font-semibold text-[#1a1c1c] tracking-tighter" style="line-height: 1.1; letter-spacing: -0.02em;">Welcome, {{ auth()->user()->name }}</h2>
    <p class="text-[16px] text-[#444748] max-w-2xl" style="line-height: 1.6;">Anda memiliki {{ $activeListings }} properti aktif dan {{ $soldOutCount }} properti terjual. Total portofolio bernilai <strong>Rp {{ number_format($totalValue, 0, ',', '.') }}</strong>.</p>
</section>

<section class="grid grid-cols-12 gap-6">
    <div class="col-span-12 md:col-span-6 lg:col-span-4 bg-white border border-[#c4c7c7] rounded-xl p-6 flex flex-col justify-between group hover:border-[#1a1c1c] transition-colors duration-300">
        <div>
            <p class="text-[12px] font-semibold text-[#444748] uppercase tracking-widest mb-4">Total Nilai Portofolio</p>
            <h3 class="text-[48px] font-semibold text-[#1a1c1c]" style="line-height: 1.1; letter-spacing: -0.02em;">Rp {{ number_format($totalValue / 1e9, 1, ',', '.') }}M</h3>
        </div>
        <div class="mt-6 flex items-center justify-between">
            <span class="text-[#745b1b] text-[12px] font-semibold flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px]">trending_up</span>
                {{ $activeListings }} properti aktif
            </span>
            <span class="material-symbols-outlined text-[#444748] group-hover:translate-x-1 transition-transform">arrow_forward</span>
        </div>
    </div>

    <div class="col-span-12 md:col-span-6 lg:col-span-4 bg-white border border-[#c4c7c7] rounded-xl p-6 flex flex-col justify-between group hover:border-[#1a1c1c] transition-colors duration-300">
        <div>
            <p class="text-[12px] font-semibold text-[#444748] uppercase tracking-widest mb-4">Listings Aktif</p>
            <h3 class="text-[48px] font-semibold text-[#1a1c1c]" style="line-height: 1.1; letter-spacing: -0.02em;">{{ $inStockCount }}</h3>
        </div>
        <div class="mt-6 flex items-center justify-between">
            <div class="flex -space-x-2">
                @foreach($recentProperties->take(3) as $prop)
                    @if($prop->primaryImage)
                    <img src="{{ $prop->primaryImage->url() }}" class="w-8 h-8 rounded-full border-2 border-white object-cover">
                    @else
                    <div class="w-8 h-8 rounded-full border-2 border-white bg-[#dadada]"></div>
                    @endif
                @endforeach
            </div>
            <span class="text-[#444748] text-[12px] font-semibold">{{ $soldOutCount }} Sold Out</span>
        </div>
    </div>

    <div class="col-span-12 md:col-span-12 lg:col-span-4 bg-white border border-[#c4c7c7] rounded-xl p-6 flex flex-col justify-between group hover:border-[#1a1c1c] transition-colors duration-300">
        <div>
            <p class="text-[12px] font-semibold text-[#444748] uppercase tracking-widest mb-4">Distribusi Status</p>
            <h3 class="text-[48px] font-semibold text-[#1a1c1c]" style="line-height: 1.1; letter-spacing: -0.02em;">{{ $inStockCount + $soldOutCount }}</h3>
        </div>
        <div class="mt-6 flex items-center gap-4">
            <div class="h-1.5 flex-1 bg-[#e2e2e2] rounded-full overflow-hidden">
                @php $total = max($inStockCount + $soldOutCount, 1); @endphp
                <div class="h-full bg-[#1a1c1c] rounded-full" style="width: {{ ($inStockCount / $total) * 100 }}%"></div>
            </div>
            <span class="text-[12px] font-semibold text-[#1a1c1c]">{{ round(($inStockCount / $total) * 100) }}% In Stock</span>
        </div>
    </div>
</section>

<section class="grid grid-cols-12 gap-6">
    <div class="col-span-12 lg:col-span-8 space-y-6">
        <div class="flex items-center justify-between px-1">
            <h3 class="text-[18px] font-semibold text-[#1a1c1c]">Properti Terbaru</h3>
            <a href="{{ route('agent.property.index') }}" class="text-[#444748] hover:text-[#1a1c1c] transition-colors text-[12px] font-semibold uppercase tracking-widest">Lihat Semua</a>
        </div>
        <div class="bg-white border border-[#c4c7c7] rounded-xl overflow-hidden divide-y divide-[#c4c7c7]">
            @forelse($recentProperties as $prop)
            <div class="p-6 flex items-start gap-6 hover:bg-[#f3f3f3] transition-colors cursor-pointer group">
                <div class="w-10 h-10 rounded-full bg-white border border-[#e2e2e2] flex items-center justify-center text-[#444748] shrink-0 overflow-hidden">
                    @if($prop->primaryImage)
                    <img src="{{ $prop->primaryImage->url() }}" class="w-full h-full object-cover">
                    @else
                    <span class="material-symbols-outlined text-[20px]">sell</span>
                    @endif
                </div>
                <div class="flex-1 space-y-1">
                    <div class="flex justify-between items-start">
                        <p class="text-[18px] font-semibold text-[#1a1c1c]">{{ $prop->nama_property }}</p>
                        <span class="text-[#444748] text-[11px] font-semibold uppercase">{{ $prop->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-[14px] text-[#444748]">{{ $prop->group }} &middot; {{ $prop->lebar }}&times;{{ $prop->panjang }}m &middot; Rp {{ number_format($prop->price, 0, ',', '.') }}</p>
                    <div class="mt-2 flex gap-2">
                        <span class="text-[12px] font-semibold px-2.5 py-1 rounded-lg {{ $prop->status === 'In Stock' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $prop->status }}</span>
                        <span class="text-[12px] font-semibold px-2.5 py-1 rounded-lg bg-[#e8e8e8] text-[#444748]">{{ $prop->tipe }}</span>
                    </div>
                </div>
                <a href="{{ route('agent.property.show', $prop) }}" class="shrink-0">
                    <span class="material-symbols-outlined text-[#444748] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>
            @empty
            <div class="p-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-[#444748]/40">inbox</span>
                <p class="text-[14px] text-[#444748] mt-2">Belum ada properti</p>
            </div>
            @endforelse
        </div>
    </div>

    <div class="col-span-12 lg:col-span-4 space-y-6">
        <h3 class="text-[18px] font-semibold text-[#1a1c1c] px-1">Portfolio Focus</h3>
        @if($featuredProperty)
        <div class="bg-white border border-[#c4c7c7] rounded-xl overflow-hidden group">
            <div class="h-48 relative overflow-hidden">
                @if($featuredProperty->primaryImage)
                <img src="{{ $featuredProperty->primaryImage->url() }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                @else
                <div class="w-full h-full bg-[#dadada] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[40px] text-[#444748]/40">image</span>
                </div>
                @endif
                <div class="absolute top-4 right-4 bg-[#1a1c1c] text-white px-3 py-1 rounded-full text-[12px] font-semibold">Featured</div>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <h4 class="text-[18px] font-semibold text-[#1a1c1c]">{{ $featuredProperty->nama_property }}</h4>
                    <p class="text-[14px] text-[#444748]">{{ implode(', ', $featuredProperty->kawasan) }}</p>
                </div>
                <div class="flex items-center justify-between border-t border-[#c4c7c7] pt-4">
                    <span class="text-[18px] font-semibold text-[#1a1c1c]">Rp {{ number_format($featuredProperty->price, 0, ',', '.') }}</span>
                    <span class="material-symbols-outlined text-[#745b1b]" style="font-variation-settings: 'FILL' 1;">star</span>
                </div>
            </div>
        </div>
        @endif

        <div class="bg-[#1a1c1c] text-white rounded-xl p-6 space-y-4 shadow-lg shadow-[#1a1c1c]/10">
            <div class="flex items-center gap-4">
                <span class="material-symbols-outlined text-[#745b1b]">auto_awesome</span>
                <span class="text-[12px] font-semibold uppercase tracking-widest">Market Insight</span>
            </div>
            <p class="text-[16px] text-[#e5e2e1]" style="line-height: 1.6;">Anda mengelola <strong>{{ $inStockCount + $soldOutCount }}</strong> properti dengan total nilai portofolio <strong>Rp {{ number_format($totalValue / 1e9, 1, ',', '.') }} miliar</strong>. Terus pantau perkembangan listing Anda.</p>
            <a href="{{ route('agent.property.index') }}" class="block w-full py-3 bg-[#745b1b] text-white rounded-lg text-[12px] font-semibold text-center hover:opacity-90 transition-opacity">Lihat Semua Properti</a>
        </div>
    </div>
</section>
@endif

<section class="pt-4">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-[18px] font-semibold text-[#1a1c1c]">Daftar Properti</h3>
            <p class="text-[14px] text-[#444748] mt-0.5">Kelola dan pantau seluruh data properti</p>
        </div>
        @if(auth()->user()->isSuperadmin())
            <a href="{{ route('agent.property.create') }}" class="flex items-center gap-2 bg-[#1a1c1c] text-white px-4 py-2.5 rounded-lg text-[12px] font-semibold hover:opacity-90 transition-opacity">
                <span class="material-symbols-outlined text-[16px]">add</span>
                Tambah Properti
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('agent.dashboard') }}" class="bg-white border border-[#c4c7c7] rounded-xl p-4 mb-6">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="sm:col-span-2 lg:col-span-1">
                <input type="text" name="search" placeholder="Cari properti, group, kawasan..." value="{{ request('search') }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
            </div>
            <div>
                <select name="tipe" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    <option value="">Semua Tipe</option>
                    <option value="Ruko" @selected(request('tipe') === 'Ruko')>Ruko</option>
                    <option value="Villa" @selected(request('tipe') === 'Villa')>Villa</option>
                </select>
            </div>
            <div>
                <select name="status" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    <option value="">Semua Status</option>
                    <option value="In Stock" @selected(request('status') === 'In Stock')>In Stock</option>
                    <option value="Sold Out" @selected(request('status') === 'Sold Out')>Sold Out</option>
                </select>
            </div>
            <div>
                <select name="siap" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    <option value="">Semua Siap</option>
                    <option value="Siap Huni" @selected(request('siap') === 'Siap Huni')>Siap Huni</option>
                    <option value="Siap Kosong" @selected(request('siap') === 'Siap Kosong')>Siap Kosong</option>
                    <option value="Siap Huni Renovasi" @selected(request('siap') === 'Siap Huni Renovasi')>Siap Huni Renovasi</option>
                </select>
            </div>
            <div>
                <input type="text" name="kawasan" placeholder="Kawasan..." value="{{ request('kawasan') }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
            </div>
            <div>
                <input type="number" name="lebar_min" placeholder="Lebar min (m)" value="{{ request('lebar_min') }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
            </div>
            <div>
                <input type="number" name="harga_max" placeholder="Harga maksimal" value="{{ request('harga_max') }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
            </div>
            <div>
                <select name="hadap" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    <option value="">Semua Hadap</option>
                    <option value="Utara" @selected(request('hadap') === 'Utara')>Utara</option>
                    <option value="Timur" @selected(request('hadap') === 'Timur')>Timur</option>
                    <option value="Selatan" @selected(request('hadap') === 'Selatan')>Selatan</option>
                    <option value="Barat" @selected(request('hadap') === 'Barat')>Barat</option>
                </select>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 mt-3">
            <label class="flex items-center gap-2 text-[14px] text-[#444748] cursor-pointer">
                <input type="checkbox" name="carport" value="1" @checked(request('carport')) class="rounded border-[#c4c7c7] text-[#745b1b] focus:ring-[#745b1b]/30">
                Carport
            </label>
            <div class="flex items-center gap-2 ml-auto">
                <button type="submit" class="bg-[#1a1c1c] text-white px-4 py-2 rounded-lg text-[12px] font-semibold hover:opacity-90 transition-opacity">Terapkan Filter</button>
                <a href="{{ route('agent.dashboard') }}" class="px-4 py-2 rounded-lg text-[12px] font-semibold text-[#444748] hover:bg-[#e8e8e8] transition-colors">Reset</a>
            </div>
        </div>
        <div class="flex items-center gap-3 mt-3 pt-3 border-t border-[#c4c7c7]">
            <span class="text-[14px] text-[#444748]">Tampilkan:</span>
            <select name="per_page" onchange="this.form.submit()" class="border border-[#c4c7c7] rounded-lg px-3 py-1.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c] w-auto">
                <option value="25" @selected(request('per_page', '50') == '25')>25</option>
                <option value="50" @selected(request('per_page', '50') == '50')>50</option>
                <option value="100" @selected(request('per_page', '50') == '100')>100</option>
            </select>
        </div>
    </form>

    <div class="bg-white border border-[#c4c7c7] rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-[14px]">
                <thead>
                    <tr class="border-b border-[#c4c7c7] bg-[#f3f3f3]">
                        <th class="w-12 px-4 py-3"></th>
                        <th class="text-left px-4 py-3 font-semibold text-[11px] text-[#444748] uppercase tracking-wider">Nama</th>
                        <th class="text-left px-4 py-3 font-semibold text-[11px] text-[#444748] uppercase tracking-wider hidden sm:table-cell">Group</th>
                        <th class="text-left px-4 py-3 font-semibold text-[11px] text-[#444748] uppercase tracking-wider hidden lg:table-cell">Ukuran</th>
                        <th class="text-left px-4 py-3 font-semibold text-[11px] text-[#444748] uppercase tracking-wider hidden lg:table-cell">Hadap</th>
                        <th class="text-left px-4 py-3 font-semibold text-[11px] text-[#444748] uppercase tracking-wider">Tipe</th>
                        <th class="text-left px-4 py-3 font-semibold text-[11px] text-[#444748] uppercase tracking-wider hidden md:table-cell">Harga</th>
                        <th class="text-left px-4 py-3 font-semibold text-[11px] text-[#444748] uppercase tracking-wider">Status</th>
                        <th class="text-left px-4 py-3 font-semibold text-[11px] text-[#444748] uppercase tracking-wider hidden xl:table-cell">Kawasan</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#c4c7c7]">
                    @forelse($properties as $property)
                    <tr class="hover:bg-[#f3f3f3] transition-colors">
                        <td class="px-4 py-3">
                            @if($property->primaryImage)
                            <img src="{{ $property->primaryImage->url() }}" alt="" class="w-10 h-10 rounded-lg object-cover border border-[#c4c7c7]">
                            @else
                            <div class="w-10 h-10 rounded-lg bg-[#e2e2e2] border border-[#c4c7c7] flex items-center justify-center">
                                <span class="material-symbols-outlined text-[16px] text-[#444748]/40">image</span>
                            </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('agent.property.show', $property) }}" class="font-semibold text-[#1a1c1c] hover:text-[#745b1b] transition-colors">{{ $property->nama_property }}</a>
                        </td>
                        <td class="px-4 py-3 text-[#444748] hidden sm:table-cell">{{ $property->group ?? '—' }}</td>
                        <td class="px-4 py-3 text-[#444748] hidden lg:table-cell">{{ $property->lebar }}×{{ $property->panjang }}</td>
                        <td class="px-4 py-3 text-[#444748] hidden lg:table-cell">{{ implode(', ', $property->hadap) }}</td>
                        <td class="px-4 py-3">
                            <span class="text-[12px] font-semibold px-2.5 py-1 rounded-lg bg-[#e8e8e8] text-[#444748]">{{ $property->tipe }}</span>
                        </td>
                        <td class="px-4 py-3 font-semibold hidden md:table-cell">Rp {{ number_format($property->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <span class="text-[12px] font-semibold px-2.5 py-1 rounded-lg {{ $property->status === 'In Stock' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $property->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-[#444748] hidden xl:table-cell">{{ implode(', ', array_slice($property->kawasan, 0, 2)) }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a href="{{ route('agent.property.show', $property) }}" class="text-[12px] font-semibold text-[#444748] hover:text-[#1a1c1c] transition-colors">Detail</a>
                            @if(auth()->user()->isSuperadmin())
                                <a href="{{ route('agent.property.edit', $property) }}" class="text-[12px] font-semibold text-[#444748] hover:text-[#745b1b] transition-colors ml-3">Edit</a>
                                <form method="POST" action="{{ route('agent.property.destroy', $property) }}" class="inline" onsubmit="return confirm('Yakin hapus properti {{ $property->nama_property }}? Tindakan ini tidak dapat dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[12px] font-semibold text-[#444748] hover:text-red transition-colors ml-3">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-12 text-center">
                            <div class="text-[#444748]">
                                <span class="material-symbols-outlined text-[40px] text-[#444748]/40">inbox</span>
                                <p class="text-[14px] font-semibold mt-2">Tidak ada properti</p>
                                <p class="text-[14px] mt-1">Belum ada data properti yang sesuai dengan filter Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $properties->links() }}
    </div>
</section>
@endsection
