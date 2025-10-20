<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Flow Events')</title>
    <style>
        /* Reset e configurações gerais */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #000;
            color: #fff;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Cores principais */
        .primary-color {
            color: #2cff05;
        }

        /* Header */
        header {
            background-color: rgba(0, 0, 0, 0.95);
            position: fixed;
            width: 100%;
            z-index: 1000;
            border-bottom: 1px solid #2cff05;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo img {
            width: 120px;
            height: auto;
            transition: transform 0.3s;
        }

        .logo img:hover {
            transform: scale(1.05);
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 30px;
            position: relative;
        }

        nav ul li a {
            font-weight: 500;
            padding: 5px 0;
            position: relative;
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #2cff05;
            transition: width 0.3s;
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        nav ul li a:hover {
            color: #2cff05;
        }

       .cta-button {
            background-color: #2cff05;
            color: #000;
            padding: 3px 6px; /* diminuído */
            border-radius: 4px;
            font-weight: 600;
            font-size: 12px; /* adicionado para diminuir a fonte */
            transition: all 0.3s;
            border: 2px solid #2cff05;
        }

        .cta-button:hover {
            background-color: transparent;
            color: #2cff05;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44, 255, 5, 0.3);
        }

        /* Menu Mobile */
        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .menu-toggle span {
            width: 25px;
            height: 3px;
            background: #fff;
            margin: 3px 0;
            transition: 0.3s;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .menu-toggle {
                display: flex;
            }

            nav ul {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: rgba(0, 0, 0, 0.95);
                flex-direction: column;
                align-items: center;
                justify-content: flex-start;
                padding-top: 50px;
                transition: left 0.3s ease;
            }

            nav ul.active {
                left: 0;
            }

            nav ul li {
                margin: 15px 0;
            }

            .header-container {
                padding: 10px 0;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <img src="/logo-tt.png" alt="Flow Events">
            </div>
            
            <div class="menu-toggle" id="menuToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
            
            <nav>
                <ul id="navMenu">
                    <li><a href="{{ route('home') }}">Início</a></li>
                    <li><a href="{{ route('sobre') }}">Sobre nós</li>
                    <li><a href="https://web.whatsapp.com/">Contato</a></li>
                    <li><a href="{{ route('pacotes') }}">pacotes</a></li>

                    <li><a href="#">Reservas</a></li>
                </ul>
            </nav>
            
           <a class="cta-button" id="loginButton" href="{{ route('login') }}">Fazer Login</a>
        </div>
    </header>

    <main style="padding-top: 100px;">
        <!-- Conteúdo da página será inserido aqui -->
        @yield('condent')
    </main>

   
</body>
</html>