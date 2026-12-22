{{-- Кнопка удаления: HTML-формы не умеют DELETE, поэтому метод подменяется директивой @method --}}
@props(['action', 'confirm', 'text' => 'Удалить'])
<form action="{{ $action }}" method="post" class="inline-form" data-confirm="{{ $confirm }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="link-button link-button--danger">{{ $text }}</button>
</form>
