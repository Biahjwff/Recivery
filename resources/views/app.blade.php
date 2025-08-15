<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="shortcut icon" href="{{ asset('imgs/Recivery logo (1)(1).png')}}" type="image/x-icon">
    @stack('style')
    <style>
        .fundo {
            background-color: #E7FDBD;
        }
        #map {
            position: relative; /* Mantém a posição em relação ao contêiner */
            z-index: 1; /* Garante que o mapa não se sobreponha a outros elementos */
        }
        footer {
            z-index: 1000; /* Garante que o footer esteja acima do mapa */
            position: fixed;
            bottom:0;
            left:0;
            right: 0;
        }
    </style>
    <title>Recivery</title>
</head>

<body @stack('bodyOnLoad') class="fundo">

    <div class="container-fluid">

        <header class="fixed-top">
            @component('header')
            @endcomponent
        </header>

        @auth
        <div class="position-relative" style="padding-top: 90px; padding-bottom: 70px">
            <main role="main">
                <div class="conteiner-fluid p-4">
                    <div class="row justify-content-center">
                        <div class="col-8 card">
                                @hasSection('body')
                                    @yield('body')
                                @endif
                        </div>
                    </div>
                </div>
            </main>
        </div>
        @else
        <div class="position-relative" style="padding-top: 90px; padding-bottom: 70px">
            <main role="main">
                @hasSection('body')
                    @yield('body')
                @endif
            </main>
        </div>
        @endauth

        <footer class="footer py-2 bg-dark text-light">
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        <ul class="nav d-flex justify-content-around">
                            <li class="nav-item">
                                <img src="{{ asset('imgs/instagram.png') }}" alt="Instagram: ">
                                <a class="link-light" href="https://www.instagram.com/projeto_recivery/">@projeto_recivery</a>
                            </li>
                            <li class="nav-item">
                                <img src="{{ asset('imgs/gmail.png') }}" alt="Email: ">
                                <a class="link-light" href="">Recivery@gmail.com</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>

    </div>
    
    <script>
        var urlImagemBase = "{{ asset('storage/') }}";
        var urlImagemDefault = "{{ asset('imgs/default.png') }}";
        var urlIconeVer = "{{ asset('imgs/ver.png') }}";
    </script>
    
    @stack('script')
    @stack('validation')
    @stack('modal')

    @if (request()->session()->has('toast'))
        <x-toast :type="session('toast')['type']" :message="session('toast')['message']"/>
    @endif

</body>
</html>