<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>guaracha pa las bbs</title>
<link rel="icon" href="vistas/img/rx2.png" />
<style>
body {
font-family: "Poppins", sans-serif;
margin: 0;
padding: 0;
background: linear-gradient(135deg, rgba(0,51,160,0.95), rgba(185, 64, 255, 0.9)),
url("https://images.unsplash.com/photo-1529070538774-1843cb3265df?auto=format&fit=crop&w=1920&q=80") no-repeat center center fixed;
background-size: cover;
min-height: 100vh;
color: #333;
}
.navbar {
position: fixed;
top: 0;
width: 100%;
background: #ff0000ab;
backdrop-filter: blur(10px);
color: white;
display: flex;
justify-content: center;
align-items: center;
padding: 15px 0;
box-shadow: 0 3px 12px rgba(0,0,0,0.3);
z-index: 1000;
}
.nav-container {
width: 90%;
max-width: 1100px;
display: flex;
align-items: center;
justify-content: space-between;
}
.logo {
height: 65px;
border-radius: 12px;
transition: transform 0.3s ease;
}
.logo:hover {
transform: scale(1.05);
}
nav ul {
list-style: none;
display: flex;
justify-content: center;
align-items: center;
gap: 40px;
margin: 0;
padding: 0;
}
nav ul li a {
color: white;
text-decoration: none;
font-weight: 600;
font-size: 1.05em;
position: relative;
transition: color 0.3s ease;
}
nav ul li a::after {
content: "";
position: absolute;
bottom: -6px;
left: 0;
width: 0%;
height: 3px;
background-color: #ffd700;
transition: width 0.3s ease;
}
nav ul li a:hover {
color: #ffd700;
}
nav ul li a:hover::after {
width: 100%;
}
.contenido {
margin-top: 130px;
padding: 40px 20px;
display: flex;
justify-content: center;
}
section {
background: rgba(255, 255, 255, 0.95);
padding: 40px;
border-radius: 20px;
box-shadow: 0 10px 25px rgba(0,0,0,0.15);
width: 100%;
max-width: 1100px;
}
footer {
text-align: center;
color: white;
background: rgba(0, 0, 0, 0.35);
padding: 25px;
margin-top: 60px;
font-size: 0.95em;
}
footer span {
color: #ffd700;
font-weight: bold;
}
@media (max-width: 768px) {
.nav-container {
flex-direction: column;
gap: 10px;
}
nav ul {
flex-direction: column;
gap: 15px;
}
}
.logout {
background: #ff4444;
padding: 8px 14px;
border-radius: 8px;
color: white;
font-weight: bold;
}
.logout:hover {
background: #cc0000;
}
</style>
</head>
<body>
<header class="navbar">
<div class="nav-container">
<img src="vistas/img/rx2.jpg" alt="rx2" class="logo" />
<nav>
<ul>
<li><a href="index.php?ruta=inicio">Inicio</a></li>
<?php if (isset($_SESSION["validarIngreso"]) && $_SESSION["validarIngreso"] === true): ?>
<li><a href="index.php?ruta=inventario">Inventario</a></li>
<li><a href="index.php?ruta=prestamo">Préstamos</a></li>
<li><a href="index.php?ruta=logout" class="logout">Cerrar Sesión (<?= $_SESSION["usuario"]; ?>)</a></li>
<?php else: ?>
<li><a href="index.php?ruta=registro">Registro</a></li>
<li><a href="index.php?ruta=ingreso">Ingreso</a></li>
<?php endif; ?>
</ul>
</nav>
</div>
</header>
<main class="contenido">
<?php
$rutas_permitidas = ['inicio', 'inventario', 'prestamo', 'registro', 'ingreso', 'logout', 'error404'];
if (isset($_GET["ruta"])) {
$ruta = $_GET["ruta"];
if (in_array($ruta, $rutas_permitidas)) {
$archivo = "vistas/paginas/".$ruta.".php";
if (file_exists($archivo)) {
include $archivo;
} else {
include "vistas/paginas/error404.php";
}
} else {
include "vistas/paginas/error404.php";
}
} else {
include "vistas/paginas/inicio.php";
}
?>
</main>
<footer>
<p>© 2025 <span>guaracha</span> - Todos los derechos reservados</p>
</footer>
</body>
</html>