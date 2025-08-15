@extends('app')

@section('body')
    <div class="row justify-content-center">
        <div class="card col-6 p-4">
            <form id="form" class="card-body" action="{{ route('register') }}" method="POST">
                @csrf
                <fieldset>
                    <div class="row justify-content-center">
                        <div class="text-center">
                            <h1>Cadastrar</h1>
                        </div>

                        <div class="col-md-10 form-group">
                            <div class="mt-2">
                                <label for="name">Nome</label>
                                <input
                                    placeholder="Informe seu nome"
                                    type="text"
                                    id="name"
                                    name="name"
                                    class="form-control"
                                    required
                                    autocomplete="name"
                                    :value="old('name')"
                                >
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        
                            <div class="mt-3">
                                <label for="tipo">Você é um:</label>

                                <input type="radio" class="btn-check" name="tipo" id="Ponto de Coleta" value="Ponto de Coleta" autocomplete="off">
                                <label class="btn btn-outline-success" for="Ponto de Coleta">Ponto de coleta</label>

                                <input type="radio" class="btn-check" name="tipo" id="Coletor" value="Coletor" autocomplete="off">
                                <label class="btn btn-outline-success" for="Coletor">Coletor</label>

                                <input type="radio" class="btn-check" name="tipo" id="Default" value="Default" autocomplete="off">
                                <label class="btn btn-outline-success" for="Default">Nenhum dos anteriores</label>
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />

                            {{-- Email --}}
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
                                    :value="old('email')"
                                >
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        
                            {{-- Senha --}}
                            <div class="mt-2">
                                <label for="password">Senha</label>
                                <input
                                    placeholder="Informe sua senha"
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    required
                                    autocomplete="new-password"
                                >
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        
                            {{-- Confirmar Senha --}}
                            <div class="mt-2">
                                <label for="password_confirmation">Confirmar senha</label>
                                <input
                                    placeholder="Confirme sua senha"
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-control"
                                    required
                                    autocomplete="new-password"
                                >
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            
                            <div class="row justify-content-center my-4">
                                <div class="d-grid col-6">
                                    <button type="submit" class="btn btn-success me-2">Registrar-se</button>
                                </div>
                            </div>

                            <div class="row d-flex justify-content-center">
                                <div class="col-5"><hr></div>
                                ou
                                <div class="col-5"><hr></div>
                            </div>
                            <div class="row d-flex text-center">         
                                <a href="{{ route('login') }}">
                                    Já possui registro?
                                </a>
                            </div>
                            
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>
    </div>

    @push('script')
        @vite('resources/js/validation/register.js')
    @endpush
    
@endsection