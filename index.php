<?php
include("conexion.php");
include("guardar_visita.php");

// Obtener productos
$sql = "SELECT * FROM productos";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tienda Online</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>🛒 Nuestra Tienda</h1>

<div class="contenedor">

<?php while($row = $resultado->fetch_assoc()) { ?>

    <div class="producto">

        <?php 
        $rutaImagen = "imagenes/" . $row['imagen'];

        if(!empty($row['imagen']) && file_exists($rutaImagen)) {
        ?>
            <img src="<?php echo $rutaImagen; ?>" width="180">
        <?php } else { ?>
            <img src="imagenes/default.jpg" width="180">
        <?php } ?>

        <h3><?php echo $row['nombre']; ?></h3>
        <p><?php echo $row['descripcion']; ?></p>

        <?php if($row['en_oferta']) { ?>
            <p class="tachado">$<?php echo $row['precio']; ?></p>
            <p class="oferta">🔥 Oferta: $<?php echo $row['precio_oferta']; ?></p>
        <?php } else { ?>
            <p>$<?php echo $row['precio']; ?></p>
        <?php } ?>

    </div>

<?php } ?>

</div>

</body>
</html>
