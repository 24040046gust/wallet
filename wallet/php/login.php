<?php
session_start();
require 'conexion.php'; 


$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_input = trim($_POST['user_input']); 
    $password = $_POST['password'];
 
    $stmt = $pdo->prepare("SELECT user_id, name, username, email, password FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$user_input, $user_input]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    // se verifica si los datos son correctos
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        header("Location: home.php");
        exit;
    } else {
        $mensaje = "Credenciales incorrectas. Intente de nuevo.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - BlinkPay</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body class="unified-page">
    <div class="unified-container">
        <div class="unified-header">
            <h1>BlinkPay</h1>
            <p>Tan rápido como un parpadeo</p>
        </div>
        
        <h2 style="text-align: center; margin-bottom: 5px;">Iniciar Sesión</h2>
        <p style="text-align: center; color: #bbb; margin-bottom: 30px;">¡Bienvenido de vuelta!</p>
        <!-- // muestra errores -->
        <?php if (!empty($mensaje)) echo "<div class=\"message message--error\">" . htmlspecialchars($mensaje) . "</div>"; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Usuario / Correo Electrónico</label>
                <input type="text" name="user_input" required value="<?php echo htmlspecialchars($_POST['user_input'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn--block" style="margin-top: 20px;">Iniciar Sesión</button>
            
            <p style="text-align: center; margin-top: 20px; font-size: 0.9em;">
                ¿No tienes cuenta? <a href="php/register.php" class="link" style="color: var(--primary-color);">Crear Cuenta</a>
            </p>
        </form>
    </div>
</body>
</html>