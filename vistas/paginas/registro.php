<?php
// Cargar controladores
require_once "controladores/formularios.controlador.php";
?>

<section id="registro">
<h2>📝 Registro de Usuario</h2>

<div class="formulario">
<form method="post">
   <div class="fila">
       <input type="text" name="registroNombreCompleto" placeholder="Nombre completo" required>
       <input type="email" name="registroCorreo" placeholder="Correo electrónico" required>
   </div>

   <input type="text" name="registroUsuario" placeholder="Nombre de usuario" required>
   <input type="password" name="registroPassword" placeholder="Contraseña" required> 

   <select name="registroRol" required>
       <option value="">Seleccione un rol</option>
       <option value="empleado">Empleado</option>
       <option value="admin">Administrador</option>
   </select>

   <button type="submit" name="registrar">✅ Crear cuenta</button>
</form>
</div>

<?php
 if (isset($_POST['registrar'])) {
 
 $datos = array(
 "nombre" => $_POST["registroNombreCompleto"],
 "email" => $_POST["registroCorreo"],
 "usuario" => $_POST["registroUsuario"],
 "password" => $_POST["registroPassword"], 
 "rol" => $_POST["registroRol"]
 );
 
;
 } 
?>

<style>
#registro {
    background: rgba(255, 255, 255, 0.95);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    max-width: 600px;
    margin: 100px auto 60px auto;
    animation: fadeIn 0.6s ease-in-out;
    text-align: center;
  }

  #registro h2 {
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
  
  .formulario .fila {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
  }

  input, select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1em;
    margin-bottom: 15px;
  }

  button {
    background: linear-gradient(90deg, #007bff, #0033a0);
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
    background: linear-gradient(90deg, #0056d6, #002070);
    transform: scale(1.02);
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</section>