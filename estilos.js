const editarBtn = document.getElementById('editarBtn');
const guardarBtn = document.getElementById('guardarBtn');
const cancelarBtn = document.getElementById('cancelarBtn');

const vista = document.getElementById('direccionVista');
const editar = document.getElementById('direccionEditar');

editarBtn.addEventListener('click', () => {
  // Muestra la vista de edición
  vista.classList.add('oculto');
  editar.classList.remove('oculto');

  // Rellenar los campos de edición con los valores actuales
  document.getElementById('editNombre').value = document.getElementById('nombre').textContent;
  document.getElementById('editTelefono').value = document.getElementById('telefono').textContent;
  document.getElementById('editCalle').value = document.getElementById('calle').textContent;
  document.getElementById('editCiudad').value = document.getElementById('ciudad').textContent;
});

guardarBtn.addEventListener('click', () => {
  // Guardar los valores nuevos
  document.getElementById('nombre').textContent = document.getElementById('editNombre').value;
  document.getElementById('telefono').textContent = document.getElementById('editTelefono').value;
  document.getElementById('calle').textContent = document.getElementById('editCalle').value;
  document.getElementById('ciudad').textContent = document.getElementById('editCiudad').value;

  // Ocultar la vista de edición y mostrar la vista de dirección
  editar.classList.add('oculto');
  vista.classList.remove('oculto');
});

cancelarBtn.addEventListener('click', () => {
  // Cancelar edición y volver a la vista original
  editar.classList.add('oculto');
  vista.classList.remove('oculto');
});


// === FUNCIONES DEL CARRITO ===

// Función para realizar el pago
function pagarClicked() {
    // Guardamos los productos en localStorage
    let carritoItems = document.querySelectorAll('.carrito-item');
    let productos = [];

    carritoItems.forEach(item => {
        let titulo = item.querySelector('.carrito-item-titulo').innerText;
        let precio = item.querySelector('.carrito-item-precio').innerText;
        let cantidad = item.querySelector('.carrito-item-cantidad').value;
        let imagen = item.querySelector('img').src;

        productos.push({
            titulo: titulo,
            precio: precio,
            cantidad: cantidad,
            imagen: imagen
        });
    });

    localStorage.setItem('productosCarrito', JSON.stringify(productos));

    // Redirige al usuario a la página de pago
    window.location.href = "pago.html"; 

    // Limpia el carrito después de pagar
    vaciarCarrito();
}

// Función para agregar al carrito
function agregarAlCarritoClicked(event) {
    var button = event.target;
    var item = button.parentElement;
    var titulo = item.getElementsByClassName('titulo-item')[0].innerText;
    var precio = item.getElementsByClassName('precio-item')[0].innerText;
    var imagenSrc = item.getElementsByClassName('img-item')[0].src;

    agregarItemAlCarrito(titulo, precio, imagenSrc);
    hacerVisibleCarrito();
}

// Función para hacer visible el carrito
function hacerVisibleCarrito() {
    carritoVisible = true;
    var carrito = document.getElementsByClassName('carrito')[0];
    carrito.style.marginRight = '0';
    carrito.style.opacity = '1';

    var items = document.getElementsByClassName('contenedor-items')[0];
    items.style.width = '60%';
}

// Función para agregar un item al carrito
function agregarItemAlCarrito(titulo, precio, imagenSrc) {
    var item = document.createElement('div');
    item.classList.add('item'); 
    var itemsCarrito = document.getElementsByClassName('carrito-items')[0];

    // Verificamos si el item ya está en el carrito
    var nombresItemsCarrito = itemsCarrito.getElementsByClassName('carrito-item-titulo');
    for (var i = 0; i < nombresItemsCarrito.length; i++) {
        if (nombresItemsCarrito[i].innerText == titulo) {
            alert("El item ya se encuentra en el carrito");
            return;
        }
    }

    // Creamos el HTML para el item
    var itemCarritoContenido = `
        <div class="carrito-item">
            <img src="${imagenSrc}" width="80px" alt="">
            <div class="carrito-item-detalles">
                <span class="carrito-item-titulo">${titulo}</span>
                <div class="selector-cantidad">
                    <i class="fa-solid fa-minus restar-cantidad"></i>
                    <input type="text" value="1" class="carrito-item-cantidad" disabled>
                    <i class="fa-solid fa-plus sumar-cantidad"></i>
                </div>
                <span class="carrito-item-precio">${precio}</span>
            </div>
            <button class="btn-eliminar"><i class="fa-solid fa-trash"></i></button>
        </div>
    `;
    item.innerHTML = itemCarritoContenido;
    itemsCarrito.append(item);

    // Añadimos los eventos a los botones de eliminar y cantidad
    item.getElementsByClassName('btn-eliminar')[0].addEventListener('click', eliminarItemCarrito);
    item.getElementsByClassName('restar-cantidad')[0].addEventListener('click', restarCantidad);
    item.getElementsByClassName('sumar-cantidad')[0].addEventListener('click', sumarCantidad);

    actualizarTotalCarrito();
}

