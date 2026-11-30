<div class="bg-white vh-100">

    <!--Navbar-->
    <nav class="navbar bg-muted-warning fg-2">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1 ms-5 fs-xl fg-emphasis-warning">Opção B</span>
        </div>
    </nav>

    <!-- Mensagem de sucesso -->
    <div aria-live="polite" mt-5>
        @if ($success)
        <div class="alert alert-success">
            {{ $success }}
        </div>
        @endif
    </div>

    <div class="position-absolute top-50 start-50 translate-middle">

        <div class="card card-body shadow p-5 bg-subtle-warning rounded" style="width: 700px;">

            <div class="d-flex justify-content-center">
                <h2 class="fg-emphasis-warning">Cadastro de Usuário</h2>
            </div>

            <!-- Formulário que executa save quando for enviado -->
            <form wire:submit="save">

                <div class="mb-3">
                    <label for="name">Nome</label>

                    <input id="name" type="text" class="form-control" wire:model.live.change="name">

                    @error('name')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email">E-mail</label>

                    <input id="email" type="email" class="form-control" wire:model.live.change="email">

                    @error('email')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password">Senha</label>

                    <input id="password" type="password" class="form-control" wire:model.live.change="password">

                    @error('password')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation">Confirmar senha</label>

                    <input id="password_confirmation" type="password" class="form-control"
                        wire:model.live.change="password_confirmation">

                    @error('password_confirmation')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex justify-content-center">

                    <!-- Botão com carregamento -->
                    <button type="submit" class="btn-solid btn-styled theme-warning" wire:loading.attr="disabled"
                        wire:target="save">
                        <span wire:loading.remove wire:target="save" class="fw-medium fg-emphasis-warning">
                            Cadastrar
                        </span>

                        <span wire:loading wire:target="save" class="fw-medium fg-emphasis-warning">
                            Cadastrando...
                        </span>
                    </button>

                </div>

            </form>

        </div>

    </div>



</div>