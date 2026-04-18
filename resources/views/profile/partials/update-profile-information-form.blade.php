<section>
    <header class="mb-4">
        <h2 class="h5 fw-bold text-white mb-1">Compte de connexion</h2>
        <p class="text-muted small mb-0">
            Nom affiché dans l’application et adresse e-mail utilisés pour vous connecter à GECMC.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="d-flex flex-column gap-3">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="form-label text-light small fw-semibold">Nom affiché</label>
            <input id="name" name="name" type="text" class="form-control modern-select w-100" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            @error('name')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="email" class="form-label text-light small fw-semibold">Adresse e-mail</label>
            <input id="email" name="email" type="email" class="form-control modern-select w-100" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="small text-light mb-2">
                        Votre adresse e-mail n’est pas vérifiée.
                        <button form="send-verification" type="submit" class="btn btn-link btn-sm p-0 align-baseline text-cmc text-decoration-none">
                            Renvoyer l’e-mail de vérification
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="small text-success mb-0">Un nouveau lien a été envoyé à votre adresse e-mail.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3 pt-1">
            <button type="submit" class="btn btn-modern">Enregistrer</button>
            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="small text-success mb-0"
                >Enregistré.</p>
            @endif
        </div>
    </form>
</section>
