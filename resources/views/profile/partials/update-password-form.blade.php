<section>
    <header class="mb-4">
        <h2 class="h5 fw-bold text-white mb-1">Mot de passe</h2>
        <p class="text-muted small mb-0">
            Utilisez un mot de passe long et unique pour sécuriser votre compte.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="d-flex flex-column gap-3">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="form-label text-light small fw-semibold">Mot de passe actuel</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control modern-select w-100" autocomplete="current-password" />
            @error('current_password', 'updatePassword')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="update_password_password" class="form-label text-light small fw-semibold">Nouveau mot de passe</label>
            <input id="update_password_password" name="password" type="password" class="form-control modern-select w-100" autocomplete="new-password" />
            @error('password', 'updatePassword')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="update_password_password_confirmation" class="form-label text-light small fw-semibold">Confirmer le mot de passe</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control modern-select w-100" autocomplete="new-password" />
            @error('password_confirmation', 'updatePassword')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3 pt-1">
            <button type="submit" class="btn btn-modern">Mettre à jour le mot de passe</button>
            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="small text-success mb-0"
                >Mot de passe mis à jour.</p>
            @endif
        </div>
    </form>
</section>
