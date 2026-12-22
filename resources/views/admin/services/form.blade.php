{{-- Одна форма для создания и редактирования: $service->exists показывает, сохранён ли сервис --}}
@extends('layouts.admin')

@section('title', $service->exists ? 'Редактирование сервиса' : 'Новый сервис')

@section('admin-content')
    <h1>{{ $service->exists ? 'Редактирование: '.$service->name : 'Новый сервис' }}</h1>
    @if($service->exists)
        <p><a href="{{ route('services.show', $service->slug) }}">Открыть страницу сервиса &rarr;</a></p>
    @endif

    <form class="card" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
          method="post" novalidate>
        @csrf
        @if($service->exists) @method('PUT') @endif

        <div class="two-columns two-columns--tight">
            <div><x-field name="name" label="Название *" :value="$service->name" /></div>
            <div><x-field name="slug" label="Адрес (slug) *" :value="$service->slug" placeholder="google-drive" /></div>
        </div>
        <x-field name="short_description" label="Краткое описание *" :value="$service->short_description" maxlength="300" />
        <x-field name="description" label="Полное описание" type="textarea" :value="$service->description" rows="6" />
        <div class="two-columns two-columns--tight">
            <div><x-field name="website_url" label="Сайт" type="url" :value="$service->website_url" placeholder="https://" /></div>
            <div><x-field name="logo_url" label="Ссылка на логотип" type="url" :value="$service->logo_url" placeholder="https://.../logo.png" /></div>
        </div>

        <div class="three-columns">
            <div>
                <label for="category_id">Категория *</label>
                <select id="category_id" name="category_id" @class(['is-invalid' => $errors->has('category_id')])>
                    <option value="">Выберите…</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((int) old('category_id', $service->category_id) === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="pricing_model">Модель оплаты *</label>
                <select id="pricing_model" name="pricing_model" @class(['is-invalid' => $errors->has('pricing_model')])>
                    <option value="">Выберите…</option>
                    @foreach($pricingModels as $model)
                        <option value="{{ $model->value }}" @selected(old('pricing_model', $service->pricing_model?->value) === $model->value)>{{ $model->title() }}</option>
                    @endforeach
                </select>
                @error('pricing_model') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div><x-field name="price_from" label="Цена от, $/мес" :value="$service->price_from" inputmode="decimal" placeholder="9.99" /></div>
        </div>

        @php($selectedTags = array_map('intval', (array) (session()->hasOldInput() ? old('tags', []) : $service->tags->modelKeys())))
        <fieldset class="checkbox-group">
            <legend>Теги</legend>
            @foreach($tags as $tag)
                <label class="checkbox">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, $selectedTags, true))> <span>{{ $tag->name }}</span>
                </label>
            @endforeach
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn">Сохранить</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn--ghost">Отмена</a>
        </div>
    </form>

    {{-- Скриншоты можно добавлять только к уже сохранённому сервису --}}
    @if($service->exists)
        <section class="section" id="screenshots">
            <h2>Скриншоты</h2>
            <div class="admin-shots">
                @forelse($service->screenshots as $shot)
                    <figure class="card admin-shot">
                        <img src="{{ $shot->url }}" alt="" loading="lazy">
                        <figcaption class="small">{{ $shot->caption }}</figcaption>
                        <x-delete-button :action="route('admin.screenshots.destroy', $shot)" confirm="Удалить скриншот?" />
                    </figure>
                @empty
                    <p class="muted">Скриншотов пока нет.</p>
                @endforelse
            </div>

            <form class="card upload-form" action="{{ route('admin.screenshots.store', $service) }}" method="post" enctype="multipart/form-data">
                @csrf
                <label for="file">Файл (JPG, PNG или WebP, до 5 МБ)</label>
                <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp" required>
                @error('file') <p class="field-error">{{ $message }}</p> @enderror
                <x-field name="caption" label="Подпись" maxlength="200" />
                <button type="submit" class="btn">Загрузить</button>
            </form>
        </section>
    @endif
@endsection
