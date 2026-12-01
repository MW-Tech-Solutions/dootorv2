@php
    $logoSize = $size ?? 32;
    $logoClass = $class ?? 'rounded';
    $logoAlt = $alt ?? (($settings->platform_name ?? 'DOOTOR ENTERPRISES') . ' Logo');
    $gradId = 'goldLogo_' . substr(md5(uniqid('', true)), 0, 8);
    $logoPath = $settings->logo_url ?? null;
    $hasValidLogo = !empty($logoPath) && app_file_exists($logoPath);
    $eFill = !empty($darkBg) ? '#FFFFFF' : '#004225';
    $dInnerFill = !empty($darkBg) ? '#001a0c' : '#FFFFFF';
@endphp
@if($hasValidLogo)
    <img src="{{ app_file_url($logoPath) }}" alt="{{ $logoAlt }}" class="{{ $logoClass }}" style="height: {{ $logoSize }}px; width: {{ $logoSize }}px; object-fit: contain; flex-shrink: 0;" onerror="this.style.display='none'; if(this.nextElementSibling){ this.nextElementSibling.style.display='inline-block'; }">
@endif
<svg width="{{ $logoSize }}" height="{{ $logoSize }}" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0" style="{{ $hasValidLogo ? 'display: none;' : '' }}">
    <path d="M20 20C40 20 52 32 52 50C52 68 40 80 20 80C14 80 14 74 14 74V26C14 26 14 20 20 20Z" fill="url(#{{ $gradId }})" />
    <path d="M28 32C38 32 44 40 44 50C44 60 38 68 28 68V32Z" fill="{{ $dInnerFill }}" />
    <path d="M50 24H80V35H64V44H76V53H64V63H80V74H50V24Z" fill="{{ $eFill }}" />
    <defs>
        <linearGradient id="{{ $gradId }}" x1="14" y1="20" x2="52" y2="80" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#FFE57F" />
            <stop offset="50%" stop-color="#D4AF37" />
            <stop offset="100%" stop-color="#AA820A" />
        </linearGradient>
    </defs>
</svg>
