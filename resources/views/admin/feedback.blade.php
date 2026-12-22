@extends('layouts.admin')

@section('title', 'Обращения')

@section('admin-content')
    <h1>Обращения</h1>
    <nav class="tabs">
        <a href="{{ route('admin.feedback.index') }}" @class(['active' => $status === null])>Все</a>
        @foreach($statuses as $item)
            <a href="{{ route('admin.feedback.index', ['status' => $item->value]) }}" @class(['active' => $status === $item])>{{ $item->title() }}</a>
        @endforeach
    </nav>
    @forelse($items as $feedback)
        <article class="card feedback-item">
            <header class="review__head">
                <strong>{{ $feedback->subject }}</strong>
                <span class="badge badge--status-{{ strtolower($feedback->status->value) }}">{{ $feedback->status->title() }}</span>
                <span class="small muted">{{ $feedback->created_at->format('d.m.Y H:i') }}</span>
            </header>
            <p class="small">
                {{ $feedback->name }} · <a href="mailto:{{ $feedback->email }}">{{ $feedback->email }}</a>
                @if($feedback->user_id === null) <span class="muted">(гость)</span> @endif
            </p>
            <p class="review__text">{{ $feedback->message }}</p>
            <form action="{{ route('admin.feedback.update', $feedback) }}" method="post" class="status-form">
                @csrf
                @method('PATCH')
                <label class="small" for="st-{{ $feedback->id }}">Статус:</label>
                <select id="st-{{ $feedback->id }}" name="status">
                    @foreach($statuses as $item)
                        <option value="{{ $item->value }}" @selected($feedback->status === $item)>{{ $item->title() }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn--small">Сохранить</button>
            </form>
        </article>
    @empty
        <p class="muted">Обращений нет.</p>
    @endforelse
    {{ $items->links() }}
@endsection
