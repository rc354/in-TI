@php
    $labelState = $aset->labelState();
    $labelMap = [
        'belum' => ['Belum dibuat', 'secondary'],
        'dibuat' => ['Dibuat, belum dipasang', 'warning text-dark'],
        'terpasang' => ['Terpasang', 'success'],
        'ulang' => ['Buat ulang', 'danger'],
    ];
@endphp
<span class="badge bg-{{ $labelMap[$labelState][1] }}">{{ $labelMap[$labelState][0] }}</span>
