@extends('app')

@section('body')
    <div class="row justify-content-center">
        <div class="card col-6 p-4">
            <form id="form" class="card-body" action="{{ route('login') }}" method="POST">
                @csrf
                <fieldset>
                    <div class="row justify-content-center">
                        <div class="text-center">
                            <h1>Entrar</h1>
                        </div>
                        
                        <div class="col-md-10 form-group">
                            <div class="mt-2">
                                <label for="email">Email</label>
                                <input
                                    placeholder="Informe seu email"
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    required
                                    autocomplete="email"
                                    :value="old('email')">
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        
                            <div class="mt-2">
                                <label for="password">Senha</label>
                                <input
                                    placeholder="Informe sua senha"
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    required
                                    autocomplete="current-password"
                                >
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    
                            <div class="mt-2">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input ignore" id="remember_me" name="remember">
                                    <label class="form-check-label" for="remember_me">Lembrar de mim</label>
                                </div>
                            </div>

                            <div class="row justify-content-center my-4">
                                <div class="d-grid col-6">
                                    <button type="submit" class="btn btn-success me-2">Entrar</button>
                                </div>
                            </div>

                            @if (Route::has('password.request'))
                            <div class="row d-flex justify-content-center">
                                <div class="col-5"><hr></div>
                                ou
                                <div class="col-5"><hr></div>
                            </div>
                            <div class="row d-flex text-center">         
                                <a href="{{ route('login') }}">
                                    Esqueceu sua senha?
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
    </div>
    
    @push('script')
        @vite('resources/js/validation/login.js')
    @endpush
    
@endsection