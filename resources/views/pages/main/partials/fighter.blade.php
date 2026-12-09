{{-- Rigged SVG taekwondo fighter. Each limb group rotates around its joint (data-o = svgOrigin). --}}
@php $c = $color ?? '#e8203e'; $skin = $skin ?? '#c98a5e'; $id = $id ?? 'f'; @endphp
<svg viewBox="0 0 200 420" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
  <defs>
    <linearGradient id="{{ $id }}-dobok" x1="0" x2="1">
      <stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#cfd3dc"/>
    </linearGradient>
    <linearGradient id="{{ $id }}-hogu" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="{{ $c }}"/><stop offset="1" stop-color="{{ $c }}" stop-opacity=".75"/>
    </linearGradient>
  </defs>
  <g class="j-root">
    {{-- back leg --}}
    <g class="j-legB" data-o="100 212">
      <rect x="87" y="206" width="26" height="90" rx="13" fill="#b9bdc7"/>
      <g class="j-shinB" data-o="100 292">
        <rect x="88" y="286" width="24" height="82" rx="12" fill="#b9bdc7"/>
        <rect x="88" y="340" width="24" height="22" rx="6" fill="{{ $c }}" opacity=".85"/>
        <ellipse cx="108" cy="370" rx="17" ry="8" fill="#d9dce3"/>
      </g>
    </g>
    {{-- torso + head + arms --}}
    <g class="j-torso" data-o="100 212">
      <g class="j-armB" data-o="100 128">
        <rect x="90" y="120" width="20" height="58" rx="10" fill="#b9bdc7"/>
        <g class="j-foreB" data-o="100 174">
          <rect x="91" y="168" width="18" height="50" rx="9" fill="{{ $skin }}" opacity=".9"/>
          <circle cx="100" cy="222" r="12" fill="{{ $c }}"/>
        </g>
      </g>
      <rect x="76" y="112" width="48" height="110" rx="18" fill="url(#{{ $id }}-dobok)"/>
      <rect x="78" y="122" width="44" height="66" rx="14" fill="url(#{{ $id }}-hogu)"/>
      <path d="M86 140 h28 M86 156 h28" stroke="rgba(255,255,255,.35)" stroke-width="3" stroke-linecap="round"/>
      <rect x="76" y="196" width="48" height="10" rx="3" fill="#111"/>
      <path d="M118 204 l10 22 M114 204 l4 24" stroke="#111" stroke-width="6" stroke-linecap="round"/>
      <g class="j-head" data-o="100 112">
        <rect x="93" y="100" width="14" height="16" rx="5" fill="{{ $skin }}"/>
        <circle cx="100" cy="84" r="22" fill="{{ $skin }}"/>
        <path d="M76 86 a24 24 0 0 1 48 0 v8 h-7 v-6 a17 17 0 0 0 -34 0 v6 h-7z" fill="{{ $c }}"/>
        <rect x="74" y="80" width="8" height="22" rx="4" fill="{{ $c }}"/>
        <rect x="110" y="84" width="14" height="4" rx="2" fill="#111"/>
        <path d="M120 96 q4 2 0 5" stroke="#111" stroke-width="2" fill="none"/>
      </g>
      <g class="j-armF" data-o="100 128">
        <rect x="90" y="120" width="20" height="58" rx="10" fill="url(#{{ $id }}-dobok)"/>
        <g class="j-foreF" data-o="100 174">
          <rect x="91" y="168" width="18" height="50" rx="9" fill="{{ $skin }}"/>
          <circle cx="100" cy="222" r="12" fill="{{ $c }}"/>
          <circle cx="104" cy="218" r="4" fill="rgba(255,255,255,.35)"/>
        </g>
      </g>
    </g>
    {{-- front leg --}}
    <g class="j-legF" data-o="100 212">
      <rect x="87" y="206" width="26" height="90" rx="13" fill="url(#{{ $id }}-dobok)"/>
      <g class="j-shinF" data-o="100 292">
        <rect x="88" y="286" width="24" height="82" rx="12" fill="url(#{{ $id }}-dobok)"/>
        <rect x="88" y="340" width="24" height="22" rx="6" fill="{{ $c }}"/>
        <ellipse cx="110" cy="370" rx="18" ry="8" fill="#fff"/>
      </g>
    </g>
  </g>
</svg>
<div class="shadow"></div>
