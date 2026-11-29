@props(['name', 'size' => 20])
<svg {{ $attributes }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
@case('pause') <path d="M9 5v14m6-14v14" stroke-width="2.3"/> @break
@case('play') <path d="m8 5 12 7-12 7Z"/> @break
@case('phone') <path d="M22 16.9v3a2 2 0 0 1-2.2 2 18.5 18.5 0 0 1-8-2.8 18 18 0 0 1-5.5-5.5 18.5 18.5 0 0 1-2.8-8A2 2 0 0 1 5.5 3h3a2 2 0 0 1 2 1.7l.6 2.8a2 2 0 0 1-.5 2.1L9.3 11a15 15 0 0 0 3.7 3.7l1.4-1.3a2 2 0 0 1 2.1-.5l2.8.6a2 2 0 0 1 2.7 3.4Z"/> @break
@case('pin') <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/> @break
@case('search') <circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/> @break
@case('user') <circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v2"/> @break
@case('heart') <path d="M20.8 4.6a5.4 5.4 0 0 0-7.6 0L12 5.8l-1.2-1.2a5.4 5.4 0 0 0-7.6 7.6l1.2 1.2L12 21l7.6-7.6 1.2-1.2a5.4 5.4 0 0 0 0-7.6Z"/> @break
@case('cart') <path d="M2 3h3l2.8 11.3a1 1 0 0 0 1 .7h9.8a1 1 0 0 0 1-.8L22 7H6"/><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/> @break
@case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
@case('check') <path d="m5 12 5 5L20 7"/> @break
@case('close') <path d="m6 6 12 12M18 6 6 18"/> @break
@case('chevron') <path d="m6 9 6 6 6-6"/> @break
@case('arrow') <path d="M4 12h15m-6-6 6 6-6 6"/> @break
@case('up-right') <path d="M6 18 18 6M8 6h10v10"/> @break
@case('car') <path d="m5 11 2-5h10l2 5m-14 0h14a2 2 0 0 1 2 2v4H3v-4a2 2 0 0 1 2-2Zm-1 6v2m16-2v2M7 14h.01M17 14h.01"/> @break
@case('grid') <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/> @break
@case('tag') <path d="M20 13 13 20a2 2 0 0 1-3 0l-7-7V4h9l8 6a2 2 0 0 1 0 3Z"/><circle cx="7.5" cy="8.5" r="1"/> @break
@case('wrench') <path d="M14.7 6.3a5 5 0 0 0-6.6 6.6L3 18a2.1 2.1 0 0 0 3 3l5.1-5.1a5 5 0 0 0 6.6-6.6L15 12l-3-3 2.7-2.7Z"/> @break
@case('calendar') <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m-12 5 2 2 4-4"/> @break
@case('truck') <path d="M3 6h12v11H3zM15 10h4l3 4v3h-7"/><circle cx="7.5" cy="18" r="2"/><circle cx="18.5" cy="18" r="2"/> @break
@case('shield') <path d="M12 22s7-4 7-11V5l-7-3-7 3v6c0 7 7 11 7 11Z"/><path d="m9 12 2 2 4-4"/> @break
@case('engine') <path d="M3 12v5m2-1h3l3 3h6l2-3h2V9h-3l-2-2H8l-3 4v5ZM9 4h7m-4 0v3m-9 7h2"/> @break
@case('disc') <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="M12 5v1m6 3-.9.5m.9 5.5-.9-.5M12 18v1m-6-4 .9-.5M6 9l.9.5"/> @break
@case('suspension') <path d="m17 3 4 4m-2-2L5 19m-2-2 4 4m3-7 4 4m-2-6 4 4m-2-6 4 4m-2-6 4 4m-12 4 4 4m-3-8 4 4"/> @break
@case('zap') <path d="m13 2-9 12h7l-1 8 10-12h-7l1-8Z"/> @break
@case('wheel') <circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="1.5"/><path d="M12 6v4.5m-5 5 3.7-2.6m6.3 2.6-3.7-2.6"/> @break
@case('oil') <path d="m9 8-3 3v10h12V9l-3-3V3H9v5Z"/><path d="M9 3h6M12 12c-4 5 4 5 0 0Z"/> @break
@case('sparkles') <path d="m11 2 2.5 7.5L21 12l-7.5 2.5L11 22l-2.5-7.5L1 12l7.5-2.5L11 2Zm8 2v4m-2-2h4"/> @break
@case('droplets') <path d="M12 21a6 6 0 0 0 6-6c0-3-4-7-6-11-2 4-6 8-6 11a6 6 0 0 0 6 6Zm7-13 2-3 2 3M9 15a3 3 0 0 0 3 3"/> @break
@case('settings') <path d="m9 3-1 3-3 1 1 3-2 2 2 2-1 3 3 1 1 3h6l1-3 3-1-1-3 2-2-2-2 1-3-3-1-1-3H9Z"/><circle cx="12" cy="12" r="3"/> @break
@default <path d="m12 3 9 5v8l-9 5-9-5V8l9-5ZM3 8l9 5 9-5m-9 5v8M7.5 5.5l9 5"/> 
@endswitch
</svg>
