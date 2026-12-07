<x-layout title="Журналист">
    <h1 class="mb-4">{{ $text ? 'Редактирование статьи' : 'Новая статья' }}</h1>

    <form method="POST"
          action="{{ $text ? route('journalist.update', $text) : route('journalist.store') }}"
          class="card card-body shadow-sm mb-5">
        @csrf
        @if($text) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label" for="heading">Заголовок</label>
            <input id="heading" name="heading" class="form-control"
                   value="{{ old('heading', $text->heading ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label" for="category_id">Категория</label>
            <select id="category_id" name="category_id" class="form-select">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        @selected(old('category_id', $text->category_id ?? null) == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label" for="text">Текст статьи</label>
            <textarea id="text" name="text" rows="8" class="form-control">{{ old('text', $text->text ?? '') }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button class="btn btn-primary">{{ $text ? 'Сохранить' : 'Опубликовать' }}</button>
            @if($text)
                <a href="{{ route('journalist') }}" class="btn btn-outline-secondary">Отмена</a>
            @endif
        </div>
    </form>

    <h4>Мои статьи</h4>
    <ul class="list-group">
        @forelse($myTexts as $t)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>
                    {{ $t->heading }}
                    <span class="badge bg-secondary ms-2">{{ $t->category->name }}</span>
                    @if($t->is_blocked)<span class="badge bg-danger">заблокирована</span>@endif
                </span>
                <a href="{{ route('journalist.edit', $t) }}">Редактировать</a>
            </li>
        @empty
            <li class="list-group-item text-muted">У вас пока нет статей.</li>
        @endforelse
    </ul>
</x-layout>
