<?php
session_start();
require 'conexion.php';


$user_id = $_SESSION['user_id'];
$mensaje = "";

$allowed_banks = ['Nu', 'BBVA', 'Banorte', 'Plata', 'Santander'];

// se procesa el formulario al enviarse
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // se obtienen los datos del formulario para que sean procesados
    $card_number = trim($_POST['card_number']);
    $expiration_date = trim($_POST['expiration_date']);
    $cvv = trim($_POST['cvv']);
    $card_holder_name = trim($_POST['card_name']);
    $bank_name = trim($_POST['bank_name']);
    $cvv_hash = password_hash($cvv, PASSWORD_DEFAULT);

    // validacion de datos de ls tarjetas
    if (strlen(str_replace(' ', '', $card_number)) != 16) {
        $mensaje = "Error de validación: El número de tarjeta debe tener 16 dígitos.";
    } elseif (strlen($cvv) < 3 || strlen($cvv) > 4) {
        $mensaje = "Error de validación: El CVV debe tener 3 o 4 dígitos.";
    } elseif (!in_array($bank_name, $allowed_banks)) {
        $mensaje = "Error de validación: Entidad bancaria no válida.";
    } else {
        try {
            // se insertan los datos en la db
            $stmt = $pdo->prepare("
                INSERT INTO cards (user_id, name_c, number, date, bank_name, cvv) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $user_id,
                $card_holder_name,
                $card_number,
                $expiration_date,
                $bank_name,
                $cvv_hash
            ]);

            header("Location: my_cards.php?success=" . urlencode("Tarjeta agregada exitosamente."));
            exit();

        } catch (PDOException $e) {
            $mensaje = "Error al guardar la tarjeta: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir Tarjeta - BlinkPay</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <div class="app-wrapper">
        <header>
            <div>
                <h1>BlinkPay</h1>
                <p>Añadir Tarjeta</p>
                <form action="logout.php" method="post">
                    <button type="submit">Cerrar sesión</button>
                </form>
            </div>
        </header>

        <main>
            <div class="container">
                <a href="my_cards.php" class="btn-back">
                    ← Volver a Mis Tarjetas
                </a>
                
                <h2 style="margin-bottom: 5px;">Añadir Tarjeta de Credito o Debito</h2>
                <p style="opacity: 0.7; margin-bottom: 30px;">Completa la información de tu tarjeta</p>
                
                <?php if (!empty($mensaje)) echo "<div class=\"message message--error\">" . htmlspecialchars($mensaje) . "</div>"; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Nombre en la tarjeta:</label>
                        <input type="text" name="card_name" required value="<?php echo htmlspecialchars($_POST['card_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>Número de Tarjeta:</label>
                        <input type="text" name="card_number" required maxlength="16" placeholder="XXXX XXXX XXXX XXXX" value="<?php echo htmlspecialchars($_POST['card_number'] ?? ''); ?>">
                    </div>
                    <div class="form-group" style="display: flex; gap: 10px;">
                        <div style="flex: 1;">
                            <label>Vencimiento (MM/AA):</label>
                            <input type="text" name="expiration_date" required maxlength="5" placeholder="MM/AA" value="<?php echo htmlspecialchars($_POST['expiration_date'] ?? ''); ?>">
                        </div>
                        <div style="flex: 1;">
                            <label>CVV:</label>
                            <input type="password" name="cvv" required maxlength="4">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Entidad Bancaria:</label>
                        <select name="bank_name" required>
                            <option value="">Seleccione un banco</option>
                            <?php foreach ($allowed_banks as $bank): ?>
                                <option value="<?php echo $bank; ?>" <?php echo (($_POST['bank_name'] ?? '') === $bank) ? 'selected' : ''; ?>>  
                                    <?php echo $bank; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn--block">Guardar Tarjeta</button>
                </form>
                <p style="margin-top: 20px; text-align: center;">
                    <a href="my_cards.php" class="link" style="color: var(--primary-color);">Cancelar y volver</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>