@props(['value' => 0, 'warna' => null])
@php
    $v = max(0, min(100, (float) $value));
    $teks = number_format((float) $value, 2, ',', '.').'%';
@endphp
<div style="display:flex;align-items:center;gap:8px">
    <div class="progress-x" style="flex:1;@if($warna)--c:{{ $warna }}@endif"><div class="bar" data-width="{{ $v }}" style="width: {{ $v }}%"></div></div>
    <span style="min-width:58px;font-size:13px">{{ $teks }}</span>
</div>
