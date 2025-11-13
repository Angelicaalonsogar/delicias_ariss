<?php
session_start();
if (!isset($_SESSION['usuario_nombre'])) {
    header("Location: seccion.html");
    exit();
}

$nombreUsuario = $_SESSION['usuario_nombre'];

// Conexión a la base de datos usando tu archivo conexion.php
require 'conexion.php';

// Obtener productos de la base de datos
try {
    $sql_productos = "SELECT * FROM productos WHERE activo = 1";
    $stmt_productos = $pdo->query($sql_productos);
    $productos = $stmt_productos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $productos = [];
    error_log("Error al obtener productos: " . $e->getMessage());
}

// Obtener comentarios de la base de datos
try {
    $sql_comentarios = "SELECT * FROM comentarios WHERE activo = 1 ORDER BY fecha DESC LIMIT 4";
    $stmt_comentarios = $pdo->query($sql_comentarios);
    $comentarios = $stmt_comentarios->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $comentarios = [];
    error_log("Error al obtener comentarios: " . $e->getMessage());
}
?>

<?php if (isset($_SESSION['es_admin']) && $_SESSION['es_admin'] == 1): ?>
<li class="admin-item">
    <a href="admin_pedidos.php" class="item" style="color: #ff6a00; font-weight: bold;">
        <i class="fas fa-cog"></i> PANEL ADMIN
    </a>
</li>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Delicias Ariss - Menú</title>
    <link rel="stylesheet" href="servicios.css">
</head>

<body>
    <header id="Heder">
        <div id="sfc6btyncm8y8n94n619fwcz4yraguppmzm"></div>
        <script type="text/javascript"
            src="https://counter8.optistats.ovh/private/counter.js?c=6btyncm8y8n94n619fwcz4yraguppmzm&down=async"
            async></script>
        <br><a href="https://www.contadorvisitasgratis.com"></a><noscript><a
                href="https://www.contadorvisitasgratis.com" title=""><img
                    src="https://counter8.optistats.ovh/private/contadorvisitasgratis.php?c=6btyncm8y8n94n619fwcz4yraguppmzm"
                    border="0" title="" alt=""></a></noscript>

        <h1 class="animated-heading">Delicias Ariss</h1>

        <img src="imagenes/logo-removebg-preview.png" class="logo" alt="">
        <input type="checkbox" id="menu" />
        <label for="menu">
            <img src="imagenes/menu.png" class="menu-icono">
        </label>

<ul class="menu">
    <li><a href="index.php" class="item">INICIO</a></li>
    <li><a href="servicios.php" class="item">MENÚ</a></li>
    <li><a href="blog.html" class="item">BLOG</a></li>
    <li><a href="contacto.php" class="item">CONTACTO</a></li>
    <!-- En el menú, después de CONTACTO -->
    <li><a href="mis_pedidos.php" class="item">MIS PEDIDOS</a></li>
    
    <!-- Usuario y acciones en contenedor unificado -->
    <li class="user-actions">
        <div class="user-info">
            <img src="imagenes/mono.jpg" alt="Usuario" width="35" height="35" style="border-radius:50%;">
            <span class="user-name"><?php echo htmlspecialchars($nombreUsuario); ?></span>
        </div>
        <div class="action-buttons">
            <?php if (isset($_SESSION['es_admin']) && $_SESSION['es_admin'] == 1): ?>
            <a href="admin_pedidos.php" class="btn admin-btn">
                <i class="fas fa-cog"></i> ADMIN
            </a>
            <?php endif; ?>
            <a href="logout.php" class="btn logout-btn">
                <i class="fas fa-sign-out-alt"></i> Salir
            </a>
        </div>
    </li>

    <!-- Carrito -->
    <li class="cart-item">
        <a href="pago.php" class="cart-link">
            <img src="imagenes/carrito.jpg" alt="Carrito" width="35" height="35">
        </a>
    </li>

    <!-- Horario -->
    <li><a href="index.php#horario" class="btn">Horario</a></li>

    <!-- Modo oscuro -->
    <li>
        <button class="switch" id="switch">
            <span class="fas fa-sun"></span>
            <span class="fas fa-moon"></span>
        </button>
    </li>
