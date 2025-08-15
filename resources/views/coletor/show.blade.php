@extends('app')

@section('body')

    <div class="card-body">
        <div class="row">
            <div class="text-center">
                <h2>Detalhes do Coletor</h2>
                <h5>Id: <b>{{ $coletor->id }}</b></h5>
            </div>
        </div>
    
        <div class="row text-center pt-3">
            <div class="col">
                <img src="{{ route("fotoColetor", $coletor->id)}}" alt="Foto do coletor" width="200">
            </div> 
        </div>

        <div class="row text-center pt-3">
            <div class="col">
                <p>Nome: <b>{{ $coletor->nome }}</b></p>
            </div> 
        </div>

        <div class="row text-center pt-3">
            <div class="col">
                <p>Telefone: <b>{{ $coletor->telefone }}</b></p>
            </div> 
        </div>

        <div class="row text-center pt-3">
            <div class="col">
                <p>Email: <b>{{ $coletor->user->email }}</b></p>
            </div> 
        </div>

        <div class="row text-center pt-3">
            <p>Resíduos que coleta: 
            @if($coletor->residuos->isEmpty())
                <b>Nenhum resíduo atribuído</b>
            @else
                @foreach($coletor->residuos as $residuo)
                    <b>{{ $residuo->descricao }};</b>
                @endforeach
            @endif
            </p>
        </div>

        <div class="row text-center pt-3">
            <div class="col">
                <p>Detalhes: <b>{{ $coletor->detalhes }}</b></p>
            </div> 
        </div>
    
        <div class="row justify-content-center pt-3">
            <div class="col-1 text-center">
                <a href="{{ route('coletor.index') }}" class="btn btn-outline-info btn-sm" data-bs-toggle="tooltip" data-bs-title="Voltar">
                    <img src="{{ asset('imgs/desfazer.png') }}" alt="Ver" width="30">
                </a>
            </div>
            @if(Auth::user()->tipo === 'Administrador' || Auth::user()->tipo === 'Coletor')
            <div class="col-1 text-center">
                <a href="{{ route('coletor.edit',$coletor->id) }}" class="btn btn-outline-warning btn-sm" data-bs-toggle="tooltip" data-bs-title="Editar">
                    <img src="{{ asset('imgs/escrever.png') }}" alt="Editar" width="30">
                </a>
            </div>
            <div class="col-1 text-center">
                <form name="form_delete" action="{{ route('coletor.destroy', $coletor->id) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <span data-bs-toggle="modal" data-bs-target="#mostrarModalExlusao" onclick="botaoExcluir(this, '{{ $coletor->descricao }}', 'Coletor')">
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