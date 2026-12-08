

const telefonoTienda = "8281735840";


function obtenerCarrito() {
    return JSON.parse(localStorage.getItem("carritoSoph")) || [];
}


function guardarCarrito(carrito) {
    localStorage.setItem("carritoSoph", JSON.stringify(carrito));
}


function actualizarContador() {
    const carrito = obtenerCarrito();
    const contador = document.getElementById("contador-carrito");

    if (contador) {
        contador.textContent = carrito.reduce(
            (total, producto) => total + producto.cantidad, 0
        );
    }
}


document.querySelectorAll(".agregar-carrito").forEach(boton => {

    boton.addEventListener("click", function() {

        const articulo = boton.closest("article");
        const talla = articulo.querySelector(".talla").value;

        if (!talla) {
            alert("Por favor, selecciona una talla.");
            return;
        }

        const producto = {
            id: boton.dataset.id,
            nombre: boton.dataset.nombre,
            precio: Number(boton.dataset.precio),
            talla: talla,
            cantidad: 1
        };

        const carrito = obtenerCarrito();

        const existente = carrito.find(item =>
            item.id === producto.id && item.talla === producto.talla
        );

        if (existente) {
            existente.cantidad++;
        } else {
            carrito.push(producto);
        }

        guardarCarrito(carrito);
        actualizarContador();

        alert("¡Producto agregado al carrito! 💗");
    });

});


function mostrarCarrito() {

    const contenedor = document.getElementById("productos-carrito");

    if (!contenedor) return;

    const carrito = obtenerCarrito();

    if (carrito.length === 0) {
        contenedor.innerHTML = `
            <div class="vacio">
                <h2>Tu carrito está vacío 💗</h2>
                <p>¡Agrega algunas prendas de nuestro catálogo!</p>
                <a href="catalogo.html">Ir al catálogo</a>
            </div>
        `;
        actualizarTotales(0);
        return;
    }

    contenedor.innerHTML = "";

    carrito.forEach((producto, indice) => {

        const elemento = document.createElement("div");
        elemento.className = "producto-carrito";

        const informacion = document.createElement("div");

        const nombre = document.createElement("h3");
        nombre.textContent = producto.nombre;

        const talla = document.createElement("p");
        talla.textContent = "Talla: " + producto.talla;

        const precio = document.createElement("p");
        precio.textContent = "Precio: $" + producto.precio + " MXN";

        informacion.append(nombre, talla, precio);

        const controles = document.createElement("div");

        const cantidad = document.createElement("input");
        cantidad.type = "number";
        cantidad.min = "1";
        cantidad.max = "99";
        cantidad.value = producto.cantidad;
        cantidad.className = "cantidad";
        cantidad.setAttribute("aria-label", "Cantidad de " + producto.nombre);

        cantidad.addEventListener("change", () => {
            const nuevaCantidad = Math.max(
                1,
                Math.min(99, Number(cantidad.value) || 1)
            );

            const nuevoCarrito = obtenerCarrito();
            nuevoCarrito[indice].cantidad = nuevaCantidad;

            guardarCarrito(nuevoCarrito);
            mostrarCarrito();
        });

        const eliminar = document.createElement("button");
        eliminar.textContent = "Eliminar";
        eliminar.className = "eliminar";

        eliminar.addEventListener("click", () => {
            const nuevoCarrito = obtenerCarrito();
            nuevoCarrito.splice(indice, 1);
            guardarCarrito(nuevoCarrito);
            mostrarCarrito();
            actualizarContador();
        });

        controles.append(cantidad, eliminar);
        elemento.append(informacion, controles);

        contenedor.appendChild(elemento);
    });

    const subtotal = carrito.reduce(
        (suma, producto) => suma + producto.precio * producto.cantidad, 0
    );

    actualizarTotales(subtotal);
}


function actualizarTotales(total) {

    const subtotalElemento = document.getElementById("subtotal");
    const totalElemento = document.getElementById("total");

    if (subtotalElemento) {
        subtotalElemento.textContent = "$" + total + " MXN";
    }

    if (totalElemento) {
        totalElemento.textContent = "$" + total + " MXN";
    }
}


const formulario = document.getElementById("formulario-pedido");

if (formulario) {

    formulario.addEventListener("submit", function(event) {

        event.preventDefault();

        const carrito = obtenerCarrito();

        if (carrito.length === 0) {
            alert("Tu carrito está vacío.");
            return;
        }

        if (telefonoTienda === "8281735840") {
            alert("Primero configura el número de WhatsApp de tu tienda en carrito.js.");
            return;
        }

        const nombre = document.getElementById("nombre").value.trim();
        const correo = document.getElementById("correo").value.trim();
        const telefono = document.getElementById("telefono").value.trim();

        const total = carrito.reduce(
            (suma, producto) => suma + producto.precio * producto.cantidad, 0
        );

        const fecha = new Date().toLocaleString("es-MX");

        let mensaje = "¡Hola! Quiero realizar una compra en Un Rinconsito de Soph. 💗\n\n";

        mensaje += "DATOS DEL CLIENTE\n";
        mensaje += "Nombre de quien recibe: " + nombre + "\n";
        mensaje += "Correo: " + correo + "\n";
        mensaje += "Teléfono: " + telefono + "\n\n";

        mensaje += "PRODUCTOS:\n";

        carrito.forEach(producto => {
            mensaje += "\n" + producto.nombre;
            mensaje += "\nTalla: " + producto.talla;
            mensaje += "\nCantidad: " + producto.cantidad;
            mensaje += "\nPrecio: $" + producto.precio * producto.cantidad + " MXN\n";
        });

        mensaje += "\nTOTAL: $" + total + " MXN\n";
        mensaje += "Fecha del pedido: " + fecha;

        const url = "https://wa.me/" + telefonoTienda +
            "?text=" + encodeURIComponent(mensaje);

        window.open(url, "_blank");

        alert("Se abrirá WhatsApp para que envíes y confirmes tu pedido. 💗");
    });
}


actualizarContador();
mostrarCarrito();
