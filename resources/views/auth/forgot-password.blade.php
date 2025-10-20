<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        <h1>Esqueceu sua senha? </h1><br>
        {{ __('
         Basta nos informar seu endereço de e-mail e enviaremos por e-mail um link de redefinição de senha que permitirá que você escolha uma nova. ') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status  class="mb-4" :status="session('status')" / >

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div style="margin-top: 20px" >
            <x-input-label for="email" :value="__('Email: ')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>


    

<style>


.custom-button {
      background: #00ff88 !important;
    color: #000 !important;
    border: none !important;
    border-radius: 25px !important;
    padding: 12px 30px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
    margin-top: 40px;
      margin-left: 10px;
    width: 340px !important; /* AUMENTE OU REDUZA CONFORME NECESSÁRIO */
}

.custom-button:hover {
    background: #00cc6a !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 5px 15px rgba(0, 255, 136, 0.3) !important;
}
</style>

        <div class="flex items-center justify-end mt-4 ">
            <x-primary-button class="custom-button">
                {{ __('Redefinir senha') }}
            </x-primary-button >
        </div>
    </form>
</x-guest-layout>
