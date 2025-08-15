<fieldset>
    <div class="row justify-content-center">
        <div class="text-center">
            <h1>Cadastrar Coletor</h1>
        </div>
        
        <div class="col-10 form-group">

            <div class="row mt-2">
                <div class="col-6">
                    <label for="nome">Nome</label>
                    <input 
                        type="text" 
                        name="nome" 
                        id="nome"
                        placeholder="Informe o nome do coletor"
                        class="form-control"
                        required="required"
                        value="@if(isset($coletor->nome)){{ $coletor->nome }}@endif"
                    >
                </div>
                <div class="col-6">
                    <label for="telefone">Telefone</label>
                    <input 
                        type="text" 
                        name="telefone" 
                        id="telefone"
                        placeholder="Informe o telefone do coletor"
                        class="form-control"
                        required="required"
                        value="@if(isset($coletor->telefone)){{ $coletor->telefone }}@endif"
                    >
                </div>
            </div>

            <div class="row mt-2 justify-content-center">
                <div class="col-6">
                    <label for="residuo_id">Resíduos que coleta</label>
                    <select name="residuo_id[]" id="residuo_id" class="form-select" size="5" multiple aria-label="Multiple select example">
                        @foreach($residuos as $residuo)
                            <option value="{{ $residuo->id }}" 
                                @if(isset($coletor) && in_array($residuo->id, $coletor->residuos->pluck('id')->toArray())) 
                                    selected 
                                @endif
                            >{{ $residuo->descricao }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <label for="detalhes">Detalhes do que coleta</label><i class="text-danger text-end">(opcional)</i>
                    <textarea 
                        name="detalhes" 
                        id="detalhes" 
                        cols="30" 
                        rows="4"
                        class="form-control"
                        placeholder="Descreva detalhes da forma como coleta os resíduos (exemplos: latinhas-> amassadas, sacolas de cores diferentes para cada resíduo)..."
                    >@if(isset($coletor->detalhes)){{ $coletor->detalhes }}@endif</textarea>
                </div>               
            </div>

            <div class="row mt-2">
                <div class="col">
                    <label for="foto">Foto</label><i class="text-danger text-end">(opcional)</i>
                    <input 
                        type="file" 
                        name="foto" 
                        id="foto"
                        class="form-control"
                        value="@if(isset($coletor->foto)){{ $coletor->foto }}@endif"
                    >
                </div>              
            </div>

            <div class="row justify-content-center mt-5">
                <div class="d-grid col-6">
                    <button
                        type="submit"
                        class="btn btn-success"
                        name="acao"
                        value="salvar"
                        id="acao">@if(isset($coletor->id)) Alterar @else Salvar @endif
                    </button>
                </div>
            </div>
        </div>

    
    </div>
</fieldset>
@push('script')
    @vite(['resources/js/leaflet'])
@endpush
