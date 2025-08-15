@extends('app')

@section('body')

<div class="card-body">
    <div class="row justify-content-center pb-4"> 
        <div class="col-12 d-flex justify-content-between align-items-start">
            <form action="{{ route('usuario.index') }}" method="GET" class="col-6">
                <div class="row">
                    <div class="col-12 input-group">
                        <input type="text" name="termo" class="form-control border border-success" placeholder="Pesquisar usuarios...">
                        <button type="submit" class="btn btn-success"><img src="{{ asset('imgs/procurar.png') }}" alt="Buscar" width="30"></button>
                    </div>
                    <div class="col-6">
                        <span>Pesquisar por:</span>
                        <select name="tipoPesquisa" class="form-select form-select-sm">
                            <option value="name" {{ old('tipoPesquisa', request('tipoPesquisa')) == 'name' ? 'selected' : '' }}>Nome</option>
                            <option value="email" {{ old('tipoPesquisa', request('tipoPesquisa')) == 'email' ? 'selected' : '' }}>Email</option>
                            <option value="tipo" {{ old('tipoPesquisa', request('tipoPesquisa')) == 'tipo' ? 'selected' : '' }}>Tipo</option>
                        </select>
                    </div>
                </div>
            </form>
            <div class="col-6 text-end">
                <a href="{{ route('usuario.create') }}" class="btn btn-success">Cadastrar usuário</a>
            </div>
        </div>
    </div>    

    <div class="row justify-content-center">
        @if($usuarios->isEmpty())
            <div class="col">
                <p>Nenhum usuário encontrado.</p>
            </div>
        @else
            <div class="col">
                <table class="table table-striped table-hover align-middle border border-dark">
                    <thead>
                        <tr>
                            <th scope="col" class="col-xs-1 col-sm-1 col-md-1 col-lg-1">Id</th>
                            <th scope="col" class="col-xs-3 col-sm-3 col-md-3 col-lg-3">Nome</th>
                            <th scope="col" class="col-xs-3 col-sm-3 col-md-3 col-lg-3">Email</th>
                            <th scope="col" class="col-xs-2 col-sm-2 col-md-2 col-lg-2">Tipo</th>
                            <th scope="col" class="col-xs-1 col-sm-1 col-md-1 col-lg-1 text-center text-success">Ver</th>
                            <th scope="col" class="col-xs-1 col-sm-1 col-md-1 col-lg-1 text-center text-warning">Editar</th>
                            <th scope="col" class="col-xs-1 col-sm-1 col-md-1 col-lg-1 text-center text-danger">Excluir</th>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                    @foreach($usuarios as $usuario)
                        <tr>
                            <th scope="row">{{ $usuario->id }}</th>
                            <td>{{ $usuario->name }}</td>
                            <td>{{ $usuario->email }}</td>
                            <td>{{ $usuario->tipo }}</td>
                            <td class="text-center">
                                <a class="btn btn-outline-success btn-sm" href="{{ route('usuario.show',$usuario->id) }}" data-bs-toggle="tooltip" data-bs-title="Ver">
                                    <img src="{{ asset('imgs/ver.png') }}" alt="Ver mais" width="30">
                                </a>
                            </td>
                            <td class="text-center">
                                <a  class="btn btn-outline-warning btn-sm" href="{{ route('usuario.edit',$usuario->id) }}" data-bs-toggle="tooltip" data-bs-title="Editar">
                                    <img src="{{ asset('imgs/escrever.png') }}" alt="Editar" width="30">
                                </a>
                            </td>
                            <td class="text-center">
                                <form name="form_delete" action="{{ route('usuario.destroy',$usuario->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')   
                                    <span data-bs-toggle="modal" data-bs-target="#mostrarModalExlusao" onclick="botaoExcluir(this, '{{ $usuario->nome }}', 'Usuario')">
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
