{{-- Поля общие для добавления и редактирования --}}
<x-field name="name" label="Название *" :value="$category?->name" />
<x-field name="slug" label="Slug *" :value="$category?->slug" />
<x-field name="description" label="Описание" :value="$category?->description" maxlength="500" />
