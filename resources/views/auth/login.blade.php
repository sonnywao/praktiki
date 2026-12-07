<x-layout title="Вход">
    <h1 class="mb-4">Вход</h1>

    <form method="POST" action="{{ route('login') }}" class="card card-body shadow-sm" style="max-width: 420px">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="login">Логин</label>
            <input id="login" name="login" class="form-control" value="{{ old('login') }}" autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Пароль</label>
            <input id="password" type="password" name="password" class="form-control">
        </div>
        <button class="btn btn-primary">Войти</button>
        <p class="mt-3 mb-0">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
    </form>
</x-layout>
