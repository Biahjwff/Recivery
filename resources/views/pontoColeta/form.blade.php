<fieldset>
    <div class="row justify-content-center">
        <div class="text-center">
            <h1>Cadastrar Ponto de Coleta</h1>
        </div>
        
        <div class="col-10 form-group">

            <div class="row mt-2">
                <div class="col">
                    <label for="nome">Nome</label>
                    <input 
                        type="text" 
                        name="nome" 
                        id="nome"
                        placeholder="Informe o nome do ponto de coleta..."
                        class="form-control"
                        required="required"
                        value="@if(isset($pontoColeta->nome)){{ $pontoColeta->nome }}@endif"
                    >
                </div>            
            </div>

            <div class="row mt-2 justify-content-center">
                <div class="col-6">
                    <label for="residuo_id">Resíduos que recolhe</label>
                    <select name="residuo_id[]" id="residuo_id" class="form-select" size="5" multiple aria-label="Multiple select example">
                        @foreach($residuos as $residuo)
                            <option value="{{ $residuo->id }}" 
                                @if(isset($pontoColeta) && in_array($residuo->id, $pontoColeta->residuos->pluck('id')->toArray())) 
                                    selected 
                                @endif
                            >{{ $residuo->descricao }}
                            </option>
                        @endforeach
                    </select>
                </div>      
                <div class="col-6">
                    <label for="detalhes">Detalhes da coleta</label><i class="text-danger text-end">(opcional)</i>
                    <textarea 
                        name="detalhes" 
                        id="detalhes" 
                        cols="30" 
                        rows="4"
                        class="form-control"
                        placeholder="Descreva detalhes da forma como recebem os resíduos (exemplos: latinhas-> amassadas, sacolas de cores diferentes para cada resíduo)..."
                    >@if(isset($pontoColeta->detalhes)){{ $pontoColeta->detalhes }}@endif</textarea>
                </div>            
            </div>

            <div class="row mt-2">
                <div class="col">
                    <label for="foto">Logo/Foto</label><i class="text-danger text-end">(opcional)</i>
                    <input 
                        type="file" 
                        name="foto" 
                        id="foto"
                        class="form-control"
                        value="@if(isset($pontoColeta->foto)){{ $pontoColeta->foto }}@endif"
                    >
                </div>              
            </div>

            <div class="row mt-2">
                <div class="col-6 d-flex align-content-around flex-wrap">
                    <label for="latitude">Latitude</label>
                    <input 
                        type="text" 
                        name="latitude" 
                        id="latitude"
                        placeholder="Informe a latitude do ponto de coleta..."
                        class="form-control"
                        required="required"
                        value="@if(isset($pontoColeta->latitude)){{ $pontoColeta->latitude }}@endif"
                    >
                    <label for="longitude">Longitude</label>
                    <input 
                        type="text" 
                        name="longitude" 
                        id="longitude"
                        placeholder="Informe a longitude do ponto de coleta..."
                        class="form-control"
                        required="required"
                        value="@if(isset($pontoColeta->longitude)){{ $pontoColeta->longitude }}@endif"
                    >
                </div>
                <div class="col-6">
                    <div class="border border-success" id="map" style="height: 150px; width: 100%;"></div>
                </div>
            </div>
            <div class="row pt-4">
                <hr class="text-primary">
                <div class="text-center">
                    <i><p class="text-primary">Selecione a localização no mapa para preencher os campos <b>latitude</b> e <b>longitude</b></p></i>             
                </div>
                <hr class="text-primary">
            </div>

            <div class="row justify-content-center mt-5">
                <div class="d-grid col-6">
                    <button
                        type="submit"
                        class="btn btn-success"
                        name="acao"
                        value="salvar"
                        id="acao">@if(isset($pontoColeta->id)) Alterar @else Salvar @endif
                    </button>
                </div>
            </div>
        </div>

    
    </div>
</fieldset>
@push('script')
    @vite(['resources/js/leaflet'])
@endpush
