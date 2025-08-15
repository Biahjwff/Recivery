@extends('app')

@section('body')

<div class="card-body">
    <div class="row justify-content-center pb-4"> 
        <div class="col-12 d-flex justify-content-between align-items-start">
            <form action="{{ route('residuo.index') }}" method="GET" class="col-6">
                <div class="row">
                    <div class="col-12 input-group">
                        <input type="text" name="termo" class="form-control border border-success" placeholder="Pesquisar resíduos...">
                        <button type="submit" class="btn btn-success"><img src="{{ asset('imgs/procurar.png') }}" alt="Buscar" width="30"></button>
                    </div>
                </div>
            </form>
            <div class="col-6 text-end">
                <a href="{{ route('residuo.create') }}" class="btn btn-success">Cadastrar resíduo</a>
            </div>
        </div>
    </div>  

    <div class="row justify-content-center">
        @if($residuos->isEmpty())
            <div class="col">
                <p>Nenhum resíduo encontrado.</p>
            </div>
        @else
            <div class="col">
                <table class="table table-striped table-hover align-middle border border-dark">
                    <thead>
                        <tr>
                            <th scope="col" class="col-xs-2 col-sm-2 col-md-2 col-lg-2">Id</th>
                            <th scope="col" class="col-xs-7 col-sm-7 col-md-7 col-lg-7">Descrição</th>
                            <th scope="col" class="col-xs-1 col-sm-1 col-md-1 col-lg-1 text-center text-success">Ver</th>
                            <th scope="col" class="col-xs-1 col-sm-1 col-md-1 col-lg-1 text-center text-warning">Editar</th>
                            <th scope="col" class="col-xs-1 col-sm-1 col-md-1 col-lg-1 text-center text-danger">Excluir</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                    @foreach($residuos as $residuo)
                        <tr>
                            <th scope="row">{{ $residuo->id }}</th>
                            <td>{{ $residuo->descricao }}</td>
                            <td class="text-center">
                                <a class="btn btn-outline-success btn-sm" href="{{ route('residuo.show',$residuo->id) }}" data-bs-toggle="tooltip" data-bs-title="Ver">
                                    <img src="{{ asset('imgs/ver.png') }}" alt="Ver mais" width="30">
                                </a>
                            </td>
                            <td class="text-center">
                                <a  class="btn btn-outline-warning btn-sm" href="{{ route('residuo.edit',$residuo->id) }}" data-bs-toggle="tooltip" data-bs-title="Editar">
                                    <img src="{{ asset('imgs/escrever.png') }}" alt="Editar" width="30">
                                </a>
                            </td>
                            <td class="text-center">
                                <form name="form_delete" action="{{ route('residuo.destroy',$residuo->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')   
                                    <span data-bs-toggle="modal" data-bs-target="#mostrarModalExlusao" onclick="botaoExcluir(this, '{{ $residuo->nome }}', 'Residuo')">
                                        <button type="button" class="btn btn-outline-danger btn-sm">
                                            <img src="{{ asset('imgs/excluir.png') }}" alt="Deletar" width="30">
                                        </button> 
                                    </span>                                                                               
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    
</div> 

@push('script')
    {{-- Modal de confirmação de exclusão --}}
    <x-modal-excluir/>

    {{-- Script para confirmar a exclusão --}}
    @vite('resources/js/showModal.js')
@endpush

@endsection 
