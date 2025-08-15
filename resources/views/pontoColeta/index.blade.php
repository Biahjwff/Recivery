@extends('app')

@section('body')

<div class="card-body">
    <div class="row justify-content-center pb-4"> 
        <div class="col-12 d-flex justify-content-between align-items-start">
            <form action="{{ route('pontoColeta.index') }}" method="GET" class="col-6">
                <div class="row">
                    <div class="col-12 input-group">
                        <input 
                            type="text" 
                            name="termo" 
                            class="form-control border border-success" 
                            placeholder="Pesquisar pontos de coleta...">
                        <button type="submit" class="btn btn-success">
                            <img src="{{ asset('imgs/procurar.png') }}" alt="Buscar" width="30">
                        </button>
                    </div>
                    <div class="col-6">
                        <span>Pesquisar por:</span>
                        <select name="tipoPesquisa" class="form-select form-select-sm">
                            <option 
                                value="nome" 
                                {{ old('tipoPesquisa', request('tipoPesquisa')) == 'nome' ? 'selected' : '' }}>
                                Nome
                            </option>
                            <option   
                                value="residuo" 
                                
                                {{ old('tipoPesquisa', request('tipoPesquisa')) == 'residuo' ? 'selected' : '' }}>
                                Resíduo
                            </option>
                        </select>
                    </div>
                </div>
            </form>
            @if(Auth::user()->tipo === 'Administrador' || Auth::user()->tipo === 'Ponto de Coleta')
            <div class="col-6 text-end">
                <a href="{{ route('pontoColeta.create') }}" class="btn btn-success">Cadastrar ponto de coleta</a>
            </div>
            @endif
        </div>
    </div>

    <div class="row">
        @if(isset($pesquisaRealizada) && $pesquisaRealizada)
            @if($pontosColeta->isEmpty())
                <div class="col">
                    <p>Nenhum ponto de coleta encontrado.</p>
                </div>
            @else
                <div class="col">
                    <table class="table table-striped table-hover align-middle border border-dark">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Nome</th>
                                <th scope="col" class="text-center text-success">Ver</th>
                                @if(Auth::user()->tipo === 'Administrador' || Auth::user()->tipo === 'Ponto de Coleta')
                                    <th scope="col" class="text-center text-warning">Editar</th>
                                    <th scope="col" class="text-center text-danger">Excluir</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            @foreach($pontosColeta as $pontoColeta)
                                <tr>
                                    <th scope="row">{{ $pontoColeta->id }}</th>
                                    <td>{{ $pontoColeta->nome }}</td>
                                    <td class="text-center">
                                        <a class="btn btn-outline-success btn-sm" href="{{ route('pontoColeta.show', $pontoColeta->id) }}" data-bs-toggle="tooltip" data-bs-title="Ver">
                                            <img src="{{ asset('imgs/ver.png') }}" alt="Ver mais" width="30">
                                        </a>
                                    </td>
                                    @if(Auth::user()->tipo === 'Administrador' || Auth::user()->tipo === 'Ponto de Coleta')
                                        <td class="text-center">
                                            <a class="btn btn-outline-warning btn-sm" href="{{ route('pontoColeta.edit', $pontoColeta->id) }}" data-bs-toggle="tooltip" data-bs-title="Editar">
                                                <img src="{{ asset('imgs/escrever.png') }}" alt="Editar" width="30">
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <form name="form_delete" action="{{ route('pontoColeta.destroy', $pontoColeta->id) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <span data-bs-toggle="modal" data-bs-target="#mostrarModalExlusao" onclick="botaoExcluir(this, '{{ $pontoColeta->nome }}', 'Ponto de Coleta')">
                                                    <button type="button" class="btn btn-outline-danger btn-sm">
                                                        <img src="{{ asset('imgs/excluir.png') }}" alt="Deletar" width="30">
                                                    </button> 
                                                </span>                                                                               
                                            </form>
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @endif
    </div>
    <div class="row">
        <div class="col border border-success" id="map" style="height: 500px; width: 50%;"></div>
    </div>
</div> 

@push('script')
    @vite(['resources/js/leaflet'])
@endpush

@endsection
