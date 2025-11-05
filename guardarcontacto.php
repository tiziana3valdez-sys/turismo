<?php
include("conexion.php");

$nombre = $_POST['NombreCompleto'];
$mail = $_POST['Mail'];
$telefono = $_POST['Telefono'];
$pais = $_POST['Pais'];
$consulta = $_POST['Consulta'];

$sql = "INSERT INTO tconsulta (NombreCompleto, Mail, Telefono, Pais, Consulta) 
        VALUES ('$nombre', '$mail', '$telefono', '$pais', '$consulta')";

if ($conexionturismo->query($sql) === TRUE) {
    echo "<script>alert('Consulta enviada correctamente.'); window.location.href='inicio.html';</script>"; //java window.alert() (location pq vuelve a la direccion dw referencia)
} else {

    echo "Error: " . $sql . "<br>" . $conexionturismo->error;
}

$conexionturismo->close();
?>
