<?php
session_start();

$nombre_completo = $_SESSION['name'] ?? 'Usuario'; 

require 'conexion.php'; 

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlinkPay - Inicio</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="app-wrapper">
        <header>
            <div>
                <h1>BlinkPay</h1>
                <p><?php echo htmlspecialchars($nombre_completo); ?></p>
                <form action="logout.php" method="post">
                    <button type="submit">Cerrar sesión</button>
                </form>
            </div>
        </header>

        <main>
            <section>
                <h2 style="margin-bottom: 20px;">
                    <a href="my_cards.php" style="text-decoration: none; color: inherit;">Mis Tarjetas</a>
                </h2>

                <div id="card-indicators" style="text-align: center; padding: 30px; background-color: var(--card-bg); border-radius: 10px; margin-bottom: 30px;">
                    <p style="font-size: 1.3em; margin-bottom: 15px; color: var(--primary-color);">¡Bienvenido/a a BlinkPay!</p>
                    <p style="opacity: 0.8; font-size: 1.1em;">Empieza agregando tus tarjetas para usar nuestra billetera digital.</p>
                    <a href="add_card.php" class="btn" style="margin-top: 20px; display: inline-block; text-decoration: none;">
                        Agregar Tarjeta
                    </a>
                </div>
            </section>

            </a>
        </main>
    </div>
</body>
</html>