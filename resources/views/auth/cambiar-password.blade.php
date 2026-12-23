<x-guest-layout>
    <div style="display:flex; gap:12px; align-items:flex-start; margin-bottom:20px;">
        <span style="flex:none; width:40px; height:40px; border-radius:10px; background:#f3eaf6; color:#6A2C75;
                     display:flex; align-items:center; justify-content:center;">
            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
        </span>
        <div>
            <h1 style="font-size:18px; font-weight:700; color:#2c1a30; margin:0;">
                {{ $obligatorio ? 'Crea tu contraseña' : 'Cambiar contraseña' }}
            </h1>
            <p style="font-size:13px; color:#5c4a63; margin:4px 0 0;">
                @if ($obligatorio)
                    Entraste con una contraseña temporal. Por seguridad, elige una nueva que solo tú conozcas.
                @else
                    Elige una contraseña nueva de al menos 8 caracteres.
                @endif
            </p>
        </div>
    </div>

    <form method="POST" action="{{ route('password.cambiar.guardar') }}" novalidate>
        @csrf
        @method('PUT')

        <div>
            <x-input-label for="password" value="Nueva contraseña" />
            <x-text-input id="password" class="block w-full mt-1" type="password" name="password" required autofocus autocomplete="new-password" />
            <p class="mt-1 text-xs text-gray-500">Al menos 8 caracteres.</p>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Escríbela otra vez" />
            <x-text-input id="password_confirmation" class="block w-full mt-1" type="password" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <x-primary-button class="justify-center w-full py-3 mt-6 font-semibold text-white bg-yellow-600 rounded-md hover:bg-yellow-700">
            Guardar contraseña
        </x-primary-button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm text-gray-500 hover:text-gray-700 hover:underline">Salir</button>
    </form>
</x-guest-layout>
