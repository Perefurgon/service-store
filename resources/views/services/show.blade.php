@extends('layouts.main')

@section('title', $service->name)

@section('content')
    <nav class="breadcrumbs" aria-label="Навигация">
        <a href="{{ route('home') }}">Главная</a> /
        <a href="{{ route('services.index') }}">Каталог</a> /
        <a href="{{ route('categories.show', $service->category->slug) }}">{{ $service->category->name }}</a> /
        <span>{{ $service->name }}</span>
    </nav>

    <section class="service-head card">
        <img class="logo-img logo-img--large" src="{{ $service->logo_url ?? asset('img/placeholder.svg') }}"
             data-fallback="{{ asset('img/placeholder.svg') }}" alt="Логотип {{ $service->name }}" width="96" height="96">
        <div class="service-head__info">
            <h1>{{ $service->name }}</h1>
            <p class="lead">{{ $service->short_description }}</p>
            <div class="service-head__meta">
                <x-pricing-badge :model="$service->pricing_model" />
                @if($service->price_from !== null)
                    <span>от <strong>{{ $service->price_from }} $</strong> в месяц</span>
                @endif
                <span class="rating-inline">
                    <x-stars :value="$service->avg_rating" />
                    <strong>{{ number_format($service->avg_rating, 1) }}</strong>
                    <span class="muted">({{ $service->reviews_count }} отз.)</span>
                </span>
            </div>
            @if($service->tags->isNotEmpty())
                <div class="tags">
                    @foreach($service->tags as $tag)
                        <a class="tag" href="{{ route('services.index', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>
                    @endforeach
                </div>
            @endif
            <div class="service-head__actions">
                @if($service->website_url)
                    <a href="{{ $service->website_url }}" class="btn" target="_blank"
                       rel="noopener noreferrer nofollow">Перейти на сайт &#8599;</a>
                @endif
                @auth
                    <form action="{{ route('favorites.toggle', $service->slug) }}" method="post" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn--ghost">{{ $isFavorite ? '★ В избранном' : '☆ В избранное' }}</button>
                    </form>
                    @if(auth()->user()->isAdmin())
                        <a class="btn btn--ghost" href="{{ route('admin.services.edit', $service) }}">Редактировать</a>
                    @endif
                @endauth
            </div>
        </div>
    </section>

    @if($service->description)
        <section class="section">
            <h2>Описание</h2>
            {{-- Двойные скобки экранируют HTML; переносы строк сохраняет стиль white-space: pre-line --}}
            <div class="description">{{ $service->description }}</div>
        </section>
    @endif

    @if($service->screenshots->isNotEmpty())
        <section class="section">
            <h2>Скриншоты</h2>
            <div class="gallery" data-gallery>
                @foreach($service->screenshots as $shot)
                    <a class="gallery__item" href="{{ $shot->url }}" data-index="{{ $loop->index }}" data-caption="{{ $shot->caption }}">
                        <img src="{{ $shot->url }}" loading="lazy" alt="{{ $shot->caption ?? 'Скриншот '.$service->name }}">
                        @if($shot->caption)
                            <span class="gallery__caption">{{ $shot->caption }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section" id="reviews">
        <h2>Отзывы <span class="muted">{{ $reviews->total() }}</span></h2>

        @auth
            {{-- Одна форма и для нового отзыва, и для редактирования своего --}}
            <div class="card review-form" id="review-form">
                <h3>{{ $ownReview ? 'Ваш отзыв' : 'Оставить отзыв' }}</h3>
                <form action="{{ $ownReview ? route('reviews.update', $ownReview) : route('reviews.store', $service->slug) }}"
                      method="post" novalidate>
                    @csrf
                    @if($ownReview) @method('PUT') @endif
                    <fieldset class="rating-input">
                        <legend>Оценка</legend>
                        @for($i = 5; $i >= 1; $i--)
                            <input type="radio" id="rating-{{ $i }}" name="rating" value="{{ $i }}"
                                   @checked((int) old('rating', $ownReview?->rating) === $i)>
                            <label for="rating-{{ $i }}" title="{{ $i }}">&#9733;</label>
                        @endfor
                    </fieldset>
                    @error('rating') <p class="field-error">{{ $message }}</p> @enderror

                    <x-field name="text" label="Текст отзыва" type="textarea" :value="$ownReview?->text" rows="4"
                             maxlength="2000" placeholder="Чем сервис понравился или не понравился?" />

                    <div class="form-actions">
                        <button type="submit" class="btn">{{ $ownReview ? 'Сохранить' : 'Опубликовать' }}</button>
                    </div>
                </form>
                @if($ownReview)
                    <x-delete-button :action="route('reviews.destroy', $ownReview)" confirm="Удалить ваш отзыв?" text="Удалить мой отзыв" />
                    @if($ownReview->hidden)
                        <p class="small muted">Ваш отзыв скрыт модератором.</p>
                    @endif
                @endif
            </div>
        @else
            <p class="card">
                <a href="{{ route('login') }}">Войдите</a> или <a href="{{ route('register') }}">зарегистрируйтесь</a>, чтобы оставить отзыв.
            </p>
        @endauth

        <div class="reviews">
            @forelse($reviews as $review)
                <article class="review card">
                    <header class="review__head">
                        <strong>{{ $review->user->visible_name }}</strong>
                        <x-stars :value="$review->rating" />
                        <time class="small muted" datetime="{{ $review->created_at->toIso8601String() }}">{{ $review->created_at->format('d.m.Y') }}</time>
                        @if($review->wasEdited())
                            <span class="small muted">(изменён)</span>
                        @endif
                        @if(auth()->user()?->isAdmin())
                            <div class="review__admin small">
                                <x-delete-button :action="route('reviews.destroy', $review)" confirm="Удалить этот отзыв?" />
                            </div>
                        @endif
                    </header>
                    <p class="review__text">{{ $review->text }}</p>
                </article>
            @empty
                <p class="muted">Отзывов пока нет. Будьте первым!</p>
            @endforelse
        </div>
        {{ $reviews->links() }}
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/gallery.js') }}"></script>
@endpush
