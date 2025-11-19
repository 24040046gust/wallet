<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$nombre_completo = $_SESSION['name'] ?? 'Usuario';
$user_id = $_SESSION['user_id'];
$success_message = $_GET['success'] ?? '';
$error_message = '';

// proceso de eliminacion de tarjeta
if (isset($_GET['delete_card'])) {
    $card_id = $_GET['delete_card'];
    
    try {
        // se verifica que la tarjeta sea del usuario
        $stmt = $pdo->prepare("SELECT user_id FROM cards WHERE card_id = ?");
        $stmt->execute([$card_id]);
        $card = $stmt->fetch(PDO::FETCH_ASSOC);
        // se 
        if ($card && $card['user_id'] == $user_id) {
            $delete_stmt = $pdo->prepare("DELETE FROM cards WHERE card_id = ?");
            $delete_stmt->execute([$card_id]);
            
            header("Location: my_cards.php?success=" . urlencode("Tarjeta eliminada correctamente"));
            exit();
        } else {
            $error_message = "No tienes permisos para eliminar esta tarjeta.";
        }
    } catch (PDOException $e) {
        $error_message = "Error al eliminar la tarjeta: " . $e->getMessage();
    }
}

$cards = []; 
try {
    // datos de las tarjetas del usuario para mostrarlas
    $stmt = $pdo->prepare("SELECT card_id, name_c, number, date, bank_name FROM cards WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $cards = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Error al cargar tarjetas: " . $e->getMessage();
}

// clase del css segun el banco que el usuario eliga
function get_bank_class($bank_name) {
    // 
    $clean_name = strtolower(trim($bank_name));
    return 'card-' . $clean_name;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Tarjetas - BlinkPay</title>
    <link rel="stylesheet" href="../style/style.css">
    <style>
        .delete-confirm-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .delete-confirm-content {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            border: 2px solid var(--error-color);
        }
        
        .delete-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }
        
        .btn-cancel {
            background: #666;
            color: white;
        }
        
        .btn-confirm-delete {
            background: var(--error-color);
            color: white;
        }
        
        .btn-delete {
            background: rgba(244, 67, 54, 0.8);
            color: white;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .btn-delete:hover {
            background: var(--error-color);
            transform: scale(1.1);
        }
    </style>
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
                <a href="home.php" class="btn-back">
                    Volver al Inicio
                </a>
                
                <h2 style="margin-bottom: 10px;">Mis Tarjetas</h2>
                <p style="opacity: 0.7; margin-bottom: 30px;">Gestiona tus tarjetas de crédito y débito</p>

                <?php if (!empty($success_message)): ?>
                    <div class="message" style="background-color: var(--success-color); color: var(--text-color); padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php elseif (!empty($error_message)): ?>
                    <div class="message message--error"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <?php if (empty($cards)): ?>
                    <div class="no-cards-message" style="text-align: center; padding: 60px 40px; background-color: var(--card-bg); border-radius: 10px;">
                        <p style="font-size: 1.2em; opacity: 0.7; margin-bottom: 20px;">Aún no tienes tarjetas guardadas.</p>
                        <a href="add_card.php" class="btn" style="display: inline-block; text-decoration: none;">
                            Agregar Tarjeta
                        </a>
                    </div>
                <?php else: ?>
                    <div class="card-list">
                        <?php foreach ($cards as $card):
                            $bank_class = get_bank_class($card['bank_name']);
                            $image_file = "card_" . strtolower($card['bank_name']) . ".png";
                        ?>
                            <div class="wallet-card <?php echo $bank_class; ?>" 
                                 style="background-image: url('images/<?php echo $image_file; ?>'); background-size: cover; background-position: center; background-repeat: no-repeat;">
                                
                                <div class="card-header">
                                    <span class="card-bank-logo"><?php echo htmlspecialchars($card['bank_name']); ?></span>
                                </div>
                                
                                <p class="card-number-display">
                                    **** **** **** <?php echo htmlspecialchars(substr($card['number'], -4)); ?>
                                </p>
                                
                                <div class="card-footer">
                                    <div class="card-info">
                                        <span class="card-name-display"><?php echo htmlspecialchars($card['name_c']); ?></span>
                                        <span class="card-expiry">Vence: <?php echo htmlspecialchars($card['date']); ?></span>
                                    </div>
                                </div>
                                
                                <!--boton para eliminar una tarjeta -->
                                <div class="card-actions" style="position: absolute; top: 15px; right: 15px; z-index: 3;">
                                    <button 
                                        type="button" 
                                        class="btn-delete" 
                                        onclick="showDeleteConfirm(<?php echo $card['card_id']; ?>, '<?php echo htmlspecialchars($card['bank_name']); ?>')"
                                        title="Eliminar tarjeta"
                                    >
                                        ×
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <a href="add_card.php">
                <div class="add-button">+</div>
            </a>
        </main>
    </div>

    <!-- confirmacion de eliminacion -->
    <div id="deleteConfirmModal" class="delete-confirm-modal">
        <div class="delete-confirm-content">
            <h3 style="color: var(--error-color); margin-bottom: 15px;">¿Eliminar Tarjeta?</h3>
            <p id="deleteConfirmText" style="margin-bottom: 20px;"></p>
            <div class="delete-buttons">
                <button id="cancelDelete" class="btn btn-cancel">Cancelar</button>
                <button id="confirmDelete" class="btn btn-confirm-delete">Sí, Eliminar</button>
            </div>
        </div>
    </div>

    <script>
        let cardToDelete = null;
        // funcion para la eliminacion de la tarjeta
        function showDeleteConfirm(cardId, bankName) {
            cardToDelete = cardId;
            document.getElementById('deleteConfirmText').textContent = 
                `¿Estás seguro de que quieres eliminar tu tarjeta ${bankName}? Esta acción no se puede deshacer.`;
            document.getElementById('deleteConfirmModal').style.display = 'flex';
        }
        
        function hideDeleteConfirm() {
            cardToDelete = null;
            document.getElementById('deleteConfirmModal').style.display = 'none';
        }
        
        function confirmDelete() {
            if (cardToDelete) {
                window.location.href = `my_cards.php?delete_card=${cardToDelete}`;
            }
        }
        
        // botones para eliminar
        document.getElementById('cancelDelete').addEventListener('click', hideDeleteConfirm);
        document.getElementById('confirmDelete').addEventListener('click', confirmDelete);
        document.getElementById('deleteConfirmModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideDeleteConfirm();
            }
        });
        
    </script>
</body>
</html>