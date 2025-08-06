<div id="container-narbar">
    <header>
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
        <nav id="menuprincipal">
            <div>
                <a href="{{url('/index')}}"><b>Inicio</b></a>
                <a href="{{url('/clases')}}"><b>Clases</b></a>
                <a href="{{url('/membresia')}}"><b>Membresía</b></a>
            </div>
            <div class="sidebar-icon" onclick="toggleSidebar()"><b>☰</b></div>
        </nav>
    </header>

    <div id="sidebar" class="sidebar">
        <div class="close-btn" onclick="toggleSidebar()">×</div>
        <div class="user-info">
            @auth
                <p>{{ Auth::user()->name }} {{ Auth::user()->lastname }}</p>
            @else
                <p>Invitado</p>
            @endauth
        </div>
        <hr>
        @auth
            <a href="">Perfil</a>
            <hr>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-link-none">Log Out</button>
            </form>
        @else
            <a href="{{ route('login') }}">Iniciar sesión</a>
        @endauth
    </div>
    <style>
        header {
    background-color: #252424;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px;
    flex-wrap: wrap;
}
header .logo img {
    height: 90px;
    border-radius: 50%;
    cursor: pointer;
}
header .social-media {
    display: flex;
    align-items: center;
}
header .social-media a img {
    height: 35px;
    margin: 0 20px;
    border-radius: 10%;
}
.social-media img:hover{
    transform: scale(1.15);
    filter: drop-shadow(1px 1px 2px #ccc);
}
#menuprincipal {
    display: flex;
    align-items: center;
    font-size: 18px;
}
#menuprincipal a {
    margin: 0 25px;
    text-decoration: none;
    color: white;
}
#menuprincipal a:hover{
    text-shadow: rgb(240, 69, 86) 1.5px 1.5px;
}
header .sidebar-icon {
    cursor: pointer;
    color: white;
    margin-left: 10px;
}
.sidebar {
    display: none; /* Oculto por defecto */
    background-color: #292727d0;
    position: fixed;
    top: 0;
    right: 0;
    height: 30vh;
    width: 250px;
    box-shadow: -2px 0 5px rgba(0,0,0,0.5);
    padding: 20px;
    overflow-y: auto;
    z-index: 1000;
    border-radius: 10px;
    transition: transform 0.3s ease;
}
.sidebar.active {
    display: block;
    transform: translateX(0); 
}
.sidebar:not(.active) {
    transform: translateX(100%);
}
.sidebar .close-btn {
    font-size: 30px;
    cursor: pointer;
    color: white;
    text-align: right;
}
.sidebar .close-btn:hover{
    text-shadow: rgb(240, 69, 86) 1.5px 1.5px;
}
hr {
    border: 0;
    height: 1px;
    background-color: rgb(16, 207, 16);
    margin: 10px 0;
    font-weight: 600;
    text-shadow: 1px 1px #fff;
}
.sidebar .user-info {
    margin-bottom: 20px;
}
.sidebar .user-info p {
    color: white;;
    margin: 5px 0;
    font-size: 1.2em;
    font-weight: 600;
    text-shadow: 1px 1px black;
}
.sidebar a {
    display: block;
    margin: 20px 0;
    text-decoration: none;
    color: white;
    font-size: 1.2em;
    font-weight: 600;
    text-shadow: 1px 1px black;
}
.sidebar a:hover{
    text-shadow: rgb(240, 69, 86) 1.5px 1.5px;
}
.btn-link-none {
    background: none;
    border: none;
    color: white;
    font-size: 16px;
    cursor: pointer;
    padding: 0;
    margin: 0;
    text-align: left;
}
.btn-link-none:hover{
    text-shadow: rgb(240, 69, 86) 1.5px 1.5px;
}
    </style>
    <script>
        function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('active');
        }
    </script>
</div>