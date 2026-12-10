@props(['name' => 'sparkles'])
@php
$paths = [
 'home'=>'<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>',
 'book'=>'<path d="M12 5c-3-2-6-2-10-1v15c4-1 7-1 10 1 3-2 6-2 10-1V4c-4-1-7-1-10 1Z"/><path d="M12 5v15"/>',
 'target'=>'<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
 'bell'=>'<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
 'chart'=>'<path d="M4 3v18h17M8 16v-5m5 5V6m5 10V9"/>',
 'edit'=>'<path d="M12 4H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h13a2 2 0 0 0 2-2v-7M14 4l3-3 5 5-3 3-8 8-5 1 1-5Z"/>',
 'user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
 'users'=>'<circle cx="9" cy="8" r="3"/><path d="M2 21v-2a7 7 0 0 1 14 0v2m1-17a3 3 0 0 1 0 6m2 4a6 6 0 0 1 3 5v2"/>',
 'logout'=>'<path d="M9 4H4v16h5m0-8h13m-5-5 5 5-5 5"/>',
 'clock'=>'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
 'calendar'=>'<rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 11h18m-12 4h2m3 0h2"/>',
 'check'=>'<path d="m5 12 4 4L19 6"/>',
 'chevron'=>'<path d="m9 5 7 7-7 7"/>',
 'sparkles'=>'<path d="m12 3 2.5 6.5L21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5Z"/>',
 'shield'=>'<path d="m12 3 9 4v6c0 5-9 9-9 9s-9-4-9-9V7z"/><path d="m8 12 3 3 5-6"/>',
 'search'=>'<circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>',
 'eye'=>'<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
 'sun'=>'<circle cx="12" cy="12" r="4"/><path d="M12 1v2m0 18v2M1 12h2m18 0h2M4 4l2 2m12 12 2 2M4 20l2-2M18 6l2-2"/>',
 'info'=>'<circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-10v.1"/>',
 'menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>',
 'stopwatch'=>'<path d="M9 2h6M12 2v3m6 0 2 2"/><circle cx="12" cy="14" r="8"/><path d="m8 14 3 3 5-6"/>',
 'heart'=>'<path d="M20 4a5 5 0 0 0-8 2 5 5 0 0 0-8-2c-5 5 8 16 8 16S25 9 20 4Z"/>',
];
@endphp
<svg {{ $attributes->class(['icon']) }} width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$name] ?? $paths['sparkles'] !!}</svg>
