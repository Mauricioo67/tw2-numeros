<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Números Aleatorios</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Generador de Números</h1>
        <?php echo $errorMessages; ?>
        <form method="post" action="">
            <div class="form-group">
                <label for="n">Cantidad de números (N)</label>
                <input type="number" id="n" name="n" value="<?php echo $nEscaped; ?>" required min="1" max="1000" placeholder="Ej: 10">
            </div>
            <div class="form-group">
                <label for="min">Valor Mínimo</label>
                <input type="number" id="min" name="min" value="<?php echo $minEscaped; ?>" placeholder="Por defecto: 1">
            </div>
            <div class="form-group">
                <label for="max">Valor Máximo</label>
                <input type="number" id="max" name="max" value="<?php echo $maxEscaped; ?>" placeholder="Por defecto: 10000">
            </div>
            <button type="submit">Generar Ahora</button>
        </form>
    </div>
</body>
</html>
