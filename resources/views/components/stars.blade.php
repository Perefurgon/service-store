{{-- Звёзды рейтинга: <x-stars :value="4.5" /> --}}
@props(['value'])
<span class="stars" role="img" title="Оценка {{ number_format($value, 1) }}" aria-label="Оценка {{ number_format($value, 1) }} из 5">
    @for($i = 1; $i <= 5; $i++)
        <span @class(['star', 'is-full' => $value >= $i - 0.25, 'is-half' => $value >= $i - 0.75 && $value < $i - 0.25])>&#9733;</span>
    @endfor
</span>
