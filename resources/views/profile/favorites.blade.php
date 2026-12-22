@extends('layouts.main')

@section('title', 'Избранное')

@section('content')
    <h1>Избранное</h1>
    @if($services->isNotEmpty())
        <div class="card-grid">
            @foreach($services as $service)
                <x-service-card :service="$service" />
            @endforeach
        </div>
    @else
        <div class="empty">
            <p>В избранном пока пусто. Откройте <a href="{{ route('services.index') }}">каталог</a>
                и нажмите «В избранное» на странице сервиса.</p>
        </div>
    @endif
    {{ $services->links() }}
@endsection
