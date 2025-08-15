@extends('app')

@section('body')

    <div class="card-body">
        <div class="row">
            <div class="text-center">
                <h2>Detalhes do Ponto de Coleta</h2>
                <h5>Id: <b>{{ $pontoColeta->id }}</b></h5>
            </div>
        </div>
    
        <div class="row text-center pt-3">
            <div class="col">
                <img src="{{ route("fotoPonto", $pontoColeta->id)}}" alt="Logo do ponto" width="200">
            </div> 
        </div>

        <div class="row text-center pt-3">
            <div class="col">
                <p>Nome: <b>{{ $pontoColeta->nome }}</b></p>
            </div> 
        </div>

        <div class="row text-center pt-3">
            <p>Resíduos que coleta: 
            @if($pontoColeta->residuos->isEmpty())
                <b>Nenhum resíduo atribuído</b>
            @else
                @foreach($pontoColeta->residuos as $residuo)
                    <b>{{ $residuo->descricao }};</b>
                @endforeach
            @endif
            </p>
        </div>

        <div class="row text-center pt-3">
            <div class="col">
                <p>Detalhes: <b>{{ $pontoColeta->detalhes }}</b></p>
            </div> 
        </div>
    
        <div class="row justify-content-center pt-3">
            <div class="col-1 text-center">
                <a href="{{ route('pontoColeta.index') }}" class="btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-title="Voltar">
                    <img src="{{ asset('imgs/desfazer.png') }}" alt="Voltar" width="30">
                </a>
            </div>
            @if(Auth::user()->tipo === 'Administrador' || Auth::user()->tipo === 'Ponto de Coleta')
            <div class="col-1 text-center">
                <a href="{{ route('pontoColeta.edit',$pontoColeta->id) }}" class="btn btn-outline-warning btn-sm" data-bs-toggle="tooltip" data-bs-title="Editar">
                    <img src="{{ asset('imgs/escrever.png') }}" alt="Editar" width="30">
                </a>
            </div>
            <div class="col-1 text-center">
                <form name="form_delete" action="{{ route('pontoColeta.destroy', $pontoColeta->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <span data-bs-toggle="modal" data-bs-target="#mostrarModalExlusao" onclick="botaoExcluir(this, '{{ $pontoColeta->nome }}', 'Ponto de Coleta')">
                        <button type="button" class="btn btn-outline-danger btn-sm">
                            <img src="{{ asset('imgs/excluir.png') }}" alt="Deletar" width="30">
                        </button>
                    </span>
                </form>
            </div>  
            @endif
        </div>    
    </div>

    @push('script')
        {{-- Modal de confirmação de exclusão --}}
        <x-modal-excluir />

        {{-- Script para confirmar a exclusão --}}
        @vite('resources/js/showModal.js')
    @endpush

@endsection