<?php
// Capa de Procesos: Lógica para obtener datos del servicio

$raza = "chihuahua"; // puedes cambiar la raza (bulldog, husky, pug, etc.)
$apiUrl = "https://dog.ceo/api/breed/$raza/images/random";

$response = file_get_contents($apiUrl);
$data = json_decode($response, true);

// Verificamos si la API respondió correctamente
$imagenPerro = "";
if ($data['status'] === "success") {
    $imagenPerro = $data['message'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>API de Perros</title>
    <style>
        body { 
            font-family: Arial; 
            background: #f4f4f4; 
            text-align: center; 
        }
        .card { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            display: inline-block; 
            margin-top: 50px; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); 
        }
        img {
            max-width: 300px;
            border-radius: 8px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1> Perros </h1>
        <p><strong>Raza:</strong> <?php echo ucfirst($raza); ?></p>

        <?php if ($imagenPerro): ?>
            <img src="<?php echo $imagenPerro; ?>" alt="Imagen de un perro">
        <?php else: ?>
            <p>Error al obtener la imagen del perro.</p>
        <?php endif; ?>
    </div>
</body>
</html>
