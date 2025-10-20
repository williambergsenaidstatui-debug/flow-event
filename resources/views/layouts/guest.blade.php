<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flow Events - Organize Seus Eventos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #00ff88;
            --dark-green: #00cc6a;
            --light-green: #80ffc4;
            --dark-bg: #0a0a0a;
            --card-bg: #111111;
            --accent-purple: #8a2be2;
            --text-light: #f0f0f0;
            --text-gray: #a0a0a0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-light);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .container {
            display: flex;
            min-height: 100vh;
            position: relative;
        }
        
        /* Background Animation */
        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 15s infinite linear;
        }
        
        .circle-1 {
            width: 300px;
            height: 300px;
            background: var(--primary-green);
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }
        
        .circle-2 {
            width: 200px;
            height: 200px;
            background: var(--accent-purple);
            top: 60%;
            right: 10%;
            animation-delay: 5s;
        }
        
        .circle-3 {
            width: 150px;
            height: 150px;
            background: var(--light-green);
            bottom: 10%;
            left: 20%;
            animation-delay: 10s;
        }
        
        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
            100% {
                transform: translateY(0) rotate(360deg);
            }
        }
        
        /* Logo Section */
        .logo-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            position: relative;
        }
        
        .logo-container {
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .logo {
            font-size: 2.5rem;
            font-weight: 50;
            background: linear-gradient(135deg, var(--primary-green), var(--accent-purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            line-height: 1.1;
            letter-spacing: -1px;
        }
        
        .tagline {
            font-size: 1.4rem;
            color: var(--text-gray);
            margin-bottom: 30px;
            line-height: 1.6;
            max-width: 400px;
        }
        
        .features {
            list-style: none;
            margin-top: 40px;
        }
        
        .features li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 1.1rem;
        }
        
        .features i {
            color: var(--primary-green);
            margin-right: 15px;
            font-size: 1.3rem;
        }
        
        /* Form Section */
        .form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        
        .form-container {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
            overflow: hidden;
        }
        
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-green), var(--accent-purple));
        }
        
        .form-title {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-light);
        }
        
        .form-subtitle {
            color: var(--text-gray);
            margin-bottom: 30px;
            font-size: 1rem;
        }
        
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-light);
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 15px;
            background-color: #1a1a1a;
            border: 1px solid #333;
            border-radius: 8px;
            color: white;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-green);
            box-shadow: 0 0 0 2px rgba(0, 255, 136, 0.2);
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 40px;
            color: var(--text-gray);
            cursor: pointer;
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.9rem;
        }
        
        .remember {
            display: flex;
            align-items: center;
        }
        
        .remember input {
            margin-right: 8px;
        }
        
        .forgot-password {
            color: var(--primary-green);
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .forgot-password:hover {
            color: var(--light-green);
        }
        
        .btn-primary {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, var(--primary-green), var(--dark-green));
            color: black;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 20px;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 255, 136, 0.3);
        }
        
        .divider {
            text-align: center;
            margin: 20px 0;
            color: var(--text-gray);
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 45%;
            height: 1px;
            background: #333;
        }
        
        .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 0;
            width: 45%;
            height: 1px;
            background: #333;
        }
        
        .social-login {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1a1a1a;
            border: 1px solid #333;
            color: var(--text-light);
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .social-btn:hover {
            border-color: var(--primary-green);
            transform: translateY(-2px);
        }
        
        .form-footer {
            text-align: center;
            color: var(--text-gray);
            font-size: 0.9rem;
        }
        
        .form-footer a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .form-footer a:hover {
            color: var(--light-green);
        }
        
        /* Responsive Design */
        @media (max-width: 968px) {
            .container {
                flex-direction: column;
            }
            
            .logo-section {
                padding: 10px 10px 10px;
            }
            
            .form-section {
                padding: 10px;
            }
            
            .logo {
                font-size: 1.5rem;
            }
        }
        
        /* Animation for form elements */
        .form-group {
            animation: fadeInUp 0.5s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Custom checkbox */
        .checkbox-container {
            display: flex;
            align-items: center;
            position: relative;
            padding-left: 30px;
            cursor: pointer;
            user-select: none;
        }
        
        .checkbox-container input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }
        
        .checkmark {
            position: absolute;
            left: 0;
            height: 20px;
            width: 20px;
            background-color: #1a1a1a;
            border: 1px solid #333;
            border-radius: 4px;
        }
        
        .checkbox-container:hover input ~ .checkmark {
            border-color: var(--primary-green);
        }
        
        .checkbox-container input:checked ~ .checkmark {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }
        
        .checkmark:after {
            content: "";
            position: absolute;
            display: none;
        }
        
        .checkbox-container input:checked ~ .checkmark:after {
            display: block;
        }
        
        .checkbox-container .checkmark:after {
            left: 6px;
            top: 2px;
            width: 5px;
            height: 10px;
            border: solid black;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="bg-animation">
        <div class="bg-circle circle-1"></div>
        <div class="bg-circle circle-2"></div>
        <div class="bg-circle circle-3"></div>
    </div>
    
    <div class="container">
        <div class="logo-section">
            <div class="logo-container">
               
                <p class="logo">A plataforma definitiva para organizar, gerenciar e promover eventos de forma elegante e eficiente.</p>
                
                <ul class="features">
                    <li><i class="fas fa-check-circle"></i> Criação de eventos personalizados</li>
                    <li><i class="fas fa-check-circle"></i> Venda de ingressos online</li>
                    <li><i class="fas fa-check-circle"></i> Ferramentas de marketing integradas</li>
                    <li><i class="fas fa-check-circle"></i> Análises e relatórios detalhados</li>
                    <li><i class="fas fa-check-circle"></i> App móvel para participantes</li>
                </ul>
            </div>
        </div>
        
   

<style>/* Estilos adicionais para o form-section */
.form-section {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px;
    position: relative;
    z-index: 10;
}

/* Melhorias para o form-container */
.form-container {
    background-color: var(--card-bg);
    border-radius: 16px;
    padding: 40px;
    width: 100%;
    max-width: 450px;
    box-shadow: 
        0 10px 40px rgba(0, 0, 0, 0.5),
        0 0 0 1px rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(10px);
}

/* Efeito de brilho sutil */
.form-container::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(
        circle,
        rgba(0, 255, 136, 0.1) 0%,
        transparent 70%
    );
    z-index: -1;
    animation: rotate 10s linear infinite;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Melhorias para responsividade */
@media (max-width: 968px) {
    .form-section {
        padding: 20px;
        min-height: auto;
    }
    
    .form-container {
        padding: 30px 25px;
        margin: 20px 0;
    }
}

/* Efeito de hover suave */
.form-container:hover {
    transform: translateY(-5px);
    transition: transform 0.3s ease;
    box-shadow: 
        0 15px 50px rgba(0, 0, 0, 0.6),
        0 0 0 1px rgba(0, 255, 136, 0.2);
}

/* Scroll suave para conteúdo longo */
.form-container {
    max-height: 90vh;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: var(--primary-green) transparent;
}

.form-container::-webkit-scrollbar {
    width: 6px;
}

.form-container::-webkit-scrollbar-track {
    background: transparent;
}

.form-container::-webkit-scrollbar-thumb {
    background: var(--primary-green);
    border-radius: 3px;
}

/* Animações de entrada */
.form-container {
    animation: slideInRight 0.6s ease-out;
}

@keyframes slideInRight {
    from {
        opacity: 0;
        transform: translateX(50px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Estados de foco melhorados */
.form-container:focus-within {
    border-color: var(--primary-green);
    box-shadow: 
        0 0 0 2px rgba(0, 255, 136, 0.3),
        0 10px 40px rgba(0, 0, 0, 0.5);




        
}</style>
        <div class="form-section">
    <div class="form-container">
        {{ $slot }}
    </div>
</div>
    </body>
</html>
