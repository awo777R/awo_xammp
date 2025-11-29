<?php
// =========================
// Cargar controladores
// =========================
require_once "controladores/inventario.controlador.php";
require_once "controladores/prestamo.controlador.php";

// =========================
// Traer inventario para el select
// =========================
$productos = ControladorInventario::ctrMostrarInventario();

// =========================
// Registrar préstamo
// =========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_prestamo'])) {
    $datos = [
        'id_producto' => $_POST['id_producto'],
        'cantidad_prestada' => $_POST['cantidad_prestada'],
        'responsable' => $_POST['responsable']
    ];
    $resultado = ControladorPrestamo::ctrRegistrarPrestamo($datos);
    
    // TRADUCCIÓN DE RESPUESTAS DEL CONTROLADOR/MODELO
    if ($resultado === 'ok') {
        $mensaje_alerta = '✅ Préstamo registrado correctamente. Inventario actualizado.';
        $tipo_alerta = 'success';
    } elseif ($resultado === 'cantidad_insuficiente') {
        $mensaje_alerta = '❌ Error: La cantidad solicitada supera el stock disponible.';
        $tipo_alerta = 'error';
    } elseif ($resultado === 'producto_no_existe') {
        $mensaje_alerta = '❌ Error: El producto seleccionado no existe.';
        $tipo_alerta = 'error';
    } else {
        $mensaje_alerta = '❌ Error al registrar el préstamo.';
        $tipo_alerta = 'error';
    }
}
?>

<style>
    body {
        font-family: "Poppins", sans-serif;
        background: #f2f6fc;
        margin: 0;
        padding: 0;
    }

    /* ---------- CARD PRINCIPAL ---------- */
    .card {
        background: white;
        padding: 40px 50px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 550px;
        transition: transform 0.2s ease;
    }
    .card:hover {
        transform: translateY(-5px);
    }

    .card h2 {
        margin: 0;
        font-size: 1.8em;
        color: #0044cc;
        font-weight: 700;
    }

    /* ---------- FORMULARIO ---------- */
    .input-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .input-group label {
        font-weight: 600;
        color: #333;
    }

    select, input {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 15px;
        outline: none;
        transition: all 0.3s ease;
    }

    select:focus, input:focus {
        border-color: #0044cc;
        box-shadow: 0 0 5px rgba(106, 34, 155, 1);
    }

    .btn {
        background: linear-gradient(90deg,#0044cc,#007bff);
        color: white;
        border: none;
        padding: 14px;
        width: 100%;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn:hover {
        background: linear-gradient(90deg,#0033a0,#0056d6);
        transform: scale(1.02);
    }

    /* ---------- TABLA ---------- */
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    thead tr {
        background: #0033a0;
        color: white;
        text-align: left;
    }

    td, th {
        padding: 12px 15px;
        font-size: 15px;
    }

    tbody tr {
        border-bottom: 1px solid #ddd;
        transition: background 0.3s;
    }

    tbody tr:hover {
        background: #f4f7ff;
    }

 
    section {
        padding: 30px;
    }

    .section-title {
        color: #0033a0;
        font-weight: 700;
        border-left: 6px solid #000f91ff;
        padding-left: 10px;
        margin-bottom: 20px;
        font-size: 1.6em;
    }

    
    @media (max-width: 768px) {
        .card {
            padding: 30px;
            width: 90%;
        }

        table, thead, tbody, th, td, tr {
            display: block;
        }

        thead {
            display: none;
        }

        tbody tr {
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 10px;
        }

        td {
            padding: 8px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }

        td::before {
            content: attr(data-label);
            font-weight: bold;
            color: #0033a0;
        }
    }

    
    .alert {
        text-align: center;
        font-weight: 600;
        margin-bottom: 15px;
        border-radius: 10px;
        padding: 10px;
    }

    .alert.success {
        background: #e0f8e0;
        color: #2e8b57;
        border: 1px solid #b2e0b2;
    }

    .alert.error {
        background: #ffe0e0;
        color: #c00;
        border: 1px solid #f5b2b2;
    }
</style>


<section style="display:flex; justify-content:center; align-items:center; min-height:80vh;">
    <div class="card">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:25px;">
            <img src='rx2.jpg' alt='rx2' width='45'>
            <h2>Registrar Préstamo</h2>
        </div>

        <?php if (isset($mensaje_alerta)): ?>
            <p class="alert <?= $tipo_alerta ?>">
                <?= $mensaje_alerta ?>
            </p>
        <?php endif; ?>

        <form method="POST" style="display:flex; flex-direction:column; gap:20px;">
            
            <div class="input-group">
                <label>Producto</label>
                <select name="id_producto" required>
                    <option value="">Selecciona un producto</option>
                    <?php foreach ($productos as $producto): ?>
                        <option value="<?= $producto['id'] ?>">
                            <?= $producto['nombre'] ?> (Disponible: <?= $producto['cantidad'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="input-group">
                <label>Cantidad a prestar</label>
                <input type="number" name="cantidad_prestada" min="1" required>
            </div>

            <div class="input-group">
                <label>Responsable</label>
                <input type="text" name="responsable" placeholder="Nombre del responsable" required>
            </div>

            <button type="submit" name="registrar_prestamo" class="btn">✅ Registrar Préstamo</button>
        </form>
    </div>
</section>


<section style="max-width:1000px; margin:50px auto;">
    <h2 class="section-title">Préstamos Registrados</h2>

    <?php
    $prestamos = ControladorPrestamo::ctrMostrarPrestamos();
    if (!empty($prestamos)):
    ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Responsable</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prestamos as $p): ?>
                <tr>
                    <td data-label="ID"><?= $p['id'] ?></td>
                    <td data-label="Producto"><?= $p['producto'] ?></td>
                    <td data-label="Cantidad"><?= $p['cantidad_prestada'] ?></td>
                    <td data-label="Responsable"><?= $p['responsable'] ?></td>
                    <td data-label="Fecha"><?= $p['fecha_prestamo'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="text-align:center; margin-top:20px; font-weight:500;">No hay préstamos registrados.</p>
    <?php endif; ?>
</section>