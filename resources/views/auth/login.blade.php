<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <style>
        /* Reset e organização total do layout */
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

        /* Remember Me checkbox */
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #f0f0f0;
            font-size: 0.9rem;
        }

        /* CONTAINER DOS BOTÕES - TOTALMENTE REFEITO */
        .buttons-group {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 2rem;
            width: 100%;
        }

        /* BOTÃO LOGIN PRINCIPAL */
        .login-button {
            background: linear-gradient(135deg, #00ff88, #00cc6a);
            color: #000;
            border: none;
            border-radius: 12px;
            padding: 14px 24px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 255, 136, 0.2);
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 255, 136, 0.4);
            background: linear-gradient(135deg, #00ff88, #00ffaa);
        }

        .login-button:active {
            transform: translateY(0);
        }

        /* BOTÃO DE CADASTRO */
        .register-button {
            background: transparent;
            color: #00ff88;
            border: 2px solid #00ff88;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex: 1;
        }

        .register-button:hover {
            background: #00ff88;
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 255, 136, 0.3);
        }

        /* BOTÃO ESQUECI SENHA */
        .forgot-button {
            background: transparent;
            color: #ff6b6b;
            border: 2px solid #ff6b6b;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            flex: 1;
        }

        .forgot-button:hover {
            background: #ff6b6b;
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.3);
        }

        /* CONTAINER PARA BOTÕES LADO A LADO */
        .inline-buttons {
            display: flex;
            gap: 1rem;
            width: 100%;
        }

        /* ÍCONES NOS BOTÕES */
        .button-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* VERSÃO MOBILE - EMPILHADO */
        @media (max-width: 767px) {
            .form-container {
                padding: 30px 25px;
            }
            
            .form-container form {
                gap: 1.25rem;
            }
            
            .buttons-group {
                gap: 1rem;
            }
            
            .login-button {
                padding: 16px 24px;
                font-size: 1.05rem;
            }
            
            .inline-buttons {
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .register-button,
            .forgot-button {
                padding: 14px 20px;
                font-size: 1rem;
            }
        }

        /* ESTILOS PARA O CHECKBOX REMEMBER ME */
        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 0;
        }

        .checkbox-container input[type="checkbox"] {
            width: 18px;
            height: 18px;
            accent-color: #00ff88;
        }

        .checkbox-label {
            color: #f0f0f0;
            font-size: 0.95rem;
            font-weight: 500;
        }
    </style>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('senha')" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

       <!-- Remember Me --> <div class="block mt-4"> 
        <label for="remember_me" class="inline-flex items-center">
             <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember"> 
             <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span> </label> </div>

        <!-- Botões -->
        <div class="buttons-group">
            <button type="submit" class="login-button">
                <svg class="button-icon" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                </svg>
                {{ __('Login') }}
            </button>

            <div class="inline-buttons">
                <a href="{{ route('register') }}" class="register-button">
                    <svg class="button-icon" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"></path>
                    </svg>
                    {{ __('Cadastre-se') }}
                </a>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-button">
                        <svg class="button-icon" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                        </svg>
                        {{ __('Esqueci a senha') }}
                    </a>
                @endif
            </div>
        </div>
    </form>
</x-guest-layout>