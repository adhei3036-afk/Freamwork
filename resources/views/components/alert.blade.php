@props(['tipe' => 'info'])

@php
    $warna = [
        'sukses' => '#dcfce7',
        'bahaya' => '#fee2e2',
        'info' => '#dbeafe',
    ];

    $warnaLatar = $warna[$tipe] ?? $warna['info'];
@endphp

<div style="
    background: {{ $warnaLatar }};
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 6px;
">
    {{ $slot }}
</div>