// Función para sumar la cantidad de un item
function sumarCantidad(event) {
    var buttonClicked = event.target;
    var selector = buttonClicked.parentElement;
    var cantidadActual = selector.getElementsByClassName('carrito-item-cantidad')[0].value;
    cantidadActual++;
    selector.getElementsByClassName('carrito-item-cantidad')[0].value = cantidadActual;
    actualizarTotalCarrito();
}

// Función para restar la cantidad de un item
function restarCantidad(event) {
    var buttonClicked = event.target;
    var selector = buttonClicked.parentElement;
    var cantidadActual = selector.getElementsByClassName('carrito-item-cantidad')[0].value;
    cantidadActual--;
    if (cantidadActual >= 1) {
        selector.getElementsByClassName('carrito-item-cantidad')[0].value = cantidadActual;
        actualizarTotalCarrito();
    }
}

// Función para eliminar un item del carrito
function eliminarItemCarrito(event) {
    var buttonClicked = event.target;
    buttonClicked.parentElement.parentElement.remove();
    actualizarTotalCarrito();
    ocultarCarrito();
}

// Función para ocultar el carrito si está vacío
function ocultarCarrito() {
    var carritoItems = document.getElementsByClassName('carrito-items')[0];
    if (carritoItems.childElementCount == 0) {
        var carrito = document.getElementsByClassName('carrito')[0];
        carrito.style.marginRight = '-100%';
        carrito.style.opacity = '0';
        carritoVisible = false;

        var items = document.getElementsByClassName('contenedor-items')[0];
        items.style.width = '100%';
    }
}

// Función para actualizar el total del carrito
function actualizarTotalCarrito() {
    var carritoContenedor = document.getElementsByClassName('carrito')[0];
    var carritoItems = carritoContenedor.getElementsByClassName('carrito-item');
    var total = 0;

    for (var i = 0; i < carritoItems.length; i++) {
        var item = carritoItems[i];
        var precioElemento = item.getElementsByClassName('carrito-item-precio')[0];
        var precio = parseFloat(precioElemento.innerText.replace('$', '').replace('.', ''));
        var cantidadItem = item.getElementsByClassName('carrito-item-cantidad')[0];
        var cantidad = cantidadItem.value;
        total += (precio * cantidad);
    }

    total = Math.round(total * 100) / 100;
    document.getElementsByClassName('carrito-precio-total')[0].innerText = '$' + total.toLocaleString("es") + ",00";
}

// Función para vaciar el carrito
function vaciarCarrito() {
    var carritoItems = document.getElementsByClassName('carrito-items')[0];
    while (carritoItems.hasChildNodes()) {
        carritoItems.removeChild(carritoItems.firstChild);
    }
    actualizarTotalCarrito();
    ocultarCarrito();
}


// Referencias a los elementos
const tarjetaRadio = document.getElementById('tarjetaRadio');
const mercadoPagoRadio = document.getElementById('mercadoPagoRadio');
const formTarjeta = document.getElementById('formTarjeta');

// Añadir evento para cambiar el formulario según la opción seleccionada
tarjetaRadio.addEventListener('change', () => {
  if (tarjetaRadio.checked) {
    // Mostrar el formulario de tarjeta
    formTarjeta.style.display = 'block';
  }
});

mercadoPagoRadio.addEventListener('change', () => {
  if (mercadoPagoRadio.checked) {
    // Ocultar el formulario de tarjeta si se selecciona Mercado Pago
    formTarjeta.style.display = 'none';
  }
});

// Asegurarse de que, al cargar la página, el formulario de tarjeta esté oculto
document.addEventListener('DOMContentLoaded', () => {
  formTarjeta.style.display = 'none'; // Al inicio, el formulario de tarjeta está oculto
});
