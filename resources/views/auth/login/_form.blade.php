<form method="POST" action="{{ route('auth.login.store') }}" 
    class="w-100">
    @csrf
    <div class="text-center mt-2 mb-5">
        <h2 class="fw-bold">Bienvenido de vuelta</h2>
        <h5 class="text-muted">Inicia sesión para continuar</h5>
    </div>

    <x-form.input name="username" label="Usuario o correo electrónico" labelClass="mt-2 mb-1" autofocus required
        placeholder="Ej. usuario@email.com" class="min-h-50px input--login glass-container" />

    <x-form.password name="password" label="Contraseña" labelClass="mt-3 mb-1" required autocomplete="current-password"
        class="min-h-50px input--login glass-container" />

    <div class="auth-form-options">
        <x-form.checkbox name="remember" label="Recuérdame" containerClass="w-auto" 
        class="square-20px mt-0" />

        <a href="#" class="text-decoration-underline auth-form-options-link">
            ¿Olvidaste tu contraseña?
        </a>
    </div>

    <div class="text-center">
        <x-buttons.primary-button type="submit" :useIcon="false" class="w-100 mt-3 min-h-50px primary-button--login rounded-12px">
            Iniciar sesión
        </x-buttons.primary-button>
    </div>
</form>