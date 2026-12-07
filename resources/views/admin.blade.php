<x-layout title="Админ">
    <h1 class="mb-4">Админ-панель</h1>

    <h4>Статьи</h4>
    <div class="table-responsive mb-5">
        <table class="table table-striped align-middle bg-white">
            <thead>
                <tr><th>Заголовок</th><th>Автор</th><th>Категория</th><th>Статус</th><th>Действия</th></tr>
            </thead>
            <tbody>
            @forelse($texts as $t)
                <tr>
                    <td>{{ $t->heading }}</td>
                    <td>{{ $t->user->login }}</td>
                    <td>{{ $t->category->name }}</td>
                    <td>
                        @if($t->is_blocked)
                            <span class="badge bg-danger">Заблокирована</span>
                        @else
                            <span class="badge bg-success">Опубликована</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('journalist.edit', $t) }}">Редактировать</a>

                            <form method="POST" action="{{ route('admin.texts.block', $t) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-warning">
                                    {{ $t->is_blocked ? 'Разблокировать' : 'Заблокировать' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.texts.destroy', $t) }}"
                                  onsubmit="return confirm('Удалить статью?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-muted">Статей нет.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <h4>Пользователи и роли</h4>
    <div class="table-responsive">
        <table class="table table-striped align-middle bg-white">
            <thead><tr><th>Логин</th><th>Роль</th></tr></thead>
            <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->login }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.role', $u) }}" class="d-flex gap-2">
                            @csrf @method('PATCH')
                            <select name="role_id" class="form-select form-select-sm w-auto">
                                @foreach($roles as $r)
                                    <option value="{{ $r->id }}" @selected($u->role_id == $r->id)>{{ $r->name }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-primary">Сохранить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
