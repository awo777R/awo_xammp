<?php
session_start();

// Destruye toda la sesión
session_unset();
session_destroy();

// Redirige al login con un mensaje
echo "<script>
    alert('👋 Has cerrado sesión correctamente.');
    window.location = 'index.php?ruta=ingreso';
</script>";
exit();
?>