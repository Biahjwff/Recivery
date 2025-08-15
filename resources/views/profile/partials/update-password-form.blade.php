<section>
    <header class="d-flex flex-column align-items-center">
        <h2>
            {{ __('Atualização de Senha') }}
        </h2>

        <p class="mt-1">
            {{ __('Garanta que a sua conta esteja utilizando uma senha segura') }}
        </p>
    </header>

    <form id="form_profile_password" method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')
        <fieldset>
            <div class="row justify-content-center mt-4">
                <div class="col-md-8 form-group">
    
                    {{-- Senha Atual --}}
                    <div class="">
                        <label for="current_password">Senha Atual</label>
                        <input
                            placeholder="Informe sua senha atual"
                            type="text"
                            id="current_password"
                            name="current_password"
                            class="form-control"
                            required
                            autocomplete="current-password"
                        >
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                
                    {{-- Nova Senha --}}
                    <div class="mt-2">
                        <label for="password">Nova Senha</label>
                        <input
                            placeholder="Informe sua senha nova"
                            type="text"
                            id="password"
                            name="password"
                            class="form-control"
                            required
                            autocomplete="new-password"
                        >
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                
                    {{-- Naturalidade --}}
                    <div class="mt-2">
                        <label for="password_confirmation">Confirme a Senha</label>
                        <input
                            placeholder="Confirme sua senha"
                            type="text"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            required
                            autocomplete="new-password"
                        >
                    </div>
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                
                    {{-- Registro --}}
                    <div class="my-3">
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-success">Alterar</button>
                        </div>
                    </div>
    
                </div>
            </div>
        </fieldset>
    </form>
</section>

