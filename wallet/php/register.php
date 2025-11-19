<?php
session_start();
require 'conexion.php'; 


$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // se validan los datos
    if (empty($name) || empty($username) || empty($email) || empty($password)) {
        $mensaje = "Todos los campos son obligatorios.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Formato de correo electrónico no válido.";
    } else {
        // si el usuario o correo ya existen se pone una alerta
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $mensaje = "El nombre de usuario o el correo ya están registrados.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // si todo esta bien, se inserta en la base de datos
            try {
                $stmt = $pdo->prepare("INSERT INTO users (name, username, email, password) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $username, $email, $password_hash]);

                // se manda al login con un mensaje de exito
                header("Location: login.php?success=" . urlencode("Cuenta creada exitosamente. ¡Inicia sesión!"));
                exit;

            } catch (PDOException $e) {
                $mensaje = "Error al crear la cuenta: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - BlinkPay</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body class="unified-page">
    <div class="unified-container">
        <div class="unified-header">
            <h1>BlinkPay</h1>
            <p>Únete a nuestra comunidad</p>
        </div>
        
        <h2 style="text-align: center; margin-bottom: 5px;">Crear Cuenta</h2>
        <p style="text-align: center; color: #bbb; margin-bottom: 30px;">Completa tus datos para registrarte</p>
        
        <?php if (!empty($mensaje)) echo "<div class=\"message message--error\">" . htmlspecialchars($mensaje) . "</div>"; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Nombre Completo</label>
                <input type="text" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Nombre de Usuario</label>
                <input type="text" name="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn--block" style="margin-top: 20px;">Crear Cuenta</button>
            
            <p style="text-align: center; margin-top: 20px; font-size: 0.9em;">
                ¿Ya tienes cuenta? <a href="login.php" class="link" style="color: var(--primary-color);">Iniciar Sesión</a>
            </p>
        </form>
    </div>
</body>
</html>