<?php
    require __DIR__ . '/includes/funciones.php';
    if ($_POST) {
        insertar_usuario($_POST);
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Agregar Usuario</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body>
    <nav>
        <a href="index.php">Inicio</a>
    </nav>
    <div class="container">
        <form method="POST" id=formUsuario>
            <input name="nombre" placeholder="Nombre" required>
            <input name="apellido" placeholder="Apellido" required>
            <input name="email" placeholder="Email" required>
            <input name="telefono" placeholder="Teléfono">
            <input name="direccion" placeholder="Dirección">
            <input name="ciudad" placeholder="Ciudad">
            <input name="pais" placeholder="País">
            <input type="date" name="fecha">
            <select name="genero">
                <option>Masculino</option>
                <option>Femenino</option>
            </select>
            <button>Guardar</button>
        </form>
        <script>
document.getElementById("formUsuario").addEventListener("submit", function(e){

    let nombre = document.getElementById("nombre").value.trim();
    let email = document.getElementById("email").value.trim();
    let telefono = document.getElementById("telefono").value.trim();

    if(nombre === ""){
        alert("El nombre es obligatorio");
        e.preventDefault();
        return;
    }

    if(email === ""){
        alert("El correo es obligatorio");
        e.preventDefault();
        return;
    }

    // Validar formato de correo
    let regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(!regexEmail.test(email)){
        alert("El correo no es válido");
        e.preventDefault();
        return;
    }

    if(telefono.length < 10){
        alert("El teléfono debe tener al menos 10 números");
        e.preventDefault();
        return;
    }

});
</script>
    </div>
</body>

</html>