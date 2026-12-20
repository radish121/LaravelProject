@php $filled = (int) round($value ?? 0); @endphp
<span class="text-warning" aria-hidden="true">@for ($i = 1; $i <= 5; $i++){{ $i <= $filled ? '★' : '☆' }}@endfor</span>
