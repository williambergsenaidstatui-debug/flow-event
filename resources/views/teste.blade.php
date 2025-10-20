@extends('layouts.nav')
@extends('layouts.footer')

@section('title', 'Sobre Nós')

@section('content')
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nós - EventosVibe</title>
    <style>
        /* Reset e configurações gerais */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        :root {
            --primary-color: #0a0a0a;
            --secondary-color: #00ff00;
            --accent-color: #00cc00;
            --text-color: #ffffff;
            --light-bg: #1a1a1a;
        }
        
        body {
            background-color: var(--primary-color);
            color: var(--text-color);
            line-height: 1.6;
        }
        
        /* Hero Section */
        .hero {
            height: 60vh;
            background: linear-gradient(rgba(10, 10, 10, 0.7), rgba(10, 10, 10, 0.9)), url('https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 1rem;
            margin-top: 80px;
        }
        
        .hero-content {
            max-width: 800px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: #cccccc;
        }
        
        .highlight {
            color: var(--secondary-color);
        }
        
        /* Seção Sobre */
        .about {
            padding: 5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2.5rem;
        }
        
        .section-title span {
            color: var(--secondary-color);
        }
        
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            margin-bottom: 5rem;
        }
        
        .about-text h2 {
            font-size: 2rem;
            margin-bottom: 1.5rem;
            color: var(--secondary-color);
        }
        
        .about-text p {
            margin-bottom: 1.5rem;
            color: #cccccc;
        }
        
        .about-image {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 255, 0, 0.2);
        }
        
        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        /* Seção de Valores */
        .values {
            background-color: var(--light-bg);
            padding: 5rem 2rem;
        }
        
        .values-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .value-card {
            background-color: var(--primary-color);
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s;
            border: 1px solid #333;
        }
        
        .value-card:hover {
            transform: translateY(-10px);
            border-color: var(--secondary-color);
        }
        
        .value-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            color: var(--secondary-color);
        }
        
        .value-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        .value-card p {
            color: #cccccc;
        }
        
        /* Seção de Equipe */
        .team {
            padding: 5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .team-member {
            text-align: center;
        }
        
        .member-photo {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            overflow: hidden;
            border: 3px solid var(--secondary-color);
        }
        
        .member-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .team-member h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }
        
        .team-member .role {
            color: var(--secondary-color);
            margin-bottom: 1rem;
            font-weight: bold;
        }
        
        .team-member p {
            color: #cccccc;
            font-size: 0.9rem;
        }
        
        /* Seção de Estatísticas */
        .stats {
            background-color: var(--light-bg);
            padding: 5rem 2rem;
        }
        
        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: center;
        }
        
        .stat-item h2 {
            font-size: 3rem;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
        }
        
        .stat-item p {
            color: #cccccc;
            font-size: 1.1rem;
        }
        
        /* Div de Informações do Site */
        .site-info {
            background-color: var(--light-bg);
            border-radius: 15px;
            padding: 2.5rem;
            max-width: 1200px;
            margin: 0 auto 5rem;
            box-shadow: 0 10px 30px rgba(0, 255, 0, 0.1);
            border: 1px solid #333;
        }
        
        .site-info h2 {
            color: var(--secondary-color);
            font-size: 2rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .info-card {
            background-color: var(--primary-color);
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid var(--secondary-color);
            transition: transform 0.3s;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 255, 0, 0.2);
        }
        
        .info-card h3 {
            color: var(--secondary-color);
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .info-card p {
            color: #cccccc;
            font-size: 0.95rem;
        }
        
        .diferenciais {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: rgba(0, 255, 0, 0.1);
            border-radius: 10px;
            border-left: 4px solid var(--secondary-color);
        }
        
        .diferenciais h3 {
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }
        
        .diferenciais ul {
            color: #cccccc;
            padding-left: 1.5rem;
        }
        
        .diferenciais li {
            margin-bottom: 0.5rem;
        }
        
        /* Responsividade */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .about-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .site-info {
                padding: 1.5rem;
                margin: 0 auto 3rem;
            }
            
            .site-info h2 {
                font-size: 1.7rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Sobre <span class="highlight">Nós</span></h1>
            <p>Conheça a história, missão e valores por trás do EventosVibe</p>
        </div>
    </section>

    <!-- Seção Sobre -->
    <section class="about">
        <div class="about-content">
            <div class="about-text">
                <h2>Nossa História</h2>
                <p>Fundada em 2018, a EventosVibe nasceu da paixão por conectar pessoas através de experiências memoráveis. Tudo começou quando nossos fundadores perceberam a dificuldade que organizadores e participantes tinham em encontrar e divulgar eventos de qualidade.</p>
                <p>Desde então, crescemos para nos tornar a maior plataforma de eventos do Brasil, conectando milhões de pessoas a experiências únicas em todo o país.</p>
                <p>Nossa missão é simplificar a descoberta, organização e participação em eventos, criando uma comunidade vibrante de apaixonados por experiências.</p>
            </div>
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Nossa equipe">
            </div>
        </div>
    </section>

   

    <!-- Div com Informações do Site -->
    <div class="site-info">
        <h2>Sobre o <span class="highlight">EventosVibe</span></h2>
        <p>O EventosVibe é a principal plataforma brasileira para descoberta, organização e participação em eventos de todos os tipos. Desde nossa fundação em 2018, conectamos milhares de pessoas a experiências memoráveis em todo o país.</p>
        
        <div class="info-grid">
            <div class="info-card">
                <h3>Nossa Missão</h3>
                <p>Facilitar a conexão entre organizadores de eventos e participantes, criando uma comunidade vibrante em torno de experiências únicas e memoráveis.</p>
            </div>
            
            <div class="info-card">
                <h3>O Que Oferecemos</h3>
                <p>Uma plataforma completa para descobrir eventos, comprar ingressos, criar e promover eventos, além de ferramentas para gerenciar toda a experiência.</p>
            </div>
            
            <div class="info-card">
                <h3>Para Organizadores</h3>
                <p>Ferramentas poderosas para criar, promover e gerenciar eventos, com analytics detalhados e sistema de venda de ingressos integrado.</p>
            </div>
            
            <div class="info-card">
                <h3>Para Participantes</h3>
                <p>Descubra eventos personalizados baseados em seus interesses, com sistema de recomendações e avaliações da comunidade.</p>
            </div>
        </div>
        
        <div class="diferenciais">
            <h3>Nossos Diferenciais</h3>
            <ul>
                <li>Interface intuitiva e fácil de usar</li>
                <li>Sistema de recomendação inteligente</li>
                <li>Pagamento seguro e integrado</li>
                <li>Suporte dedicado para organizadores</li>
                <li>Comunidade ativa e engajada</li>
            </ul>
        </div>
    </div>

    <!-- Seção de Equipe -->
    <section class="team">
        <h2 class="section-title">Conheça Nossa <span>Equipe</span></h2>
        <div class="team-grid">
            <div class="team-member">
                <div class="member-photo">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Carlos Silva">
                </div>
                <h3>Carlos Silva</h3>
                <div class="role">CEO & Fundador</div>
                <p>Visionário por trás da EventosVibe, com mais de 10 anos de experiência no setor de eventos.</p>
            </div>
            <div class="team-member">
                <div class="member-photo">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Ana Costa">
                </div>
                <h3>Ana Costa</h3>
                <div class="role">Diretora de Operações</div>
                <p>Garante que cada evento na nossa plataforma ofereça uma experiência excepcional aos participantes.</p>
            </div>
            <div class="team-member">
                <div class="member-photo">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Ricardo Almeida">
                </div>
                <h3>Ricardo Almeida</h3>
                <div class="role">CTO</div>
                <p>Lidera nossa equipe de tecnologia para criar a melhor plataforma de eventos do mercado.</p>
            </div>
            <div class="team-member">
                <div class="member-photo">
                    <img src="https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Mariana Santos">
                </div>
                <h3>Mariana Santos</h3>
                <div class="role">Diretora de Marketing</div>
                <p>Conecta nossa marca com organizadores e participantes em todo o Brasil.</p>
            </div>
        </div>
    </section>

    <!-- Seção de Estatísticas -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-item">
                <h2>500+</h2>
                <p>Eventos Realizados</p>
            </div>
            <div class="stat-item">
                <h2>50K+</h2>
                <p>Participantes Satisfeitos</p>
            </div>
            <div class="stat-item">
                <h2>15+</h2>
                <p>Cidades Atendidas</p>
            </div>
            <div class="stat-item">
                <h2>98%</h2>
                <p>Avaliação Positiva</p>
            </div>
        </div>
    </section>
</body>
</html>
@endsection

@extends('layouts.nav')


@section('title', 'Seu Titulo')

@section('condent')

@yield('condent')


