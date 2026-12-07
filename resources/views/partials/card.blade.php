{{-- Карточка статьи: заголовок, категория, автор --}}
<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <h5 class="card-title">{{ $t->heading }}</h5>
        <div class="mb-2">
            <a href="{{ route('category', $t->category) }}" class="badge bg-secondary text-decoration-none">{{ $t->category->name }}</a>
            <small class="text-muted ms-2">
                Автор: {{ $t->user->login }} · {{ $t->created_at->format('d.m.Y H:i') }}
            </small>
        </div>
        <p class="card-text">{{ \Illuminate\Support\Str::limit($t->text, 250) }}</p>
    </div>
</div>
