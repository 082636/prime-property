@extends('layouts.agent')

@section('title', $user ? 'Edit User' : 'Tambah User')

@section('content')
<div class="mb-6">
    <a href="{{ route('agent.users.index') }}" class="inline-flex items-center gap-1.5 text-[14px] text-[#444748] hover:text-[#1a1c1c] transition-colors">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
</div>

<div class="max-w-2xl">
    <div class="mb-6">
        <h2 class="text-[24px] font-semibold text-[#1a1c1c]" style="font-weight: 500;">{{ $user ? 'Edit User' : 'Tambah User' }}</h2>
        <p class="text-[14px] text-[#444748] mt-0.5">{{ $user ? 'Perbarui data user' : 'Buat user baru untuk akses agent' }}</p>
    </div>

    <form method="POST" action="{{ $user ? route('agent.users.update', $user) : route('agent.users.store') }}" class="space-y-6">
        @csrf
        @if($user) @method('PUT') @endif

        <div class="bg-white border border-[#c4c7c7] rounded-xl p-6 space-y-5">
            <div>
                <label for="name" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user?->name) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                @error('name') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user?->email) }}" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                @error('email') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Password {{ $user ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <input type="password" id="password" name="password" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" {{ $user ? '' : 'required' }}>
                @error('password') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]">
            </div>

            <div>
                <label for="role" class="block text-[14px] font-semibold text-[#1a1c1c] mb-1.5">Role</label>
                <select id="role" name="role" class="w-full border border-[#c4c7c7] rounded-lg px-3 py-2.5 text-[14px] bg-white focus:outline-none focus:ring-1 focus:ring-[#1a1c1c]" required>
                    <option value="admin" @selected(old('role', $user?->role) === 'admin')>Admin</option>
                    <option value="superadmin" @selected(old('role', $user?->role) === 'superadmin')>Superadmin</option>
                </select>
                @error('role') <p class="text-red text-[14px] mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="w-4 h-4 rounded border-[#c4c7c7] accent-[#1a1c1c]" @checked(old('is_active', $user?->is_active ?? true))>
                <label for="is_active" class="text-[14px] font-medium text-[#1a1c1c]">Aktif</label>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-[#1a1c1c] text-white px-8 py-3 text-[12px] font-semibold tracking-widest uppercase rounded-lg hover:opacity-90 transition-all">
                {{ $user ? 'Simpan Perubahan' : 'Buat User' }}
            </button>
            <a href="{{ route('agent.users.index') }}" class="px-8 py-3 text-[12px] font-semibold text-[#444748] border border-[#c4c7c7] rounded-lg hover:bg-[#e8e8e8] transition-colors">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
