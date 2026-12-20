@php
    $styles = [
        'pending'   => 'bg-warning text-dark',
        'paid'      => 'bg-primary',
        'shipped'   => 'bg-info text-dark',
        'completed' => 'bg-success',
    ];
@endphp
<span class="badge {{ $styles[$status] ?? 'bg-secondary' }}">{{ ucfirst($status) }}</span>
