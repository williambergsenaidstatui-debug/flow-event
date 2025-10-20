@extends('layouts.footer')


@section('title', 'Seu Titulo')

@section('contend')

@yield('contend')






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
        background-color: rgba(0, 0, 0, 0.9);
        position: fixed;
        width: 100%;
        z-index: 1000;
        border-bottom: 1px solid #2cff05;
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
    }
   
    nav ul li a {
        font-weight: 500;
        transition: color 0.3s;
    }
   
    nav ul li a:hover {
        color: #2cff05;
    }
   
    .cta-button {
        background-color: #2cff05;
        color: #000;
        padding: 10px 20px;
        border-radius: 5px;
        font-weight: 900;
        transition: all 0.3s;
    }
   
    .cta-button:hover {
        background-color: #25d904;
        transform: translateY(-2px);
    }
   
    /* Hero Section */
    .hero {
        height: 100vh;
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
        url('https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        text-align: center;
        padding-top: 80px;
    }
   
    .hero-content {
        max-width: 800px;
        margin: 0 auto;
    }
   
    .hero h1 {
        font-size: 3.5rem;
        margin-bottom: 20px;
        line-height: 1.2;
    }
   
    .hero p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        color: #ccc;
    }
   
    /* Seção de Destaques */
    .section-title {
        text-align: center;
        margin: 60px 0 40px;
        font-size: 2.5rem;
    }
   
    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }
   
    .event-card {
        background-color: #111;
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid #222;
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
    }
   
    .event-info {
        padding: 20px;
    }
   
    .event-date {
        color: #2cff05;
        font-weight: 600;
        margin-bottom: 10px;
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
        margin-right: 5px;
    }
   
    /* Seção Sobre */
    .about {
        background-color: #111;
        padding: 80px 0;
        margin: 60px 0;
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
    }
   
    /* Newsletter */
    .newsletter {
        text-align: center;
        padding: 60px 0;
        background-color: #0a0a0a;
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
        padding: 60px 0 30px;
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
    }
   
    .footer-column ul li a:hover {
        color: #2cff05;
    }
   
    .social-icons {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }
   
    .social-icons a {
        display: inline-block;
        width: 40px;
        height: 40px;
        background-color: #222;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.3s;
    }
   
    .social-icons a:hover {
        background-color: #2cff05;
        color: #000;
    }
   
    .copyright {
        text-align: center;
        padding-top: 30px;
        border-top: 1px solid #222;
        color: #666;
        font-size: 0.9rem;
    }

    /* Estilos da Modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.8);
        backdrop-filter: blur(5px);
        animation: fadeIn 0.3s ease-in-out;
    }

    .modal-content {
        background-color: #111;
        margin: 5% auto;
        padding: 0;
        border-radius: 15px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 10px 30px rgba(44, 255, 5, 0.3);
        border: 1px solid #2cff05;
        position: relative;
        animation: slideIn 0.3s ease-out;
        overflow: hidden;
    }

    .modal-content .event-image {
        height: 200px;
        background-size: cover;
        background-position: center;
        border-radius: 15px 15px 0 0;
    }

    .modal-content h3 {
        font-size: 1.5rem;
        margin: 20px 20px 10px;
        color: #fff;
    }

    .modal-content .event-date {
        color: #2cff05;
        font-weight: 600;
        margin: 0 20px 10px;
        font-size: 1rem;
    }

    .modal-content .event-location {
        color: #aaa;
        margin: 0 20px 20px;
        display: flex;
        align-items: center;
        font-size: 0.9rem;
    }

    .modal-content p {
        margin: 0 20px 20px;
        color: #ccc;
        line-height: 1.6;
        font-size: 0.95rem;
    }

    .modal-content .cta-button {
        margin: 0 20px 20px;
        width: calc(100% - 40px);
        text-align: center;
        display: block;
    }

    .close {
        position: absolute;
        right: 15px;
        top: 15px;
        color: #fff;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        width: 30px;
        height: 30px;
        background: rgba(0, 0, 0, 0.7);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1001;
        transition: all 0.3s ease;
        border: 1px solid #2cff05;
    }

    .close:hover {
        background: #2cff05;
        color: #000;
        transform: rotate(90deg);
    }

    /* Animações */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes slideIn {
        from { 
            opacity: 0;
            transform: translateY(-50px) scale(0.9);
        }
        to { 
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
   
    /* Responsividade */
    @media (max-width: 768px) {
        .header-container {
            flex-direction: column;
            padding: 15px 0;
        }
       
        nav ul {
            margin: 20px 0;
        }
       
        nav ul li {
            margin: 0 10px;
        }
       
        .hero h1 {
            font-size: 2.5rem;
        }
       
        .about-content {
            flex-direction: column;
        }
       
        .about-image {
            width: 100%;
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

        /* Responsividade para Modal */
        .modal-content {
            margin: 10% auto;
            width: 95%;
        }
        
        .modal-content .event-image {
            height: 150px;
        }
        
        .modal-content h3 {
            font-size: 1.3rem;
            margin: 15px 15px 8px;
        }
        
        .modal-content .event-date,
        .modal-content .event-location,
        .modal-content p {
            margin-left: 15px;
            margin-right: 15px;
        }
        
        .modal-content .cta-button {
            margin: 0 15px 15px;
            width: calc(100% - 30px);
        }
        
        .close {
            right: 10px;
            top: 10px;
            width: 25px;
            height: 25px;
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .modal-content {
            margin: 5% auto;
            width: 98%;
        }
        
        .modal-content .event-image {
            height: 120px;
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
            <a href="#" class="cta-button">Explorar e showa Eventos</a>
        </div>
    </section>



    
<div class="main-content">
            <!-- FORMULÁRIO DE RESERVA -->
          <div class="form-section">
        <div class="form-container">
            <form method="POST" action="{{ route('salvar_Reserva') }}">
                @csrf
  <!-- Eventos em Destaque -->
<section class="container">
    <h2 class="section-title">Eventos em <span class="primary-color">Destaque</span></h2>
    <div class="events-grid">
        @foreach ($shows as $show)
        <div class="event-card">
            @if($show->nomeimg)
                <div class="event-image" style="background-image: url('{{ asset( $show->nomeimg) }}');"></div>
            @else
                <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1464375117522-1311d6a5b81f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');"></div>
            @endif
            <div class="event-info">
                @php
                    $dataFormatada = \Carbon\Carbon::parse($show->data)->format('d') . ' ' . 
                                   \Carbon\Carbon::parse($show->data)->locale('pt_BR')->monthName . ' • ' . 
                                   \Carbon\Carbon::parse($show->horario)->format('H:i');
                @endphp
                <div class="event-date">{{ $dataFormatada }}</div>
                <h3 class="event-title">{{ $show->evento }}</h3>
                <div class="event-location">
                    <i>📍</i> {{ $show->local }}
                </div>
                <!-- Botão para abrir o modal -->
                <button class="cta-button show-details-btn" 
                        data-show-id="{{ $show->id }}"
                        style="margin-top: 15px; width: 100%;">
                    Ver Detalhes
                </button>
            </div>
        </div>

        <!-- Modal para cada show -->
        <div id="modal-{{ $show->id }}" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                @if($show->nomeimg)
                    <div class="event-image" style="background-image: url('{{  'http://127.0.0.1:8000/'.$show->nomeimg }}');"></div>
                @else
                    <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1464375117522-1311d6a5b81f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');"></div>
                @endif
                <h3>{{ $show->evento }}</h3>
                @php
                    $dataModal = \Carbon\Carbon::parse($show->data)->format('d/m/Y') . ' • ' . 
                               \Carbon\Carbon::parse($show->horario)->format('H:i');
                @endphp
                <div class="event-date">{{ $dataModal }}</div>
                <div class="event-location" style="margin-bottom: 15px;">
                    <i>📍</i> {{ $show->local }}
                </div>
                
                @if($show->endereco)
                <p><strong>Endereço:</strong> {{ $show->endereco }}</p>
                @endif
                
                <p>Um evento incrível com as melhores atrações. Não perca essa experiência única!</p>

                <!-- Seção Localização do Evento -->
                <section class="location">
                    <div class="container">
                        <h2 class="section-title">Local do <span class="primary-color">Evento</span></h2>
                        <div class="location-content">
                            <div class="location-info">
                                <h3>{{ $show->evento }}</h3>
                                <div class="address">
                                    <p><strong>Local:</strong> {{ $show->local }}</p>
                                    @if($show->endereco)
                                    <p><strong>Endereço:</strong> {{ $show->endereco }}</p>
                                    @endif
                                </div>
                                <div class="contact-info">
                                    <p><strong>Data:</strong> {{ \Carbon\Carbon::parse($show->data)->format('d/m/Y') }}</p>
                                    <p><strong>Horário:</strong> {{ \Carbon\Carbon::parse($show->horario)->format('H:i') }}</p>
                                </div>
                                <div class="business-hours">
                                    <h4>Informações</h4>
                                    <p>🎵 Evento musical</p>
                                    <p>📍 {{ $show->local }}</p>
                                    @if($show->entrada)
                                    <p>🎫 Entrada: R$ {{ number_format($show->entrada, 2, ',', '.') }}</p>
                                    <p><strong>Evento:</strong> Pago</p>
                                    @else
                                    <p><strong>Evento:</strong> Gratuito</p>
                                    @endif
                                </div>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($show->local . ' ' . $show->endereco) }}" 
                                   target="_blank" 
                                   class="cta-button" 
                                   style="margin-top: 20px; display: inline-block;">
                                    Abrir no Google Maps
                                </a>
                            </div>
                            <div class="map-container">
                                <iframe 
                                    src="https://www.openstreetmap.org/export/embed.html?bbox=-46.7070%2C-23.7060%2C-46.6870%2C-23.6960&amp;layer=mapnik&amp;marker=-23.7010,-46.6970" 
                                    width="100%" 
                                    height="400" 
                                    style="border: none; border-radius: 10px;"
                                    allowfullscreen 
                                    loading="lazy">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </section>

                <a style="margin-top: 30px" class="cta-button" href="/reserva">Reservar</a>
            </div>
        </div>
        @endforeach
    </div>
</section>

<script>
// JavaScript para controlar os modais
document.addEventListener('DOMContentLoaded', function() {
    // Adiciona evento de clique para todos os botões "Ver Detalhes"
    document.querySelectorAll('.show-details-btn').forEach(button => {
        button.addEventListener('click', function() {
            const showId = this.getAttribute('data-show-id');
            const modal = document.getElementById('modal-' + showId);
            if (modal) {
                modal.style.display = 'block';
            }
        });
    });

    // Adiciona evento de clique para todos os botões de fechar
    document.querySelectorAll('.modal .close').forEach(closeBtn => {
        closeBtn.addEventListener('click', function() {
            this.closest('.modal').style.display = 'none';
        });
    });

    // Fecha o modal quando clicar fora dele
    window.addEventListener('click', function(event) {
        document.querySelectorAll('.modal').forEach(modal => {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    });
});
</script>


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
  


    @extends('layouts.modals')


@push('scripts')

   <script>
document.addEventListener("DOMContentLoaded", function () {
    // Configuração para os 3 modais
    const modals = [
        { btnId: 'myBtn', modalId: 'myModal' },
        { btnId: 'myBtn2', modalId: 'myModal2' },
        { btnId: 'myBtn3', modalId: 'myModal3' }
    ];

    // Configura cada modal
    modals.forEach(config => {
        const btn = document.getElementById(config.btnId);
        const modal = document.getElementById(config.modalId);
        const span = modal.getElementsByClassName('close')[0];

        // Abre o modal quando clica no botão
        btn.onclick = function () {
            modal.style.display = "block";
        }

        // Fecha o modal quando clica no X
        span.onclick = function () {
            modal.style.display = "none";
        }
    });

    // Fecha o modal quando clica fora dele (funciona para todos)
    window.onclick = function (event) {
        modals.forEach(config => {
            const modal = document.getElementById(config.modalId);
            if (event.target == modal) {
                modal.style.display = "none";
            }
        });
    }
});

</script>
@endpush


            
</body>
@endsection
</html>




@extends('layouts.nav')


@section('title', 'Seu Titulo')

@section('condent')

@yield('condent')




   