</ul>

    </header>

    <section class="parallax">
        <h1 class="animate-title">NUESTRO MENÚ</h1>
    </section>

    <section class="contenedor">
        <!-- Contenedor de elementos -->
        <div class="contenedor-items">
            <?php if (!empty($productos)): ?>
                <?php foreach ($productos as $producto): ?>
                    <div class="item" data-id="<?php echo $producto['id']; ?>" data-precio="<?php echo $producto['precio']; ?>">
                        <span class="titulo-item"><?php echo htmlspecialchars($producto['nombre']); ?></span>
                        <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>" class="img-item">
                        <span class="precio-item">$<?php echo number_format($producto['precio'], 2); ?></span>
                        <?php if (!empty($producto['descripcion'])): ?>
                            <p class="descripcion-item"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                        <?php endif; ?>
                        <button class="boton-item" onclick="agregarAlCarrito(<?php echo $producto['id']; ?>, '<?php echo htmlspecialchars($producto['nombre']); ?>', <?php echo $producto['precio']; ?>, '<?php echo htmlspecialchars($producto['imagen']); ?>')">
                            Agregar al Carrito
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-productos">
                    <p>No hay productos disponibles en este momento.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Carrito de Compras -->
        <div class="carrito" id="carrito">
            <div class="header-carrito">
                <h2>Tu Carrito</h2>
            </div>
            <div class="carrito-items" id="carrito-items">
                <!-- Los items del carrito se cargan aquí dinámicamente -->
            </div>
            <div class="carrito-total">
                <div class="fila">
                    <strong>Tu Total</strong>
                    <span class="carrito-precio-total" id="carrito-total">
                        $0.00
                    </span>
                </div>
                <button class="btn-pagar" onclick="procesarPago()">Pagar <i class="fa-solid fa-bag-shopping"></i></button>
            </div>
        </div>
    </section>

    <section class="content about">
        <h2 class="title">Comentarios</h2>
        <p>
            En esta sección compartimos algunos de los comentarios de nuestros clientes. Nos esforzamos por ofrecer la
            mejor experiencia y sabor en cada visita. Si ya nos conoces, ¡no dudes en dejar tu comentario y contarnos
            cómo fue tu experiencia en Delicias Ariss!
        </p>
        <div class="box-container2">
            <?php if (!empty($comentarios)): ?>
                <?php foreach ($comentarios as $comentario): ?>
                    <div class="box">
                        <img src="<?php echo htmlspecialchars($comentario['foto'] ?? 'imagenes/testimonio.jpeg'); ?>" alt="<?php echo htmlspecialchars($comentario['nombre']); ?>">
                        <h3><?php echo htmlspecialchars($comentario['nombre']); ?></h3>
                        <p><?php echo htmlspecialchars($comentario['comentario']); ?></p>
                        <div class="stars">
                            <?php
                            $calificacion = $comentario['calificacion'] ?? 5;
                            for ($i = 1; $i <= 5; $i++):
                                if ($i <= $calificacion):
                            ?>
                                    <i class="fas fa-star"></i>
                                <?php else: ?>
                                    <i class="far fa-star"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-comentarios">
                    <p>No hay comentarios disponibles.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="links">
            <ul>
                <li><a href="#">Delicias Ariss S.A. © 2025 <br> Versión 1.16.131</a></li> 
                <li><a href="#">Aviso de Privacidad</a></li>
                <li><a href="Bseccion.html">Términos y Condiciones</a></li>
            </ul>
        </div>
        <div class="txt">
            <div class="socials">
                <a href="http://wa.me/524442835443" class="social" aria-label="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://www.facebook.com/Reymsaa/" class="social" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
            </div>
        </div>
    </footer>

    <script>
        // Carrito en memoria
        let carrito = JSON.parse(localStorage.getItem('carrito')) || [];
        
        function agregarAlCarrito(id, nombre, precio, imagen) {
            const itemExistente = carrito.find(item => item.id === id);
            
            if (itemExistente) {
                itemExistente.cantidad++;
            } else {
                carrito.push({
                    id: id,
                    nombre: nombre,
                    precio: precio,
                    imagen: imagen,
                    cantidad: 1
                });
            }
            
            actualizarCarrito();
            guardarCarrito();
            mostrarNotificacion('Producto agregado al carrito');
        }
        
        function actualizarCarrito() {
            const carritoItems = document.getElementById('carrito-items');
            const carritoTotal = document.getElementById('carrito-total');
            
            carritoItems.innerHTML = '';
            let total = 0;
            
            carrito.forEach(item => {
                const subtotal = item.precio * item.cantidad;
                total += subtotal;
                
                const itemHTML = `
                    <div class="carrito-item">
                        <img src="${item.imagen}" width="80px" alt="${item.nombre}">
                        <div class="carrito-item-detalles">
                            <span class="carrito-item-titulo">${item.nombre}</span>
                            <div class="selector-cantidad">
                                <i class="fa-solid fa-minus restar-cantidad" onclick="restarCantidad(${item.id})"></i>
                                <input type="text" value="${item.cantidad}" class="carrito-item-cantidad" disabled>
                                <i class="fa-solid fa-plus sumar-cantidad" onclick="sumarCantidad(${item.id})"></i>
                            </div>
                            <span class="carrito-item-precio">$${subtotal.toFixed(2)}</span>
                        </div>
                        <span class="btn-eliminar" onclick="eliminarDelCarrito(${item.id})">
                            <i class="fa-solid fa-trash"></i>
                        </span>
                    </div>
                `;
                
                carritoItems.innerHTML += itemHTML;
            });
            
            carritoTotal.textContent = `$${total.toFixed(2)}`;
        }
        
        function sumarCantidad(id) {
            const item = carrito.find(item => item.id === id);
            if (item) {
                item.cantidad++;
                actualizarCarrito();
                guardarCarrito();
            }
        }
        
        function restarCantidad(id) {
            const item = carrito.find(item => item.id === id);
            if (item && item.cantidad > 1) {
                item.cantidad--;
            } else {
                eliminarDelCarrito(id);
            }
            actualizarCarrito();
            guardarCarrito();
        }
        
        function eliminarDelCarrito(id) {
            carrito = carrito.filter(item => item.id !== id);
            actualizarCarrito();
            guardarCarrito();
        }
        
        function guardarCarrito() {
            localStorage.setItem('carrito', JSON.stringify(carrito));
        }
        
        function mostrarNotificacion(mensaje) {
            // Crear notificación temporal
            const notificacion = document.createElement('div');
            notificacion.textContent = mensaje;
            notificacion.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #4CAF50;
                color: white;
                padding: 15px;
                border-radius: 5px;
                z-index: 1000;
                font-weight: bold;
            `;
            document.body.appendChild(notificacion);
            
            setTimeout(() => {
                document.body.removeChild(notificacion);
            }, 3000);
        }
        
        function procesarPago() {
    if (carrito.length === 0) {
        alert('Tu carrito está vacío');
        return;
    }

    // Calcular total
    const total = carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
    
    // Crear formulario dinámico para pasar los datos a pago.php
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'pago.php';
    
    const carritoInput = document.createElement('input');
    carritoInput.type = 'hidden';
    carritoInput.name = 'carrito';
    carritoInput.value = JSON.stringify(carrito);
    
    const totalInput = document.createElement('input');
    totalInput.type = 'hidden';
    totalInput.name = 'total';
    totalInput.value = total;
    
    form.appendChild(carritoInput);
    form.appendChild(totalInput);
    document.body.appendChild(form);
    
    // Enviar formulario
    form.submit();
}
        
        // Inicializar carrito al cargar la página
        document.addEventListener('DOMContentLoaded', actualizarCarrito);
    </script>

    <!-- Resto de tus scripts existentes -->
    <script src="boton.js"></script>
    
    <script>
     window.addEventListener('mouseover', initLandbot, { once: true });
     window.addEventListener('touchstart', initLandbot, { once: true });
     var myLandbot;
     function initLandbot() {
     if (!myLandbot) {
      var s = document.createElement('script');
      s.type = "module"
      s.async = true;
      s.addEventListener('load', function() {
      var myLandbot = new Landbot.Livechat({
        configUrl: 'https://storage.googleapis.com/landbot.online/v3/H-3165113-4UFHMK2UDLZ73JCK/index.json',
      });
      });
      s.src = 'https://cdn.landbot.io/landbot-3/landbot-3.0.0.mjs';
      var x = document.getElementsByTagName('script')[0];
      x.parentNode.insertBefore(s, x);
      }
     }
    </script>
</body>
</html>