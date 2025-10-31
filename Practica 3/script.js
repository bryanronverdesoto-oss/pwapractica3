let carrito = [];

function agregarAlCarrito(producto) {
    carrito.push(producto);
    mostrarCarrito();
}

function mostrarCarrito() {
    const lista = document.getElementById('carrito');
    lista.innerHTML = '';
    carrito.forEach(item => {
        const li = document.createElement('li');
        li.textContent = item;
        lista.appendChild(li);
    });
}
