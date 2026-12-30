@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    <div class="inner-page">

        <div class="inner-hdr">
            <a href="{{ route('support') }}" class="inner-back"><i class="fa-solid fa-chevron-left"></i></a>
            <div>
                <div class="inner-title">{{ $ticket->subject }}</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Ticket {{ $ticket->ticket_id }}</p>
            </div>
        </div>

        <div class="max-w-3xl mx-auto">

            {{-- Ticket Info Bar --}}
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[13px] mb-4 flex flex-wrap items-center gap-4" style="font-size:.82rem;">
                <div>
                    <span class="text-[#555]">Status:</span>
                    @if($ticket->status === 'open')
                        <span class="px-2 py-0.5 rounded-full bg-[rgba(245,197,66,.1)] text-ylw ml-1" style="font-size:.72rem;font-weight:500;">Open</span>
                    @elseif($ticket->status === 'answered')
                        <span class="px-2 py-0.5 rounded-full bg-[rgba(0,212,124,.1)] text-grn ml-1" style="font-size:.72rem;font-weight:500;">Answered</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-[rgba(85,85,85,.1)] text-[#555] ml-1" style="font-size:.72rem;font-weight:500;">Closed</span>
                    @endif
                </div>
                <div>
                    <span class="text-[#555]">Priority:</span>
                    <span class="text-white font-medium ml-1 capitalize">{{ $ticket->priority }}</span>
                </div>
                <div>
                    <span class="text-[#555]">Created:</span>
                    <span class="text-white ml-1">{{ $ticket->created_at->format('M d, Y h:i A') }}</span>
                </div>
            </div>

            {{-- Messages Thread --}}
            <div class="space-y-4 mb-6">
                @foreach($messages as $msg)
                    <div class="flex {{ $msg->sender_type === 'user' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[80%] rounded-[13px] p-[13px] border {{ $msg->sender_type === 'user' ? 'bg-[rgba(74,108,247,.07)] border-[rgba(74,108,247,.2)]' : 'bg-[#111] border-[#1e1e1e]' }}">
                            <div class="flex items-center gap-2 mb-2">
                                @if($msg->sender_type === 'admin')
                                    <div style="width:24px;height:24px;border-radius:50%;background:rgba(0,212,124,.12);display:flex;align-items:center;justify-content:center;">
                                        <i class="fa-solid fa-shield-halved" style="font-size:.6rem;color:#00d47c;"></i>
                                    </div>
                                    <span style="font-size:.72rem;font-weight:600;color:#00d47c;">Support Team</span>
                                @else
                                    <div style="width:24px;height:24px;border-radius:50%;background:rgba(74,108,247,.15);display:flex;align-items:center;justify-content:center;">
                                        <i class="fa-solid fa-user" style="font-size:.6rem;color:#6e8efb;"></i>
                                    </div>
                                    <span style="font-size:.72rem;font-weight:600;color:#6e8efb;">You</span>
                                @endif
                                <span style="font-size:.72rem;color:#555;">{{ $msg->created_at->format('M d, Y h:i A') }}</span>
                            </div>
                            <p style="font-size:.82rem;color:#fff;white-space:pre-wrap;">{{ $msg->message }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Reply Form --}}
            @if($ticket->status !== 'closed')
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[15px]">
                    <p style="font-size:.72rem;font-weight:500;color:#444;text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px;">Reply</p>
                    <form method="POST" action="{{ route('support.reply', $ticket->ticket_id) }}" class="space-y-4">
                        @csrf
                        <textarea name="message" rows="4" required minlength="5"
                                  style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;resize:vertical;"
                                  onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'"
                                  placeholder="Type your reply..."></textarea>
                        @error('message')
                            <p style="font-size:.72rem;color:#ff4560;margin-top:4px;">{{ $message }}</p>
                        @enderror
                        <div class="flex justify-end">
                            <button type="submit"
                                    style="padding:10px 24px;border-radius:10px;background:#4a6cf7;color:#fff;font-size:.88rem;font-weight:500;border:none;cursor:pointer;"
                                    onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                                Send Reply
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-5 text-center">
                    <p style="font-size:.82rem;color:#555;">This ticket has been closed. If you need further assistance, please create a new ticket.</p>
                </div>
            @endif

        </div>

    </div>

@endsection