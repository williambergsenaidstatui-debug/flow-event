
@extends('layouts.footer')


@section('title', 'Seu Titulo')

@section('contend')

@yield('contend')



<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Flow Events - Home</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
      overflow-x: hidden;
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
    
    .bg-primary {
      background-color: #2cff05;
      color: #000;
    }
    
    .border-primary {
      border-color: #2cff05;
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
    
    .logo {
      font-size: 28px;
      font-weight: 700;
      display: flex;
      align-items: center;
    }
    
    .logo img {
      width: 120px;
      height: auto;
    }
    
    .logo span {
      color: #2cff05;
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
      padding: 10px 20px;
      border-radius: 5px;
      font-weight: 600;
      transition: all 0.3s;
      border: 2px solid #2cff05;
    }
    
    .cta-button:hover {
      background-color: transparent;
      color: #2cff05;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(44, 255, 5, 0.3);
    }
    
    /* Hero Section */
    .hero {
      height: 100vh;
      background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                  url('https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
      background-size: cover;
      background-position: center;
      display: flex;
      align-items: center;
      text-align: center;
      padding-top: 80px;
      position: relative;
      overflow: hidden;
    }
    
    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.8) 100%);
    }
    
    .hero-content {
      max-width: 800px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
      animation: fadeInUp 1s ease-out;
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .hero h1 {
      font-size: 3.5rem;
      margin-bottom: 20px;
      line-height: 1.2;
      text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }
    
    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      color: #ccc;
    }
    
    /* Seção de Destaques */
    .section-title {
      text-align: center;
      margin: 80px 0 40px;
      font-size: 2.5rem;
      position: relative;
    }
    
    .section-title::after {
      content: '';
      display: block;
      width: 100px;
      height: 3px;
      background: #2cff05;
      margin: 15px auto;
      border-radius: 2px;
    }
    
    .events-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 30px;
      margin-bottom: 80px;
    }
    
    .event-card {
      background-color: #111;
      border-radius: 10px;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
      border: 1px solid #222;
      position: relative;
    }
    
    .event-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 20px rgba(44, 255, 5, 0.2);
      border-color: #2cff05;
    }
    
    .event-image {
      height: 200px;
      background-size: cover;
      background-position: center;
      transition: transform 0.5s;
    }
    
    .event-card:hover .event-image {
      transform: scale(1.05);
    }
    
    .event-info {
      padding: 20px;
    }
    
    .event-date {
      color: #2cff05;
      font-weight: 600;
      margin-bottom: 10px;
      display: flex;
      align-items: center;
    }
    
    .event-date i {
      margin-right: 8px;
    }
    
    .event-title {
      font-size: 1.3rem;
      margin-bottom: 10px;
    }
    
    .event-location {
      color: #aaa;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
    }
    
    .event-location i {
      margin-right: 8px;
    }
    
    .event-price {
      color: #2cff05;
      font-weight: 600;
      font-size: 1.1rem;
      margin-top: 10px;
    }
    
    /* Seção Sobre */
    .about {
      background-color: #111;
      padding: 80px 0;
      margin: 80px 0;
    }
    
    .about-content {
      display: flex;
      align-items: center;
      gap: 50px;
    }
    
    .about-text {
      flex: 1;
    }
    
    .about-text h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }
    
    .about-text p {
      margin-bottom: 20px;
      color: #ccc;
    }
    
    .about-image {
      flex: 1;
      height: 400px;
      background: url('https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
      background-size: cover;
      background-position: center;
      border-radius: 10px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
      transition: transform 0.5s;
    }
    
    .about-image:hover {
      transform: scale(1.02);
    }
    
    /* Newsletter */
    .newsletter {
      text-align: center;
      padding: 80px 0;
      background-color: #0a0a0a;
      position: relative;
    }
    
    .newsletter::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('https://images.unsplash.com/photo-1511795409834-ef04bbd61622?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
      background-size: cover;
      background-position: center;
      opacity: 0.1;
    }
    
    .newsletter-content {
      position: relative;
      z-index: 1;
    }
    
    .newsletter h2 {
      margin-bottom: 20px;
    }
    
    .newsletter p {
      max-width: 600px;
      margin: 0 auto 30px;
      color: #ccc;
    }
    
    .newsletter-form {
      display: flex;
      max-width: 500px;
      margin: 0 auto;
    }
    
    .newsletter-form input {
      flex: 1;
      padding: 15px;
      border: none;
      background-color: #222;
      color: #fff;
      border-radius: 5px 0 0 5px;
      outline: none;
      transition: all 0.3s;
    }
    
    .newsletter-form input:focus {
      background-color: #333;
      box-shadow: 0 0 0 2px #2cff05;
    }
    
    .newsletter-form button {
      padding: 0 25px;
      background-color: #2cff05;
      color: #000;
      border: none;
      border-radius: 0 5px 5px 0;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s;
    }
    
    .newsletter-form button:hover {
      background-color: #25d904;
    }
    
    /* Footer */
    footer {
      background-color: #0a0a0a;
      padding: 80px 0 30px;
      border-top: 1px solid #2cff05;
    }
    
    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
    }
    
    .footer-column h3 {
      margin-bottom: 20px;
      font-size: 1.2rem;
      position: relative;
      padding-bottom: 10px;
    }
    
    .footer-column h3::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      width: 40px;
      height: 2px;
      background: #2cff05;
    }
    
    .footer-column ul {
      list-style: none;
    }
    
    .footer-column ul li {
      margin-bottom: 10px;
    }
    
    .footer-column ul li a {
      color: #ccc;
      transition: color 0.3s;
      display: inline-block;
    }
    
    .footer-column ul li a:hover {
      color: #2cff05;
      transform: translateX(5px);
    }
    
    .social-icons {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }
    
    .social-icons a {
      display: inline-flex;
      width: 40px;
      height: 40px;
      background-color: #222;
      border-radius: 50%;
      align-items: center;
      justify-content: center;
      transition: all 0.3s;
    }
    
    .social-icons a:hover {
      background-color: #2cff05;
      color: #000;
      transform: translateY(-3px);
    }
    
    .copyright {
      text-align: center;
      padding-top: 30px;
      border-top: 1px solid #222;
      color: #666;
      font-size: 0.9rem;
    }
    
    /* Modal de Login */
    .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.8);
      z-index: 2000;
      justify-content: center;
      align-items: center;
      opacity: 0;
      transition: opacity 0.3s;
    }
    
    .modal.active {
      display: flex;
      opacity: 1;
    }
    
    .modal-content {
      background-color: #111;
      padding: 40px;
      border-radius: 10px;
      width: 90%;
      max-width: 400px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
      border: 1px solid #2cff05;
      transform: scale(0.9);
      transition: transform 0.3s;
    }
    
    .modal.active .modal-content {
      transform: scale(1);
    }
    
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }
    
    .modal-header h2 {
      color: #2cff05;
    }
    
    .close-modal {
      background: none;
      border: none;
      color: #fff;
      font-size: 24px;
      cursor: pointer;
      transition: color 0.3s;
    }
    
    .close-modal:hover {
      color: #2cff05;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 5px;
      color: #ccc;
    }
    
    .form-group input {
      width: 100%;
      padding: 12px;
      background-color: #222;
      border: 1px solid #333;
      border-radius: 5px;
      color: #fff;
      outline: none;
      transition: border-color 0.3s;
    }
    
    .form-group input:focus {
      border-color: #2cff05;
    }
    
    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      font-size: 0.9rem;
    }
    
    .remember-me {
      display: flex;
      align-items: center;
    }
    
    .remember-me input {
      margin-right: 5px;
    }
    
    .forgot-password {
      color: #2cff05;
    }
    
    .modal-footer {
      text-align: center;
      margin-top: 20px;
      color: #ccc;
    }
    
    .modal-footer a {
      color: #2cff05;
      font-weight: 600;
    }
    
    /* Botão de voltar ao topo */
    .back-to-top {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 50px;
      height: 50px;
      background-color: #2cff05;
      color: #000;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      cursor: pointer;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s;
      z-index: 1000;
    }
    
    .back-to-top.active {
      opacity: 1;
      visibility: visible;
    }
    
    .back-to-top:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(44, 255, 5, 0.4);
    }
    
    /* Responsividade */
    @media (max-width: 768px) {
      .header-container {
        flex-direction: column;
        padding: 15px 0;
      }
      
      nav ul {
        margin: 20px 0;
        flex-wrap: wrap;
        justify-content: center;
      }
      
      nav ul li {
        margin: 5px 10px;
      }
      
      .hero h1 {
        font-size: 2.5rem;
      }
      
      .about-content {
        flex-direction: column;
      }
      
      .about-image {
        width: 100%;
        margin-top: 30px;
      }
      
      .newsletter-form {
        flex-direction: column;
      }
      
      .newsletter-form input {
        border-radius: 5px;
        margin-bottom: 10px;
      }
      
      .newsletter-form button {
        border-radius: 5px;
        padding: 15px;
      }
      
      .modal-content {
        padding: 30px 20px;
      }
    }
    
    @media (max-width: 480px) {
      .hero h1 {
        font-size: 2rem;
      }
      
      .section-title {
        font-size: 2rem;
      }
      
      .events-grid {
        grid-template-columns: 1fr;
      }
    }


  </style>
