<?php
// 1. Incluimos el controlador
require_once "controladores/inventario.controlador.php";

// 2. Ejecutar la lógica CRUD (Crear, Actualizar, Eliminar)
ControladorInventario::ctrManejarCRUD(); 

// 3. Obtener el producto si estamos en modo edición
$modoEdicion = false;
$productoEditar = null;

if (isset($_GET["editar"])) {
    $modoEdicion = true;
    $idEditar = $_GET["editar"];
    $productoEditar = ControladorInventario::ctrMostrarPorId($idEditar);
}
?>

<section id="inventario">
  <h2>📦 Gestión de Inventario</h2>

    <div class="formulario <?php echo $modoEdicion ? 'modo-edicion' : ''; ?>">
    <form method="post">
      <input type="hidden" name="id" value="<?php echo $productoEditar['id'] ?? ''; ?>">

      <div class="fila">
        <input type="text" name="nombre" placeholder="Nombre del producto" 
               value="<?php echo $productoEditar['nombre'] ?? ''; ?>" required>

        <input type="text" name="categoria" placeholder="Categoría"
               value="<?php echo $productoEditar['categoria'] ?? ''; ?>" required>
      </div>

      <textarea name="descripcion" placeholder="Descripción del producto"><?php echo $productoEditar['descripcion'] ?? ''; ?></textarea>

      <div class="fila">
        <input type="number" name="cantidad" placeholder="Cantidad" min="0"
               value="<?php echo $productoEditar['cantidad'] ?? ''; ?>" required>

        <input type="number" name="precio" step="0.01" placeholder="Precio ($)"
               value="<?php echo $productoEditar['precio'] ?? ''; ?>" required>
      </div>
            <button type="submit" name="crud" value="<?php echo $modoEdicion ? 'actualizar' : 'agregar'; ?>">
        <?php echo $modoEdicion ? '💾 Actualizar producto' : '➕ Agregar al inventario'; ?>
      </button>
    </form>

    <?php if ($modoEdicion): ?>
      <p style="text-align:center; color:#555; font-weight:bold; margin-top:10px;">✏️ Modo edición activado</p>
    <?php endif; ?>
  </div>

  <?php
  // 4. MOSTRAR INVENTARIO
  $inventario = ControladorInventario::ctrMostrarInventario();

  if ($inventario) {
      echo '<table class="tabla-inventario">
              <thead>
                  <tr>
                      <th>ID</th>
                      <th>Nombre</th>
                      <th>Categoría</th>
                      <th>Descripción</th>
                      <th>Cantidad</th>
                      <th>Precio</th>
                      <th>Acciones</th>
                  </tr>
              </thead>
              <tbody>';

      foreach ($inventario as $item) {
          echo '<tr>
                  <td>' . $item["id"] . '</td>
                  <td>' . $item["nombre"] . '</td>
                  <td>' . $item["categoria"] . '</td>
                  <td>' . (strlen($item["descripcion"]) > 50 ? substr($item["descripcion"], 0, 50) . '...' : $item["descripcion"]) . '</td>
                  <td>' . $item["cantidad"] . '</td>
                  <td>$' . number_format($item["precio"], 2) . '</td>
                  <td>
                      <a class="btn-edit" href="index.php?ruta=inventario&editar=' . $item["id"] . '">✏️</a>
                      <a class="btn-delete" href="index.php?ruta=inventario&eliminar=' . $item["id"] . '" onclick="return confirm(\'¿Eliminar este producto?\')">🗑️</a>
                  </td>
              </tr>';
      }

      echo '</tbody></table>';
  } else {
      echo '<p class="vacio">🕳️ No hay productos registrados todavía.</p>';
  }
  ?>

    <style>
  /* ------------------------ */
  /* ESTILO INVENTARIO        */
  /* ------------------------ */
  #inventario {
    background: rgba(255, 255, 255, 0.95);
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    max-width: 1200px;
    margin: 140px auto 60px auto;
    animation: fadeIn 0.6s ease-in-out;
  }

  #inventario h2 {
    color: #0033a0;
    margin-bottom: 20px;
    font-size: 2em;
    text-align: center;
  }

  .formulario form {
    background: #f7f9fc;
    padding: 25px;
    border-radius: 15px;
    box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
    margin-bottom: 40px;
  }

  .formulario.modo-edicion form {
    background: #fff3cd;
    border: 2px solid #ffeeba;
  }

  .formulario .fila {
    display: flex;
    gap: 20px;
    margin-bottom: 15px;
  }

  input, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1em;
  }

  textarea {
    resize: vertical;
    min-height: 80px;
  }

  button {
    background: linear-gradient(90deg, #0033a0, #0066ff);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
    width: 100%;
  }

  button:hover {
    background: linear-gradient(90deg, #002070, #004dcc);
    transform: scale(1.02);
  }

  .tabla-inventario {
    width: 100%;
    border-collapse: collapse;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
  }

  .tabla-inventario th {
    background: #0033a0;
    color: white;
    padding: 12px;
  }

  .tabla-inventario td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    background: #fff;
  }

  .tabla-inventario tr:hover td {
    background: #eef3ff;
  }

  .btn-edit, .btn-delete {
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 8px;
    font-weight: bold;
    transition: 0.3s;
  }

  .btn-edit {
    background: #ffcc00;
    color: #333;
  }

  .btn-edit:hover {
    background: #ffdb4d;
  }

  .btn-delete {
    background: #e63946;
    color: white;
  }

  .btn-delete:hover {
    background: #ff4d4d;
   }

  .vacio {
    text-align: center;
    color: #777;
    margin-top: 30px;
    font-size: 1.1em;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
  }
  </style>
</section>