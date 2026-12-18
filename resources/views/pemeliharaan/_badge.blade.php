@php $c = ['Dilaporkan' => 'secondary', 'Diproses' => 'warning text-dark', 'Selesai' => 'success'][$status] ?? 'secondary'; @endphp
<span class="badge bg-{{ $c }}">{{ $status }}</span>
