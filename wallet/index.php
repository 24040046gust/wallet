<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlinkPay - Tu Billetera Digital</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body class="unified-page">
    <div class="unified-container" style="max-width: 500px;">
        <div class="hero-section">
            <h1 class="hero-title">BlinkPay</h1>
            <p class="hero-subtitle">Tan rápido como un parpadeo</p>
            
            <!-- tarjetas flotantes del inicio -->
            <div class="floating-cards">
                <div class="card-floating card-clear">
                    <div class="card-header-floating">
                        <span class="card-bank-floating">BlinkPay Wallet</span>
                        <span class="card-contactless-floating">⌘</span>
                    </div>
                    
                    <p class="card-number-floating">1078 8083 3245 5467</p>
                    
                </div>
                
                <div class="card-floating card-green">
                    <div class="card-header-floating">
                        <span class="card-bank-floating">BlinkPay Wallet</span>
                        <span class="card-contactless-floating">⌘</span>
                    </div>
                    
                    <p class="card-number-floating">1078 8083 3245 5467</p>
                    
                </div>
            </div>
            
            <div class="cta-buttons">
                <button type="button" class="btn btn--block" onclick="window.location.href='php/login.php'" 
                        style="margin-bottom: 15px; background: linear-gradient(135deg, var(--primary-color), #6d854e);">
                    Iniciar Sesión
                </button>
                
                <button type="button" class="btn btn--block" onclick="window.location.href='php/register.php'" 
                        style="background: transparent; border: 2px solid var(--primary-color); color: var(--primary-color);">
                    Crear Cuenta
                </button>
            </div>
        </div>
    </div>

    <script>
        // efects de las tarjetas
        document.addEventListener('mousemove', (e) => {
            const cards = document.querySelectorAll('.card-floating');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            cards.forEach((card, index) => {
                const offsetX = (mouseX - 0.5) * 20;
                const offsetY = (mouseY - 0.5) * 20;
                const rotation = index === 0 ? -5 + offsetX * 0.5 : 5 + offsetX * 0.5;
                
                card.style.transform = `rotate(${rotation}deg) translate(${offsetX}px, ${offsetY}px)`;
            });
        });
        
        // animacion que responde al mouse
        document.addEventListener('mouseleave', () => {
            const cards = document.querySelectorAll('.card-floating');
            cards.forEach((card, index) => {
                card.style.transform = index === 0 ? 'rotate(-5deg) translateY(-10px)' : 'rotate(5deg) translateY(10px)';
            });
        });
    </script>
</body>
</html>