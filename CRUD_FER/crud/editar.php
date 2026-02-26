<link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<nav>
<a href="index.php">Inicio</a>
</nav>

<div class="container">
<?php
if(isset($_GET['id'])) {

    require __DIR__ . '/includes/database.php';
    $id = $_GET['id'];

    $sql = "SELECT * FROM usuarios WHERE id='$id';";
    $resultado = mysqli_query($db, $sql);
    $usuario = mysqli_fetch_assoc($resultado);
}
?>

<form method="POST">

    <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

    <input name="nombre" value="<?php echo $usuario['nombre']; ?>">
    <input name="apellido" value="<?php echo $usuario['apellido']; ?>">
    <input name="email" value="<?php echo $usuario['email']; ?>">
    <input name="telefono" value="<?php echo $usuario['telefono']; ?>">
    <input name="direccion" value="<?php echo $usuario['direccion']; ?>">
    <input name="ciudad" value="<?php echo $usuario['ciudad']; ?>">
    <input name="pais" value="<?php echo $usuario['pais']; ?>">
    <input type="date" name="fecha" value="<?php echo $usuario['fecha_nacimiento']; ?>">

    <select name="genero">
        <option <?php if($usuario['genero']=="Masculino") echo "selected"; ?>>Masculino</option>
        <option <?php if($usuario['genero']=="Femenino") echo "selected"; ?>>Femenino</option>
    </select>

    <button>Actualizar</button>

</form>

</div>

</body>
</html>