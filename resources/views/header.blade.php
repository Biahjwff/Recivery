<nav class="navbar navbar-expand-lg bg-success shadow">
    <div class="container-fluid d-flex align-items-center">
        <a class="navbar-brand" href="{{ route('welcome') }}">
            <img src="{{ asset('imgs/LogoRecivery2-removebg-preview.png')}}" alt="Recivery logo" style="width: 200px;">
        </a>
    @auth
        <div class="d-flex justify-content-end">
            <ul class="navbar-nav d-flex align-items-center">
                <li class="nav-item">
                    <a class="nav-link text-light" href="{{ route('pontoColeta.index') }}">Pontos de Coleta</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="{{ route('coletor.index') }}">Coletores</a>
                </li>

                {{-- Exibir "Resíduos" e "Usuários" apenas para Administradores --}}
                @if(Auth::user()->tipo === 'Administrador')
                    <li class="nav-item">
                        <a class="nav-link text-light" href="{{ route('residuo.index') }}">Resíduos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="{{ route('usuario.index') }}">Usuários</a>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link text-light" href="#"><img src="{{ asset('imgs/ajuda.png') }}" alt="Dúvidas" width="50"></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-light" href="/profile"><img src="{{ asset('imgs/perfil.png') }}" alt="Perfil" width="50"></a>
                </li>
            </ul>
        </div>
    @else    
        <div class="d-flex justify-content-end align-items-center gap-1">
            <div class="mx-1">
                <a href="{{ route('login') }}" class="btn btn-outline-light {{ request()->routeIs('login') ? 'active' : 'text-light' }}" role="button">
                    Entrar
                </a>
            </div>
            <div class="mx-1">
                <a href="{{ route('register') }}" class="btn btn-outline-light  {{ request()->routeIs('register') ? 'active' : 'text-light' }}" role="button">
                    Cadastro
                </a>
            </div>
        </div>
    @endauth
    </div>
</nav>
