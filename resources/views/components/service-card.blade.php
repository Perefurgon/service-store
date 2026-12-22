{{-- Карточка сервиса в списках. Категория должна быть загружена заранее: with('category') --}}
@props(['service'])
<article class="card service-card">
    <a class="service-card__link" href="{{ route('services.show', $service->slug) }}">
        <div class="service-card__head">
            <img class="logo-img" src="{{ $service->logo_url ?? asset('img/placeholder.svg') }}"
                 alt="Логотип {{ $service->name }}" width="48" height="48" loading="lazy"
                 data-fallback="{{ asset('img/placeholder.svg') }}">
            <div>
                <h3 class="service-card__title">{{ $service->name }}</h3>
                <span class="muted small">{{ $service->category->name }}</span>
            </div>
        </div>
        <p class="service-card__desc">{{ $service->short_description }}</p>
        <div class="service-card__foot">
            <x-pricing-badge :model="$service->pricing_model" />
            @if($service->reviews_count > 0)
                <span class="rating-inline">
                    <x-stars :value="$service->avg_rating" />
                    <span class="small muted">{{ $service->reviews_count }}</span>
                </span>
            @else
                <span class="small muted">Нет отзывов</span>
            @endif
        </div>
    </a>
</article>
