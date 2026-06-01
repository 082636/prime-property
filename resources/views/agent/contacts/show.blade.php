@extends('layouts.agent')

@section('title', 'Pesan dari ' . $contact->nama)

@section('content')
<section class="space-y-2 mb-8">
    <a href="{{ route('agent.contacts.index') }}" class="inline-flex items-center gap-1 text-[12px] font-semibold text-[#444748] hover:text-[#1a1c1c] transition-colors mb-4">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
    <h2 class="text-[48px] font-semibold text-[#1a1c1c] tracking-tighter" style="line-height: 1.1; letter-spacing: -0.02em;">Pesan Masuk</h2>
</section>

<section class="max-w-3xl">
    @if(session('success'))
        <div class="bg-[#d9f0d9] border border-[#8fc88f] text-[#1a5c1a] px-6 py-4 rounded-xl text-[14px] font-medium mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-[#c4c7c7] rounded-xl p-8 space-y-6">
        <div class="flex items-start justify-between">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-[#e2e2e2] flex items-center justify-center text-xl font-semibold text-[#1a1c1c]">{{ substr($contact->nama, 0, 1) }}</div>
                <div>
                    <h3 class="text-[20px] font-semibold text-[#1a1c1c]">{{ $contact->nama }}</h3>
                    <p class="text-[13px] text-[#444748]">{{ $contact->email }} &middot; {{ $contact->no_hp }}</p>
                </div>
            </div>
            <span class="text-[12px] text-[#444748]/60">{{ $contact->created_at->format('d M Y, H:i') }}</span>
        </div>

        <hr class="border-[#c4c7c7]">

        <div>
            <p class="text-[12px] font-semibold text-[#444748] uppercase tracking-widest mb-3">Pesan</p>
            <div class="text-[15px] text-[#1a1c1c] leading-relaxed whitespace-pre-wrap">{{ $contact->pesan }}</div>
        </div>

        <hr class="border-[#c4c7c7]">

        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                @if($contact->isRead())
                <span class="text-[11px] text-[#444748]/60 flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">check_circle</span>
                    Dibaca {{ $contact->read_at->diffForHumans() }}
                </span>
                @else
                <span class="text-[11px] text-[#745b1b] font-semibold flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px]">mark_email_unread</span>
                    Belum dibaca
                </span>
                @endif
            </div>
            <form method="POST" action="{{ route('agent.contacts.destroy', $contact) }}" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="flex items-center gap-1.5 px-4 py-2 text-[12px] font-semibold text-[#c0392b] bg-white border border-[#e8b4b4] rounded-lg hover:bg-[#fdf2f2] transition-colors">
                    <span class="material-symbols-outlined text-[14px]">delete</span>
                    Hapus Pesan
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
