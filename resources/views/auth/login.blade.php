<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Dropdown Nama Karyawan -->
        <div>
            <x-input-label for="user_id" :value="__('Pilih Karyawan')" />
            <select id="user_id" name="user_id" 
                    class="block mt-1 w-full rounded-2xl border-gray-300 focus:border-orange-500 focus:ring-orange-500 py-3 text-base"
                    required autofocus>
                <option value="" hidden>-- Pilih Nama Karyawan --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
        </div>

        <!-- PIN -->
        <div class="mt-6">
            <x-input-label for="pin" :value="__('PIN Karyawan (4-6 digit)')" />
            <x-text-input id="pin" 
                          class="block mt-1 w-full rounded-2xl border-gray-300 focus:border-orange-500 focus:ring-orange-500 text-center tracking-widest text-3xl py-4"
                          type="password" 
                          name="pin" 
                          maxlength="6"
                          inputmode="numeric"
                          pattern="[0-9]*"
                          required />
            <x-input-error :messages="$errors->get('pin')" class="mt-2" />
        </div>

        {{-- <div class="flex items-center justify-between mt-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 focus:ring-orange-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat saya</span>
            </label>
        </div> --}}

        <div class="mt-8">
            <x-primary-button class="w-full py-4 text-base text-center font-semibold rounded-2xl bg-orange-500 hover:bg-orange-600">
                MASUK KE KASIR
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
