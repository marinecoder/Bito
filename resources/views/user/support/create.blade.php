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
                <div class="inner-title">New Support Ticket</div>
                <p style="font-size:.78rem;color:#555;margin-top:2px;">Describe your issue and we'll get back to you</p>
            </div>
        </div>

        <div class="max-w-2xl mx-auto">
            <div class="bg-[#111] border border-[#1e1e1e] rounded-[13px] p-[18px]">
                <form method="POST" action="{{ route('support.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">
                            Subject <span class="text-red2">*</span>
                        </label>
                        <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="255"
                               style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;"
                               onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'"
                               placeholder="Brief summary of your issue" />
                        @error('subject')
                            <p style="font-size:.72rem;color:#ff4560;margin-top:4px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">
                            Priority
                        </label>
                        <select name="priority"
                                style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;">
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>

                    <div>
                        <label style="display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:.07em;color:#444;margin-bottom:6px;">
                            Message <span class="text-red2">*</span>
                        </label>
                        <textarea name="message" rows="6" required minlength="10"
                                  style="background:#111;border:1px solid #1e1e1e;border-radius:10px;padding:13px 15px;color:#fff;font-size:.88rem;width:100%;outline:none;resize:vertical;"
                                  onfocus="this.style.borderColor='#2a2a2a'" onblur="this.style.borderColor='#1e1e1e'"
                                  placeholder="Describe your issue in detail...">{{ old('message') }}</textarea>
                        @error('message')
                            <p style="font-size:.72rem;color:#ff4560;margin-top:4px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            style="width:100%;padding:14px;border-radius:12px;background:#4a6cf7;color:#fff;font-size:.95rem;font-weight:500;border:none;cursor:pointer;"
                            onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                        Submit Ticket
                    </button>
                </form>
            </div>
        </div>

    </div>

@endsection