<div class="login-card">
    <h3 class="text-center fw-bold mb-4">Login</h3>

    <form>
        @if ($errors->has('errorMessage'))
        <div class="alert alert-danger">
            {{ $errors->first('errorMessage') }}
        </div>
        @endif
        <div class="mb-3 position-relative">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                <input type="email" wire:model="user.email" class="form-control <?= $errors->has('user.email') ? ' error' : '' ?>" placeholder="Email">
            </div>
            @if ($errors->has('user.email'))
            <div class="isInvalid">
                {{ $errors->first('user.email') }}
            </div>
            @endif
        </div>

        <div class="mb-3 position-relative">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" wire:model="user.password" class="form-control <?= $errors->has('user.password') ? ' error' : '' ?>" placeholder="Senha">
            </div>
             @if ($errors->has('user.password'))
            <div class="isInvalid">
                {{ $errors->first('user.password') }}
            </div>
            @endif
        </div>
        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-primary" wire:click.prevent="login">Entrar</button>
        </div>
    </form>
</div>