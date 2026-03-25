<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados del Generador</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Resultados</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Suma Total</span>
                <span class="stat-value"><?php echo $sumEscaped; ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Promedio</span>
                <span class="stat-value"><?php echo $avgEscaped; ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Valor Mín</span>
                <span class="stat-value"><?php echo $minEscaped; ?></span>
            </div>
            <div class="stat-card">
                <span class="stat-label">Valor Máx</span>
                <span class="stat-value"><?php echo $maxEscaped; ?></span>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Índice</th>
                    <th>Valor Generado</th>
                </tr>
            </thead>
            <tbody>
                <?php echo $tableRows; ?>
            </tbody>
        </table>

        <a href="" class="back-link">← Generar de nuevo</a>
    </div>
</body>
</html>
