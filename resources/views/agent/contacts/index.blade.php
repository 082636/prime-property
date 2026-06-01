@extends('layouts.agent')

@section('title', 'Pesan Masuk')

@section('content')
<section class="space-y-2 mb-8">
    <h2 class="text-[48px] font-semibold text-[#1a1c1c] tracking-tighter" style="line-height: 1.1; letter-spacing: -0.02em;">Pesan Masuk</h2>
    <p class="text-[16px] text-[#444748] max-w-2xl" style="line-height: 1.6;">Kelola pesan dari pengunjung yang mengisi formulir hubungi kami.</p>
</section>

<section class="space-y-6">
    @if(session('success'))
        <div class="bg-[#d9f0d9] border border-[#8fc88f] text-[#1a5c1a] px-6 py-4 rounded-xl text-[14px] font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <a href="{{ route('agent.contacts.index') }}" class="px-4 py-2 text-[12px] font-semibold rounded-lg transition-all duration-200 {{ request('filter') === null ? 'bg-[#1c1b1b] text-white' : 'bg-white border border-[#c4c7c7] text-[#444748] hover:bg-[#e8e8e8]' }}">Semua</a>
            <a href="{{ route('agent.contacts.index', ['filter' => 'unread']) }}" class="px-4 py-2 text-[12px] font-semibold rounded-lg transition-all duration-200 {{ request('filter') === 'unread' ? 'bg-[#1c1b1b] text-white' : 'bg-white border border-[#c4c7c7] text-[#444748] hover:bg-[#e8e8e8]' }}">Belum Dibaca @if($unreadCount > 0)<span class="ml-1.5 bg-[#745b1b] text-white text-[10px] px-1.5 py-0.5 rounded-full">{{ $unreadCount }}</span>@endif</a>
            <a href="{{ route('agent.contacts.index', ['filter' => 'read']) }}" class="px-4 py-2 text-[12px] font-semibold rounded-lg transition-all duration-200 {{ request('filter') === 'read' ? 'bg-[#1c1b1b] text-white' : 'bg-white border border-[#c4c7c7] text-[#444748] hover:bg-[#e8e8e8]' }}">Sudah Dibaca</a>
        </div>
    </div>

    <div class="bg-white border border-[#c4c7c7] rounded-xl overflow-hidden divide-y divide-[#c4c7c7]">
        @forelse($contacts as $contact)
        <a href="{{ route('agent.contacts.show', $contact) }}" class="flex items-start gap-4 p-6 hover:bg-[#f3f3f3] transition-colors group {{ $contact->isRead() ? '' : 'bg-[#faf8f4]' }}">
            <div class="w-10 h-10 rounded-xl bg-[#e2e2e2] flex items-center justify-center text-sm font-semibold text-[#1a1c1c] shrink-0">{{ substr($contact->nama, 0, 1) }}</div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between mb-1">
                    <div class="flex items-center gap-2">
                        <span class="text-[14px] font-semibold text-[#1a1c1c]">{{ $contact->nama }}</span>
                        @if(!$contact->isRead())
                        <span class="w-2 h-2 rounded-full bg-[#745b1b]"></span>
                        @endif
                    </div>
                    <span class="text-[11px] text-[#444748]/60">{{ $contact->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-[12px] text-[#444748] mb-0.5">{{ $contact->email }} &middot; {{ $contact->no_hp }}</p>
                <p class="text-[13px] text-[#444748]/80 truncate">{{ $contact->pesan }}</p>
            </div>
            <span class="material-symbols-outlined text-[#444748] group-hover:translate-x-1 transition-transform mt-1">chevron_right</span>
        </a>
        @empty
        <div class="p-12 text-center">
            <span class="material-symbols-outlined text-[48px] text-[#c4c7c7] mb-4">mail</span>
            <p class="text-[16px] text-[#444748] font-medium">Belum ada pesan</p>
            <p class="text-[13px] text-[#444748]/60 mt-1">Pesan dari formulir hubungi kami akan muncul di sini.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-5">
        {{ $contacts->links() }}
    </div>
</section>
@endsection
