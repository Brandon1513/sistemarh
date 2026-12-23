<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Entrar con Microsoft (cuentas de Dasavena) -->
    <a href="{{ route('auth.microsoft') }}"
       style="display:flex; align-items:center; justify-content:center; gap:10px; width:100%; height:46px;
              border:1.5px solid #e6d9ed; border-radius:8px; background:#fff; color:#2c1a30;
              font-size:14px; font-weight:600; text-decoration:none; transition:border-color .15s, box-shadow .15s;"
       onmouseover="this.style.borderColor='#6A2C75'; this.style.boxShadow='0 2px 8px rgba(106,44,117,.15)'"
       onmouseout="this.style.borderColor='#e6d9ed'; this.style.boxShadow='none'">
        <svg width="18" height="18" viewBox="0 0 21 21" aria-hidden="true">
            <rect x="1" y="1" width="9" height="9" fill="#f25022"/>
            <rect x="11" y="1" width="9" height="9" fill="#7fba00"/>
            <rect x="1" y="11" width="9" height="9" fill="#00a4ef"/>
            <rect x="11" y="11" width="9" height="9" fill="#ffb900"/>
        </svg>
        Entrar con Microsoft
    </a>

    <!-- Errores del inicio con Microsoft (llegan como "email", que el formulario ya no usa) -->
    <x-input-error :messages="$errors->get('email')" class="mt-2" />

    <div style="display:flex; align-items:center; gap:12px; margin:20px 0; color:#5c4a63; font-size:12px;">
        <span style="flex:1; height:1px; background:rgba(106,44,117,.25);"></span>
        o con tu número de empleado o correo
        <span style="flex:1; height:1px; background:rgba(106,44,117,.25);"></span>
    </div>

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <!-- Correo o número de empleado -->
        <div>
            <x-input-label for="usuario" value="Número de empleado o correo" />
            <x-text-input id="usuario" class="block w-full mt-1" type="text" name="usuario" :value="old('usuario')"
                          required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('usuario')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="block w-full mt-1"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="text-indigo-600 border-gray-300 rounded shadow-sm focus:ring-indigo-500" name="remember">
                <span class="text-sm text-gray-600 ms-2">Recordarme</span>
            </label>
        </div>

        <!-- Forgot Password -->
        <div class="my-5 text-sm">
            <a href="{{ route('password.request') }}" class="text-purple-600 hover:text-purple-800 hover:underline">
                ¿Olvidaste tu contraseña?
            </a>
            <p class="mt-1 text-xs text-gray-500">Si no tienes correo de Dasavena, pide a Recursos Humanos que la restablezca.</p>
        </div>

        <!-- Login Button -->
        <x-primary-button class="justify-center w-full py-3 font-semibold text-white bg-yellow-600 rounded-md hover:bg-yellow-700 focus:bg-yellow-800 active:bg-yellow-900">
            Iniciar sesión
        </x-primary-button>
    </form>
</x-guest-layout>