</head>
<body>
  

  <!-- Hero Section -->
  <section class="hero">
    <div class="container hero-content">
      <h1>Viva experiências <span class="primary-color">únicas</span> com a Flow Events</h1>
      <p>Descubra os melhores eventos da sua cidade e garanta sua participação de forma rápida e segura.</p>
      <a href="#" class="cta-button">Explorar Eventos</a>
    </div>
  </section>

  <!-- Eventos em Destaque -->
  <section class="container">
    <h2 class="section-title">Eventos em <span class="primary-color">Destaque</span></h2>
    <div class="events-grid">
      <!-- Evento 1 -->
      <div class="event-card">
        <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1464375117522-1311d6a5b81f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');"></div>
        <div class="event-info">
          <div class="event-date"><i class="far fa-calendar-alt"></i> 15 DEZ • 20:00</div>
          <h3 class="event-title">Festival de Música Eletrônica</h3>
          <div class="event-location">
            <i class="fas fa-map-marker-alt"></i> Parque de Exposições
          </div>
          <div class="event-price">A partir de R$ 80,00</div>
        </div>
      </div>

      <!-- Evento 2 -->
      <div class="event-card">
        <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1540039155733-5bb30b53aa14?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');"></div>
        <div class="event-info">
          <div class="event-date"><i class="far fa-calendar-alt"></i> 20 DEZ • 19:30</div>
          <h3 class="event-title">Palestra: Inovação e Tecnologia</h3>
          <div class="event-location">
            <i class="fas fa-map-marker-alt"></i> Centro de Convenções
          </div>
          <div class="event-price">Gratuito</div>
        </div>
      </div>

      <!-- Evento 3 -->
      <div class="event-card">
        <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');"></div>
        <div class="event-info">
          <div class="event-date"><i class="far fa-calendar-alt"></i> 25 DEZ • 22:00</div>
          <h3 class="event-title">Noite de Stand-up Comedy</h3>
          <div class="event-location">
            <i class="fas fa-map-marker-alt"></i> Teatro Municipal
          </div>
          <div class="event-price">A partir de R$ 50,00</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Sobre a Flow Events -->
  <section class="about">
    <div class="container about-content">
      <div class="about-text">
        <h2>Sobre a <span class="primary-color">Flow Events</span></h2>
        <p>A Flow Events é a plataforma líder em descoberta e venda de ingressos para eventos. Conectamos pessoas a experiências memoráveis, oferecendo uma maneira fácil e segura de encontrar e participar dos melhores eventos da sua cidade.</p>
        <p>Nossa missão é simplificar o acesso à cultura e ao entretenimento, proporcionando uma experiência fluida desde a descoberta até a participação no evento.</p>
        <a href="#" class="cta-button">Saiba Mais</a>
      </div>
      <div class="about-image"></div>
    </div>
  </section>

  <!-- Newsletter -->
  <section class="newsletter">
    <div class="container newsletter-content">
      <h2>Fique por dentro das novidades</h2>
      <p>Inscreva-se em nossa newsletter e receba os melhores eventos em primeira mão</p>
      <form class="newsletter-form">
        <input type="email" placeholder="Seu melhor e-mail" required>
        <button type="submit">Inscrever-se</button>
      </form>
    </div>
  </section>


 
       

  <!-- Botão Voltar ao Topo -->
  <div class="back-to-top" id="backToTop">
    <i class="fas fa-chevron-up"></i>
  </div>

  <!-- Modal de Login -->
  <div class="modal" id="loginModal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Fazer Login</h2>
        <button class="close-modal">&times;</button>
      </div>
      <form id="loginForm">
        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" required>
        </div>
        <div class="form-group">
          <label for="password">Senha</label>
          <input type="password" id="password" required>
        </div>
        <div class="form-options">
          <div class="remember-me">
            <input type="checkbox" id="remember">
            <label for="remember">Lembrar-me</label>
          </div>
          <a href="#" class="forgot-password">Esqueci minha senha</a>
        </div>
        <button type="submit" class="cta-button" style="width: 100%;">Entrar</button>
      </form>
      <div class="modal-footer">
        <p>Não tem uma conta? <a href="#">Cadastre-se</a></p>
      </div>
    </div>
  </div>


</body>
@endsection
</html>


@extends('layouts.nav')


@section('title', 'Seu Titulo')

@section('content')

@yield('content')
