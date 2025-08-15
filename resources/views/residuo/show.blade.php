@extends('app')

@section('body')

    <div class="card-body">
        <div class="row">
            <div class="text-center">
                <h2>Detalhes do Residuo</h2>
                <h5>Id: <b>{{ $residuo->id }}</b></h5>
            </div>
        </div>
    
        <div class="row text-center pt-3">
            <div class="col">
                <p>Nome: <b>{{ $residuo->descricao }}</b></p>
            </div> 
        </div>
    
        <div class="row justify-content-center pt-3">
            <div class="col-1 text-center">
                <a href="{{ route('residuo.index') }}" class="btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-title="Voltar">
                    <img src="{{ asset('imgs/desfazer.png') }}" alt="Ver" width="30">
                </a>
            </div>
            <div class="col-1 text-center">
                <a href="{{ route('residuo.edit',$residuo->id) }}" class="btn btn-outline-warning btn-sm" data-bs-toggle="tooltip" data-bs-title="Editar">
                    <img src="{{ asset('imgs/escrever.png') }}" alt="Editar" width="30">
                </a>
            </div>
            <div class="col-1 text-center">
                <form name="form_delete" action="{{ route('residuo.destroy', $residuo->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <span data-bs-toggle="modal" data-bs-target="#mostrarModalExlusao" onclick="botaoExcluir(this, '{{ $residuo->descricao }}', 'Residuo')">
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