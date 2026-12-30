@php
    $u = Auth::user();
@endphp
@if($u && $u->dashboard_banner_enabled && trim((string) $u->dashboard_banner_message) !== '')
    @php
        $type = $u->dashboard_banner_type ?: 'warning';
        $palette = [
            'success' => ['accent' => '#10b981', 'icon' => 'fa-circle-check',        'title' => 'Notice'],
            'danger'  => ['accent' => '#ef4444', 'icon' => 'fa-circle-exclamation',  'title' => 'Important'],
            'warning' => ['accent' => '#f59e0b', 'icon' => 'fa-triangle-exclamation','title' => 'Notice'],
        ];
        $p = $palette[$type] ?? $palette['warning'];
        $accent = $p['accent'];
    @endphp
    <div x-data="{ show: true }" x-show="show"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         style="margin-bottom:14px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;background:linear-gradient(90deg,{{ $accent }}14 0%,{{ $accent }}08 100%);border:1px solid {{ $accent }}40;border-radius:12px;padding:11px 14px;gap:10px;">
            <div style="display:flex;align-items:flex-start;gap:10px;flex:1;min-width:0;">
                <div style="width:32px;height:32px;border-radius:50%;background:{{ $accent }}1f;border:1px solid {{ $accent }}4d;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:{{ $accent }};font-size:.82rem;">
                    <i class="fa-solid {{ $p['icon'] }}"></i>
                </div>
                <div style="min-width:0;">
                    <p style="font-size:.82rem;font-weight:600;color:{{ $accent }};margin:0 0 2px;">{{ $p['title'] }}</p>
                    <p style="font-size:.76rem;color:#9ca3af;margin:0;line-height:1.5;white-space:pre-line;">{{ $u->dashboard_banner_message }}</p>
                </div>
            </div>
            <button @click="show = false" type="button"
                    style="width:26px;height:26px;border-radius:50%;background:rgba(255,255,255,.04);border:1px solid #222;color:#666;font-size:.72rem;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>
@endif
