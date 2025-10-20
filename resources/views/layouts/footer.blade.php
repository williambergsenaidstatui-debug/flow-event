
@yield('contend')



   
        <style>

    /* Reset básico */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background-color: #000;
    color: #fff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

a {
    text-decoration: none;
    color: inherit;
}

/* Container padrão */
.container {
    width: 90%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Footer */
footer {
    background-color: #0a0a0a;
    padding: 60px 0 30px;
    border-top: 1px solid #2cff05;
    margin-top: 5%;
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

.footer-column p {
    color: #ccc;
}

/* Social icons */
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
    color: #fff;
}

.social-icons a:hover {
    background-color: #2cff05;
    color: #000;
}

/* Responsivo */
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        text-align: center;
    }

    .social-icons {
        justify-content: center;
    }
}
    </style>


    @yield('content') <!-- CORRETO -->
<body
    <!-- Footer -->
    <footer style="margin-top: 5%">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <img src="logo-tt.png" alt="logo" style="width:120px" class="country-image">
                    <p>Sua plataforma completa para descobrir e participar dos melhores eventos.</p>
                    <div class="social-icons">
                        <a href="#"><i>f</i></a>
                        <a href="#"><i>t</i></a>
                        <a href="#"><i>ig</i></a>
                        <a href="#"><i>in</i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Links Rápidos</h3>
                    <ul>
                          <li><a href="{{ route('home') }}">Início</a></li>
                        <li><a href="#">Contato</a></li>
                        <li><a href="#">Sobre nós</a></li>
                          <li><a href="{{ route('pacotes') }}">pacotes</a></li>
                        <li><a href="#">Serviços</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contato</h3>
                    <ul>
                        <li>contato@flowevents.com</li>
                        <li>(15) 9999-9999</li>
                        <li>Av. Paulista, 1000</li>
                        <li>Tatuí - SP</li>
                    </ul>

    <!-- Botão Voltar ao Topo -->
<button id="backToTop" class="back-to-top">↑</button>

<style>
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 40px;
        height: 40px;
        background-color: #2cff05;
        color: #000;
        border: none;
        border-radius: 50%;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        display: none;
        justify-content: center;
        align-items: center;
        box-shadow: 0 5px 15px rgba(44, 255, 5, 0.3);
        transition: all 0.3s;
        z-index: 999;
    }

    .back-to-top.active {
        display: flex;
    }

    .back-to-top:hover {
        background-color: #25d904;
        transform: translateY(-3px);
    }
</style>

<script>
    // Botão Voltar ao Topo
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            backToTop.classList.add('active');
        } else {
            backToTop.classList.remove('active');
        }
    });

    backToTop.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>
                    
                </div>
            </div>
        </div>
    </footer>

</body>

