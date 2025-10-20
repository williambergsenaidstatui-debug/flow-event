<x-guest-layout>
<style>/* Reset e organização total do layout */
.form-section {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    min-height: 100vh;
}

.form-container {
    background: #111111;
    border-radius: 16px;
    padding: 40px 35px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Organização PRINCIPAL do formulário */
.form-container form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    width: 100%;
}

/* Cada grupo de campo */
.form-container form > div {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    margin: 0 !important;
}

/* Remove TODOS os margins conflitantes */
.form-container .mt-4,
.form-container .mt-1,
.form-container .mt-2,
.form-container .mt-6 {
    margin-top: 0 !important;
}

/* Labels */
.input-label {
    color: #f0f0f0;
    font-weight: 600;
    font-size: 0.95rem;
    margin-bottom: 0.25rem;
}

/* Inputs */
.text-input {
    width: 100%;
    padding: 12px 16px;
    background: #1a1a1a;
    border: 1.5px solid #333;
    border-radius: 8px;
    color: #fff;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.text-input:focus {
    outline: none;
    border-color: #00ff88;
    box-shadow: 0 0 0 2px rgba(0, 255, 136, 0.2);
}

/* Mensagens de erro */
.input-error {
    color: #ff6b6b;
    font-size: 0.85rem;
    margin-top: 0.25rem;
}

/* Container dos botões - CORRIGIDO */
.flex.items-center.justify-end {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
    margin-top: 1rem !important;
}

/* Link "Already registered?" */
.underline {
    color: #a0a0a0;
    text-decoration: none;
    font-size: 0.9rem;
    text-align: center;
    padding: 8px 0;
    transition: color 0.3s ease;
}

.underline:hover {
    color: #00ff88;
}

/* Botão Register */
.primary-button {
    background: linear-gradient(135deg, #00ff88, #00cc6a);
    color: #000;
    border: none;
    border-radius: 8px;
    padding: 12px 24px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.primary-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 255, 136, 0.3);
}

/* Desktop - lado a lado */
@media (min-width: 640px) {
    .flex.items-center.justify-end {
        flex-direction: row;
        justify-content: space-between;
        align-items: center;
    }
    
    .underline {
        text-align: left;
        padding: 0;
    }
    
    .primary-button {
        width: auto;
        min-width: 120px;
    }
    
    .ms-4 {
        margin-left: 1rem !important;
    }
}

/* Mobile first - garante organização em telas pequenas */
@media (max-width: 639px) {
    .form-container {
        padding: 30px 25px;
    }
    
    .form-container form {
        gap: 1.25rem;
    }
    
    .primary-button {
        order: -1; /* Botão primeiro no mobile */
    }
}

/* Animações suaves */
.form-container form > div {
    animation: fadeInUp 0.5s ease-out;
}

.form-container form > div:nth-child(1) { animation-delay: 0.1s; }
.form-container form > div:nth-child(2) { animation-delay: 0.2s; }
.form-container form > div:nth-child(3) { animation-delay: 0.3s; }
.form-container form > div:nth-child(4) { animation-delay: 0.4s; }
.form-container form > div:nth-child(5) { animation-delay: 0.5s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}</style>

    
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->

      <div>
    <img src="{{ asset('logo-tt.png') }}" alt="Logo Flow Events">
</div>
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>


        <style>.ms-4 {
    background: #00ff88 !important;
    color: #000 !important;
    border: none !important;
    border-radius: 25px !important;
    padding: 12px 30px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    transition: all 0.3s ease !important;
}

.ms-4:hover {
    background: #00cc6a !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 5px 15px rgba(0, 255, 136, 0.3) !important;
}</style>
        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Registrar') }}
            </x-primary-button>
        </div>
        
    </form>

</x-guest-layout>
