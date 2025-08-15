<fieldset>
    <div class="row justify-content-center">
        <div class="text-center">
            <h1>Cadastrar Resíduo</h1>
        </div>
        
        <div class="col-10 form-group">

            <div class="row mt-2">
                <div class="col">
                    <label for="descricao">Descrição:</label>
                    <input 
                        type="text" 
                        name="descricao" 
                        id="descricao"
                        placeholder="Informe a descricao do resíduo..."
                        class="form-control"
                        required="required"
                        value="@if(isset($residuo->descricao)){{ $residuo->descricao }}@endif"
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
                        id="acao">@if(isset($residuo->id)) Alterar @else Salvar @endif
                    </button>
                </div>
            </div>
        </div>

    
    </div>
</fieldset>
@push('script')
    @vite(['resources/js/leaflet'])
@endpush
