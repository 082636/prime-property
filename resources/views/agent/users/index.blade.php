@extends('layouts.agent')

@section('title', 'Kelola User')

@section('content')
<section class="space-y-2 mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-[48px] font-semibold text-[#1a1c1c] tracking-tighter" style="line-height: 1.1; letter-spacing: -0.02em;">Kelola User</h2>
            <p class="text-[16px] text-[#444748] max-w-2xl mt-1" style="line-height: 1.6;">Atur akses admin dan superadmin platform.</p>
        </div>
        <a href="{{ route('agent.users.create') }}" class="bg-[#1a1c1c] text-white px-6 py-3 text-[12px] font-semibold tracking-widest uppercase rounded-lg hover:opacity-90 transition-all flex items-center gap-2">
            <span class="material-symbols-outlined text-[16px]">add</span>
            Tambah User
        </a>
    </div>
</section>

<section class="space-y-6">
    @if(session('success'))
        <div class="bg-[#d9f0d9] border border-[#8fc88f] text-[#1a5c1a] px-6 py-4 rounded-xl text-[14px] font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-[#fce4e4] border border-[#e8b4b4] text-[#8c1c1c] px-6 py-4 rounded-xl text-[14px] font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-[#c4c7c7] rounded-xl overflow-hidden">
        <table class="w-full text-[14px]">
            <thead>
                <tr class="bg-[#f3f3f3] text-[12px] font-semibold text-[#444748] uppercase tracking-widest">
                    <th class="text-left px-6 py-4">Nama</th>
                    <th class="text-left px-6 py-4">Email</th>
                    <th class="text-left px-6 py-4">Role</th>
                    <th class="text-left px-6 py-4">Status</th>
                    <th class="text-left px-6 py-4">Bergabung</th>
                    <th class="text-right px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#c4c7c7]">
                @forelse($users as $user)
                <tr class="hover:bg-[#f9f9f9] transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-[#e2e2e2] flex items-center justify-center text-[12px] font-semibold text-[#1a1c1c]">{{ substr($user->name, 0, 1) }}</div>
                            <span class="font-semibold text-[#1a1c1c]">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-[#444748]">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-lg {{ $user->role === 'superadmin' ? 'bg-[#f0e6d3] text-[#745b1b]' : 'bg-[#e8e8e8] text-[#444748]' }}">
                            {{ $user->role === 'superadmin' ? 'Superadmin' : 'Admin' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->is_active)
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg">Aktif</span>
                        @else
                        <span class="text-[11px] font-semibold text-red-700 bg-red-50 px-2.5 py-1 rounded-lg">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-[#444748]">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('agent.users.edit', $user) }}" class="px-3 py-1.5 text-[11px] font-semibold text-[#444748] border border-[#c4c7c7] rounded-lg hover:bg-[#e8e8e8] transition-colors">
                                Edit
                            </a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('agent.users.destroy', $user) }}" onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 text-[11px] font-semibold text-red-600 border border-[#e8b4b4] rounded-lg hover:bg-[#fdf2f2] transition-colors">
                                    Hapus
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-[#444748]">Belum ada user.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $users->links() }}</div>
</section>
@endsection
