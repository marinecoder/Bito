@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    <div class="inner-page">

        <div class="inner-hdr" style="justify-content:space-between;">
            <div>
                <div class="inner-title">Support Tickets</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">View and manage your support conversations</p>
            </div>
            <a href="{{ route('support.create') }}"
               style="display:inline-flex;align-items:center;gap:6px;padding:10px 16px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;text-decoration:none;"
               onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                <i class="fa-solid fa-plus" style="font-size:.75rem;"></i>
                New Ticket
            </a>
        </div>

        @if($tickets->count() > 0)
            <div class="space-y-3">
                @foreach($tickets as $ticket)
                    <a href="{{ route('support.show', $ticket->ticket_id) }}"
                       class="block bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px] transition-all"
                       style="text-decoration:none;"
                       onmouseover="this.style.borderColor='rgba(74,108,247,.4)'" onmouseout="this.style.borderColor='#1e1e1e'">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span style="font-size:.72rem;font-family:monospace;color:#555;">{{ $ticket->ticket_id }}</span>
                                    @if($ticket->status === 'open')
                                        <span class="px-2 py-0.5 rounded-full bg-[rgba(245,197,66,.1)] text-ylw" style="font-size:.72rem;font-weight:500;">Open</span>
                                    @elseif($ticket->status === 'answered')
                                        <span class="px-2 py-0.5 rounded-full bg-[rgba(0,212,124,.1)] text-grn" style="font-size:.72rem;font-weight:500;">Answered</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-[rgba(85,85,85,.1)] text-[#555]" style="font-size:.72rem;font-weight:500;">Closed</span>
                                    @endif
                                    @if($ticket->priority === 'high')
                                        <span class="px-2 py-0.5 rounded-full bg-[rgba(255,69,96,.1)] text-red2" style="font-size:.72rem;font-weight:500;">High</span>
                                    @endif
                                </div>
                                <h3 style="font-size:.88rem;font-weight:500;color:#fff;" class="truncate">
                                    {{ $ticket->subject }}
                                </h3>
                                @if($ticket->latestMessage)
                                    <p class="truncate mt-1 text-[#555]" style="font-size:.78rem;">
                                        {{ $ticket->latestMessage->sender_type === 'admin' ? 'Admin: ' : 'You: ' }}{{ Str::limit($ticket->latestMessage->message, 80) }}
                                    </p>
                                @endif
                            </div>
                            <div class="text-right shrink-0">
                                <p style="font-size:.72rem;color:#555;">{{ $ticket->updated_at->diffForHumans() }}</p>
                                <p style="font-size:.72rem;color:#555;margin-top:2px;">{{ $ticket->messages()->count() }} {{ Str::plural('message', $ticket->messages()->count()) }}</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $tickets->links() }}
            </div>
        @else
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-8 text-center">
                <div style="display:inline-flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:50%;background:rgba(74,108,247,.1);margin-bottom:16px;">
                    <i class="fa-regular fa-comments" style="font-size:1.3rem;color:#6e8efb;"></i>
                </div>
                <h3 style="font-size:1rem;font-weight:500;color:#fff;margin-bottom:8px;">No Support Tickets</h3>
                <p style="font-size:.82rem;color:#aaa;margin-bottom:16px;">You haven't created any support tickets yet.</p>
                <a href="{{ route('support.create') }}"
                   style="display:inline-flex;align-items:center;gap:6px;padding:10px 18px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.82rem;font-weight:500;text-decoration:none;">
                    <i class="fa-solid fa-plus" style="font-size:.75rem;"></i>
                    Create Your First Ticket
                </a>
            </div>
        @endif

    </div>

@endsection