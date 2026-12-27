<div class="two-columns">
    <div class="d-flex justify-content-center align-items-center">
        <div class="img-gradient"></div>
    </div>

    <div class="form-sign-up-container">
        <div class="row mb-2">
            <div class="col-12 mb-2">
                <div class="d-flex flex-column pt-0">
                    <h1 class="fw-bold mb-1">Crea tu cuenta nueva</h1>
                    <p class="mt-1">Completa los datos para comenzar</p>
                </div>
            </div>
        </div>
        <form action="{{ route('auth.register.store') }}" method="POST">
            @csrf

            <div class="row mb-2">
                <x-form.input name="name" label="Nombre(s):" placeholder="Ej. Juan Carlos" required />
            </div>

            <div class="row mb-2">
                <x-form.input name="last_name" label="Apellido(s):" placeholder="Ej. Pérez García" required />
            </div>

            <div class="row mt-2 mb-2">
                <x-form.input name="username" label="Nombre de usuario:" placeholder="Ej. juan_perez" required />
            </div>

            <div class="row mb-2">
                <x-form.input name="email" type="email" label="Correo electrónico:" placeholder="Ej. usuario@email.com" required />
            </div>

            <div class="row mb-2">
                <x-form.password name="password" label="Contraseña:" required />
            </div>

            <div class="row mb-2">
                <x-form.password name="password_confirmation" label="Confirmar contraseña:" required />
            </div>

            <div class="row mt-4 d-flex justify-content-between align-items-end flex-column flex-md-row">
                <div class="col-12 col-md-auto mb-2 mb-md-0 text-center">
                    <x-buttons.go-back-button :href="route('auth.login.index')" class="pb-1">
                        Regresar
                    </x-buttons.go-back-button>
                </div>

                <div class="col-12 col-md-auto text-center">
                    <x-buttons.primary-button type="submit" :useIcon="false" class="rounded-12px">
                        Crear cuenta
                    </x-buttons.primary-button>
                </div>
            </div>
        </form>
    </div>
</div>