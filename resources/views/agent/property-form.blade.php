@extends('layouts.agent')

@section('title', $property ? 'Edit Properti' : 'Tambah Properti')

@section('content')
<div class="mb-6">
    <a href="{{ route('agent.dashboard') }}" class="inline-flex items-center gap-1.5 text-[14px] text-[#444748] hover:text-[#1a1c1c] transition-colors">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
</div>

<div class="max-w-3xl">
    <div class="mb-6">
        <h2 class="text-[24px] font-semibold text-[#1a1c1c]" style="font-weight: 500;">{{ $property ? 'Edit Properti' : 'Tambah Properti' }}</h2>
        <p class="text-[14px] text-[#444748] mt-0.5">{{ $property ? 'Perbarui informasi properti' : 'Lengkapi data properti baru' }}</p>
    </div>

    <form method="POST" action="{{ $property ? route('agent.property.update', $property) : route('agent.property.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($property) @method('PUT') @endif

        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6">
            <h3 class="text-[14px] font-semibold text-[#1a1c1c] mb-5">Informasi Dasar</h3>
            <div class="grid md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="nama_property" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Nama Properti</label>
                    <input type="text" id="nama_property" name="nama_property" value="{{ old('nama_property', $property?->nama_property) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                    @error('nama_property') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="group" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Group</label>
                    <input type="text" id="group" name="group" value="{{ old('group', $property?->group) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    @error('group') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="unit" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Unit</label>
                    <input type="text" id="unit" name="unit" value="{{ old('unit', $property?->unit) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    @error('unit') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6">
            <h3 class="text-[14px] font-semibold text-[#1a1c1c] mb-5">Spesifikasi</h3>
            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label for="tipe" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Tipe</label>
                    <select id="tipe" name="tipe" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                        <option value="Ruko" @selected(old('tipe', $property?->tipe) === 'Ruko')>Ruko</option>
                        <option value="Villa" @selected(old('tipe', $property?->tipe) === 'Villa')>Villa</option>
                    </select>
                    @error('tipe') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tingkat" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Tingkat</label>
                    <input type="number" step="0.1" id="tingkat" name="tingkat" value="{{ old('tingkat', $property?->tingkat) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                    @error('tingkat') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="lebar" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Lebar (m)</label>
                    <input type="number" step="0.01" id="lebar" name="lebar" value="{{ old('lebar', $property?->lebar) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                    @error('lebar') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="panjang" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Panjang (m)</label>
                    <input type="number" step="0.01" id="panjang" name="panjang" value="{{ old('panjang', $property?->panjang) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                    @error('panjang') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Hadap</label>
                    <div class="flex flex-wrap gap-3 mt-1">
                        @foreach(['Utara', 'Timur', 'Selatan', 'Barat'] as $arah)
                        <label class="flex items-center gap-1.5 text-[14px] cursor-pointer">
                            <input type="checkbox" name="hadap[]" value="{{ $arah }}" @checked(in_array($arah, old('hadap', $property?->hadap ?? []))) class="rounded border-[#c4c7c7] text-[#745b1b] focus:ring-[#745b1b]/30">
                            {{ $arah }}
                        </label>
                        @endforeach
                    </div>
                    @error('hadap') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">&nbsp;</label>
                    <label class="flex items-center gap-2 text-[14px] cursor-pointer mt-1">
                        <input type="checkbox" name="carport" value="1" @checked(old('carport', $property?->carport)) class="rounded border-[#c4c7c7] text-[#745b1b] focus:ring-[#745b1b]/30">
                        Carport
                    </label>
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6">
            <h3 class="text-[14px] font-semibold text-[#1a1c1c] mb-5">Harga & Status</h3>
            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label for="price" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Harga (Rp)</label>
                    <input type="number" id="price" name="price" value="{{ old('price', $property?->price) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                    @error('price') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Status</label>
                    <select id="status" name="status" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                        <option value="In Stock" @selected(old('status', $property?->status) === 'In Stock')>In Stock</option>
                        <option value="Sold Out" @selected(old('status', $property?->status) === 'Sold Out')>Sold Out</option>
                    </select>
                    @error('status') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="siap" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Siap</label>
                    <select id="siap" name="siap" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                        <option value="Siap Huni" @selected(old('siap', $property?->siap) === 'Siap Huni')>Siap Huni</option>
                        <option value="Siap Kosong" @selected(old('siap', $property?->siap) === 'Siap Kosong')>Siap Kosong</option>
                        <option value="Siap Huni Renovasi" @selected(old('siap', $property?->siap) === 'Siap Huni Renovasi')>Siap Huni Renovasi</option>
                    </select>
                    @error('siap') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">&nbsp;</label>
                    <label class="flex items-center gap-2 text-[14px] cursor-pointer mt-1">
                        <input type="checkbox" name="featured" value="1" @checked(old('featured', $property?->featured)) class="rounded border-[#c4c7c7] text-[#745b1b] focus:ring-[#745b1b]/30">
                        Featured (tampil di halaman utama)
                    </label>
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6">
            <h3 class="text-[14px] font-semibold text-[#1a1c1c] mb-5">Lokasi & Media</h3>
            <div class="grid md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="kawasan" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Kawasan</label>
                    <input type="text" id="kawasan" name="kawasan" value="{{ old('kawasan', $property?->kawasan ? implode(', ', $property->kawasan) : '') }}" placeholder="Pisahkan dengan koma" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
                    <p class="text-[14px] text-[#444748] mt-1">Pisahkan dengan koma (contoh: BSD City, Alam Sutera)</p>
                    @error('kawasan') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="maps_link" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Google Maps Link</label>
                    <input type="url" id="maps_link" name="maps_link" value="{{ old('maps_link', $property?->maps_link) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" placeholder="https://maps.google.com/...">
                    @error('maps_link') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6">
            <h3 class="text-[14px] font-semibold text-[#1a1c1c] mb-5">Foto Properti</h3>
            <div class="space-y-4">
                <div>
                    <label for="images" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Tambah Foto</label>
                    <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2 text-[14px] bg-white file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[12px] file:font-semibold file:bg-[#745b1b]/10 file:text-[#745b1b] hover:file:bg-[#745b1b]/20">
                    <p class="text-[14px] text-[#444748] mt-1.5">Format: JPG, PNG, WebP. Maks 5MB per file. Foto pertama akan menjadi foto utama.</p>
                    @error('images.*') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
                </div>

                @if($property && $property->images->isNotEmpty())
                <div>
                    <p class="text-[14px] font-semibold text-[#444748] mb-2.5">Foto Saat Ini (klik untuk jadikan utama, centang untuk hapus)</p>
                    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3">
                        @foreach($property->images as $img)
                        <div class="relative group">
                            <img src="{{ $img->url() }}" class="w-full aspect-[4/3] object-cover rounded-lg border border-[#c4c7c7]">
                            <div class="absolute inset-0 bg-[#1a1c1c]/0 group-hover:bg-[#1a1c1c]/40 rounded-lg transition-colors flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100">
                                <a href="{{ route('agent.property.primary-image', [$property, $img]) }}" class="p-1.5 bg-white/90 rounded-lg hover:bg-white transition-colors {{ $img->is_primary ? 'ring-2 ring-[#745b1b]' : '' }}" title="Jadikan utama">
                                    <span class="material-symbols-outlined text-[14px] {{ $img->is_primary ? 'text-[#745b1b]' : 'text-[#444748]' }}">bookmark</span>
                                </a>
                                <label class="p-1.5 bg-white/90 rounded-lg hover:bg-white transition-colors cursor-pointer">
                                    <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" class="rounded border-[#c4c7c7] text-red focus:ring-red/30">
                                </label>
                            </div>
                            @if($img->is_primary)
                            <span class="absolute top-1.5 left-1.5 text-[10px] font-semibold bg-[#745b1b] text-white px-1.5 py-0.5 rounded">Utama</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-[#1a1c1c] text-white px-6 py-3 rounded-lg text-[12px] font-semibold hover:opacity-90 transition-opacity">
                {{ $property ? 'Simpan Perubahan' : 'Tambah Properti' }}
            </button>
            <a href="{{ route('agent.dashboard') }}" class="px-6 py-3 rounded-lg text-[12px] font-semibold text-[#444748] hover:bg-[#e8e8e8] transition-colors">Batal</a>
        </div>
    </form>
</div>
@endsection
