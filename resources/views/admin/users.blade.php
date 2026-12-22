@extends('layouts.admin')

@section('title', 'Пользователи')

@section('admin-content')
    <h1>Пользователи</h1>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Логин</th><th>Имя</th><th>E-mail</th><th>Роль</th><th>Статус</th><th></th></tr></thead>
            <tbody>
            @foreach($users as $user)
                <tr @class(['is-muted' => ! $user->enabled])>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->display_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->isAdmin() ? 'Администратор' : 'Пользователь' }}</td>
                    <td>{{ $user->enabled ? 'Активен' : 'Заблокирован' }}</td>
                    <td class="table__actions">
                        @unless($user->is(auth()->user()))
                            <form action="{{ route('admin.users.enabled', $user) }}" method="post" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="link-button">{{ $user->enabled ? 'Заблокировать' : 'Разблокировать' }}</button>
                            </form>
                            <form action="{{ route('admin.users.admin', $user) }}" method="post" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="link-button">{{ $user->isAdmin() ? 'Снять админа' : 'В админы' }}</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
@endsection
