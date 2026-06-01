<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pago - DodoFood</title>
    <link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .checkout-container {
            max-width: 500px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(193, 18, 31, 0.1);
            border: 1px solid #E9D8A6;
        }

        .header-pago {
            text-align: center;
            margin-bottom: 30px;
        }

        .total-badge {
            background-color: #FFD166;
            color: #C1121F;
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
            font-weight: bold;
            font-size: 1.2rem;
            margin-top: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 2px solid #E9D8A6;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
            box-sizing: border-box; /* Para que no se salga del contenedor */
        }

        .form-control:focus {
            outline: none;
            border-color: #C1121F;
        }

        .row-pago {
            display: flex;
            gap: 15px;
        }

        .row-pago .form-group {
            flex: 1;
        }

        .metodos-pago {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
            opacity: 0.6;
        }

        .metodos-pago img {
            height: 25px;
        }
        
        .btn-pago {
            width: 100%;
            padding: 15px;
            background-color: #F77F00;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-pago:hover {
            background-color: #C1121F;
        }
    </style>
</head>
<body class="fondo-animado">

    <div class="navbar">
        <div class="navbar-top">
            <div class="logo-badge">
                <div class="logo-icon"><img src="<?= base_url('img/dodo_realista.png') ?>" alt="Dodo Logo"></div>
                <div class="logo-text">Dodo<span>Food</span></div>
            </div>
            <div class="nav-user-links">
                <?php if(session('isLoggedIn')): ?>
                    <a href="<?= base_url('usuario/perfil') ?>" title="Mi Perfil"><i class="fas fa-user-circle"></i> Mi perfil</a>
                    <a href="<?= base_url('logout') ?>" style="color: #FFD166;">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>">Iniciar Sesión</a>
                    <a href="<?= base_url('registro') ?>" style="color: #FFD166;">Crear Cuenta</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="navbar-bottom">
            <a href="<?= base_url('/') ?>"><i class="fas fa-home"></i> Inicio</a>
            <a href="<?= base_url('locales') ?>"><i class="fas fa-store"></i> Catálogo</a>
            <form class="search-bar" action="<?= base_url('locales') ?>" method="GET">
                <input type="text" name="q" placeholder="Buscar negocio..." required>
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    <div class="contenedor">
        <div class="checkout-container">
            <div class="header-pago">
                <h2 style="margin:0; color: #C1121F;">💳 Finalizar Pago</h2>
                <div class="total-badge">
                    Total: $<?= number_format($total, 2) ?>
                </div>
            </div>

            <?php if(session()->getFlashdata('error')): ?>
                <div style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #f5c6cb;">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('pedidos/confirmar') ?>" method="POST">
                
                <div class="form-group">
                    <label>Nombre en la tarjeta</label>
                    <input type="text" name="nombre_tarjeta" class="form-control" placeholder="Juan Pérez" required>
                </div>

                <div class="form-group">
                    <label>Número de Tarjeta</label>
                    <input type="text" name="numero_tarjeta" class="form-control" placeholder="1234567890123456" maxlength="16" pattern="\d{16}" title="Debe contener exactamente 16 dígitos numéricos" required>
                </div>

                <div class="row-pago">
                    <div class="form-group">
                        <label>Expiración</label>
                        <input type="text" name="expiracion" class="form-control" placeholder="MM/AA" maxlength="5" pattern="(0[1-9]|1[0-2])\/\d{2}" title="Formato válido: MM/AA" required>
                    </div>
                    <div class="form-group">
                        <label>CVV</label>
                        <input type="password" name="cvv" class="form-control" placeholder="***" maxlength="4" pattern="\d{3,4}" title="Debe tener 3 o 4 dígitos" required>
                    </div>
                </div>

                <button type="submit" class="btn-pago">
                    Pagar Ahora
                </button>

                <div class="metodos-pago">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg" alt="Visa">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg" alt="Mastercard">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" alt="PayPal">
                </div>
            </form>
        </div>
        
        <div style="text-align: center; margin-top: 30px; margin-bottom: 20px;">
            <a href="<?= base_url('carrito') ?>" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver al carrito</a>
        </div>
    </div>

</body>
</html>