<x-layout :title="$category->name">
    <h1 class="mb-4">Категория: {{ $category->name }}</h1>

    @forelse($texts as $t)
        @include('partials.card', ['t' => $t])
    @empty
        <p class="text-muted">В этой категории пока нет статей.</p>
    @endforelse

    {{ $texts->links('pagination::bootstrap-5') }}
</x-layout>
