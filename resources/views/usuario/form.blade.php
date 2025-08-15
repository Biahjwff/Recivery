 <fieldset>
    <div class="row justify-content-center">
        <div class="text-center">
            <h1>Cadastrar Usuário</h1>
        </div>
        
        <div class="col-md-10 form-group">
            <div class="mt-2">
                <label for="name">Nome:</label>
                <input
                    placeholder="Informe o nome do usuario..."
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    required
                    autocomplete="name"
                    :value="old('name')"
                >
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        
            <div class="mt-3">
                <label for="tipo">Tipo:</label>

                <input type="radio" class="btn-check" name="tipo" id="Administrador" value="Administrador" autocomplete="off">
                <label class="btn btn-outline-success" for="Administrador">Ponto de coleta</label>

                <input type="radio" class="btn-check" name="tipo" id="Ponto de Coleta" value="Ponto de Coleta" autocomplete="off">
                <label class="btn btn-outline-success" for="Ponto de Coleta">Ponto de coleta</label>

                <input type="radio" class="btn-check" name="tipo" id="Coletor" value="Coletor" autocomplete="off">
                <label class="btn btn-outline-success" for="Coletor">Coletor</label>

                <input type="radio" class="btn-check" name="tipo" id="Default" value="Default" autocomplete="off">
                <label class="btn btn-outline-success" for="Default">Nenhum dos anteriores</label>
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />

            {{-- Email --}}
            <div class="mt-2">
                <label for="email">Email:</label>
                <input
                    placeholder="Informe o email do usuario..."
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    required
                    autocomplete="email"
                    :value="old('email')"
                >
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        
            {{-- Senha --}}
            <div class="mt-2">
                <label for="password">Senha:</label>
                <input
                    placeholder="Informe a senha do usuario..."
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    required
                    autocomplete="new-password"
                >
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
            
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
