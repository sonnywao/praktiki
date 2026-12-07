<x-layout title="Регистрация">
    <h1 class="mb-4">Регистрация</h1>

    <form method="POST" action="{{ route('register') }}" class="card card-body shadow-sm" style="max-width: 420px">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="login">Логин</label>
            <input id="login" name="login" class="form-control" value="{{ old('login') }}" autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Пароль</label>
            <input id="password" type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label" for="password_confirmation">Подтверждение пароля</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control">
        </div>
        <button class="btn btn-primary">Зарегистрироваться</button>
        <p class="mt-3 mb-0">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
    </form>
</x-layout>
