<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    <link rel="stylesheet" href="{{ asset('/css/welcome.css') }}">
    <link rel="icon" href="{{ asset('/img/welcome-img/logo.webp')}}">
</head>
<body>
    <div class="conteiner-welcome">
        <header id="header-bienvenido">
            <div class="logo">
                <img src="{{ asset('/img/welcome-img/logo.webp') }}" alt="Logo">
            </div>
            <div class="social-media">
                <a href="https://www.facebook.com" rel="noopener">
                    <img src="{{ asset('/img/welcome-img/facebook.png') }}" alt="Facebook">
                </a>
                <a href="https://www.instagram.com" rel="noopener">
                    <img src="{{ asset('/img/welcome-img/instagran.png') }}" alt="Instagram">
                </a>
                <a href="https://www.twitter.com" rel="noopener">
                    <img src="{{ asset('/img/welcome-img/x.png') }}" alt="Twitter">
                </a>
            </div>
            <nav id="nav-bienvenido">
                <a class="button-register" href="{{ route('register') }}"><b>Regístrate</b></a>
                <a class="button-login" href="{{ route('login') }}"><b>Inicia sesión</b></a>
            </nav>
        </header>

        <div id="main-bienvenida">
            <div class="welcome-bienvenida">
                <div class="text-binvenda">
                    <h2 class="HCJ-bienvenido">¡Bienvenido a nuestro Gym!</h2>
                    <p class="p-bievenida">
                        En este sitio web, podrás descubrir todo lo que nuestro gimnasio tiene para ofrecerte. <br><br>
                        Nuestro sistema está diseñado para proporcionarte una experiencia de entrenamiento interactiva y efectiva,
                        ayudándote a desarrollar las habilidades necesarias para alcanzar tus objetivos de fitness y bienestar. <br><br>
                        Comienza tu viaje hoy y descubre todo lo que puedes lograr con nuestras herramientas y recursos de
                        entrenamiento. <br><br>
                        Regístrate para empezar o inicia sesión si ya tienes una cuenta.
                    </p><br>
                    <div class="btn-bienvenida">
                        <a class="button-register" href="{{ route('register') }}"><b>Regístrate</b></a>
                        <a class="button-login" href="{{ route('login') }}"><b>Inicia sesión</b></a>
                    </div>
                </div>
                <div class="image-bienvenida">
                    <img src="{{ asset('/img/welcome-img/main.png') }}" alt="Imagen de aprendizaje">
                </div>
            </div>

            <div class="complemento-welcome">
                <p class="text-welcome">
                    Prepárate para una de las mejores experiencias, practicando actividades que mejoren<br>
                    el bienestar de tu salud mental y física. Además, con distintas combinaciones que<br>
                    puedes encontrar en un solo lugar.
                </p>
            </div>

            <h3 class="titulo-1-welcome">Contamos con:</h3>
            <div class="principal-welcome">
                <div class="cards-container-welcome">
                    <div class="card-welcome">
                        <img src="{{ asset('/img/welcome-img/gym.png') }}" alt="Máquinas">
                        <div class="complement-welcome">
                            <h3 class='title-welcome'>Máquinas Modernas</h3>
                            <p class='tex-welcome'>Contamos con las últimas máquinas del mercado</p>
                        </div>
                    </div>
                    <div class="card-welcome">
                        <img src="{{ asset('/img/welcome-img/Imaga2.png') }}" alt="Crossfit">
                        <div class="complement-welcome">
                            <h3 class='title-welcome'>Crossfit</h3>
                            <p class='tex-welcome'>Contamos con áreas para fines de crossfit</p>
                        </div>
                    </div>
                    <div class="card-welcome">
                        <img src="{{ asset('/img/welcome-img/Image1.png') }}" alt="Áreas">
                        <div class="complement-welcome">
                            <h3 class='title-welcome'>Áreas de pesas</h3>
                            <p class='tex-welcome'>Contamos con distintas áreas para levantamiento de pesas</p>
                        </div>
                    </div>
                    <div class="card-welcome">
                        <img src="{{ asset('/img/welcome-img/Image7.png') }}" alt="Otras">
                        <div class="complement-welcome">
                            <h3 class='title-welcome'>Otras áreas</h3>
                            <p class='tex-welcome'>Tanto para hombres como mujeres</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="secundary-welcome">
                <div class="media-welcome">
                    <div class="img-welcome">
                        <div class="img1-welcome">
                            <img src="{{ asset('img/welcome-img/Image3.png') }}" alt="Yoga">
                        </div>
                        <div class="img2-welcome">
                            <img src="{{ asset('img/welcome-img/Image5.png') }}" alt="Masajes">
                        </div>
                        <div class="img3-welcome">
                            <img src="{{ asset('img/welcome-img/Image7.png') }}" alt="Otras">
                        </div>
                    </div>
                    <div class="parrafo-welcome">
                        <p class="texto-1-welcome">
                            Inspirado en lo mejor <br> de lo mejor
                        </p>
                    </div>
                </div>
            </div>

            <h3 class="titulo-1-welcome">Área de relajación:</h3>
            <div class="tercer-welcome">
                <div class="cards-container2-welcome">
                    <div class="card2-welcome">
                        <img src="{{ asset('/img/welcome-img/Image5.png') }}" alt="Masajes">
                        <div class="complement2-welcome">
                            <h3 class='title-welcome'>Sala de masajes</h3>
                            <p class='tex-welcome'>Área de masajes</p>
                        </div>
                    </div>
                    <div class="card2-welcome">
                        <img src="{{ asset('/img/welcome-img/Image4.png') }}" alt="Saunas">
                        <div class="complement2-welcome">
                            <h3 class='title-welcome'>Saunas</h3>
                            <p class='tex-welcome'>Áreas de saunas</p>
                        </div>
                    </div>
                    <div class="card2-welcome">
                        <img src="{{ asset('/img/welcome-img/Image3.png') }}" alt="Yoga">
                        <div class="complement2-welcome">
                            <h3 class='title-welcome'>Yoga</h3>
                            <p class='tex-welcome'>Área de yoga</p>
                        </div>
                    </div>
                    <div class="card2-welcome">
                        <img src="{{ asset('/img/welcome-img/Image6.png') }}" alt="Otras">
                        <div class="complement2-welcome">
                            <h3 class='title-welcome'>Otras áreas</h3>
                            <p class='tex-welcome'>Otras áreas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer id="footer-bienvenida">
            <nav class="footer-nav">
                <a href="#">Términos y Condiciones</a>
                <a href="#">Política de Privacidad</a>
            </nav>
            <div class="contacto-bienvenida">
                <p class="p-bienvenida">Gimnasio Universitario</p>
                <p class="p-bienvenida">Dirección: Calle 12, Vía San Mateo</p>
                <p class="p-bienvenida">Teléfono: 444-6957</p>
                <p class="p-bienvenida">Email: gimnasio@hotmail.com</p>
            </div>
        </footer>
        
    </div>
</body>
</html>
