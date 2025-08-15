@extends('app')

@section('body')

    <div class="card-body">
        <div class="row">
            <div class="text-center">
                <h2>Detalhes do usuário</h2>
                <h5>Id: <b>{{ $usuario->id }}</b></h5>
            </div>
        </div>
    
        <div class="row text-center pt-3">
            <div class="col-4">
                <p>Nome: <b>{{ $usuario->name }}</b></p>
            </div>
            <div class="col-4">
                <p>Email: <b>{{ $usuario->email }}</b></p>
            </div>  
            <div class="col-4">
                <p>Tipo: <b>{{ $usuario->tipo }}</b></p>
            </div> 
        </div>
    
        <div class="row justify-content-center pt-3">
            <div class="col-1 text-center">
                <a href="{{ route('usuario.index') }}" class="btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-title="Voltar">
                    <img src="{{ asset('imgs/desfazer.png') }}" alt="Editar" width="30">
                </a>
            </div>
            <div class="col-1 text-center">
                <a href="{{ route('usuario.edit',$usuario->id) }}" class="btn btn-outline-warning btn-sm" data-bs-toggle="tooltip" data-bs-title="Editar">
                    <img src="{{ asset('imgs/escrever.png') }}" alt="Editar" width="30">
                </a>
            </div>
            <div class="col-1 text-center">
                <form name="form_delete" action="{{ route('usuario.destroy', $usuario->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <span data-bs-toggle="modal" data-bs-target="#mostrarModalExlusao" onclick="botaoExcluir(this, '{{ $usuario->descricao }}', 'Usuario')">
                        <button type="button" class="btn btn-outline-danger btn-sm">
                            <img src="{{ asset('imgs/excluir.png') }}" alt="Deletar" width="30">
                        </button>
                    </span>
                </form>
            </div>  
        </div>    
    </div>

    @push('script')
        {{-- Modal de confirmação de exclusão --}}
        <x-modal-excluir />

        {{-- Script para confirmar a exclusão --}}
        @vite('resources/js/showModal.js')
    @endpush

@endsection