<?php
// Incluimos el controlador para procesar la petición
require_once "controladores/formularios.controlador.php";

if (isset($_POST["ingresar"])) {

    $datos = array(
        "usuario" => $_POST["ingresoUsuario"],
        "password" => $_POST["ingresoPassword"]
    );
    
    // LLAMADA AL MÉTODO ESTÁTICO ::
    ControladorFormularios::ctrIngreso($datos);
}
?>

<section id="login">
  <h2>🔑 Iniciar Sesión</h2>

  <div class="formulario">
    <form method="post">
      <input type="text" name="ingresoUsuario" placeholder="Usuario" required>
      <input type="password" name="ingresoPassword" placeholder="Contraseña" required>
      <button type="submit" name="ingresar">➡️ Entrar</button>
    </form>
  </div>

    <style>
  #login {
    background: rgba(255, 255, 255, 0.95);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    max-width: 450px;
    margin: 140px auto 60px auto;
    animation: fadeIn 0.6s ease-in-out;
    text-align: center;
  }

  #login h2 {
    color: #0033a0;
    margin-bottom: 25px;
    font-size: 2em;
  }

  .formulario form {
    background: #f7f9fc;
    padding: 25px;
    border-radius: 15px;
    box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
  }

  input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1em;
    margin-bottom: 15px;
  }

  button {
    background: linear-gradient(90deg, #0033a0, #0300acff);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
    width: 100%;
    font-size: 1em;
  }

  button:hover {
    background: linear-gradient(90deg, #002070, #004dcc);
    transform: scale(1.02);
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  </style>
</section>