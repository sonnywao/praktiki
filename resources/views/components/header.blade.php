<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Новости</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Главная</a></li>

                @foreach(\App\Models\Category::orderBy('name')->get() as $c)
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('category', $c) }}">{{ $c->name }}</a>
                    </li>
                @endforeach

                @auth
                    @if(auth()->user()->hasRole('journalist', 'admin'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('journalist') }}">Журналист</a></li>
                    @endif
                    @if(auth()->user()->hasRole('admin'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin') }}">Админ</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Вход</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Регистрация</a></li>
                @else
                    <li class="nav-item">
                        <span class="navbar-text me-3">{{ auth()->user()->login }} ({{ auth()->user()->role->name }})</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm">Выйти</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
