<x-layout title="Главная">
    <h1 class="mb-4">Все новости</h1>

    @forelse($texts as $t)
        @include('partials.card', ['t' => $t])
    @empty
        <p class="text-muted">Статей пока нет.</p>
    @endforelse

    {{ $texts->links('pagination::bootstrap-5') }}
</x-layout>
