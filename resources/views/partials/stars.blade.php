@php($full = (int) round($rating))
@for($i = 1; $i <= 5; $i++){{ $i <= $full ? '★' : '☆' }}@endfor
<span class="text-muted" style="letter-spacing:0">{{ number_format($rating, 1) }}</span>
