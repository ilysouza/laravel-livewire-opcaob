<div class="container mt-4">
    <h2>Cadastro de Usuário</h2>

    <!-- Mensagem de sucesso -->
    <div aria-live="polite">
        @if ($success)
            <div class="alert alert-success">
                {{ $success }}
            </div>
        @endif
    </div>

    <!-- Formulário que executa save quando for enviado -->
    <form wire:submit="save">

        <div class="mb-3">
            <label for="name">Nome</label>

            <input id="name" type="text" class="form-control" wire:model.live.debounce.500ms="name">

            @error('name')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email">E-mail</label>

            <input id="email" type="email" class="form-control" wire:model.live.debounce.500ms="email">

            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password">Senha</label>

            <input id="password" type="password" class="form-control" wire:model.live.debounce.500ms="password">

            @error('password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation">Confirmar senha</label>

            <input id="password_confirmation" type="password" class="form-control"
                wire:model.live.debounce.500ms="password_confirmation">

            @error('password_confirmation')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>


        <!-- Botão com carregamento -->
        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
            <span wire:loading.remove wire:target="save">
                Cadastrar
            </span>

            <span wire:loading wire:target="save">
                Cadastrando...
            </span>
        </button>

    </form>
</div>
