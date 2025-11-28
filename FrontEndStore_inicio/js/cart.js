function getCart() {
    return JSON.parse(localStorage.getItem("carrito")) || [];
}

function saveCart(cart) {
    localStorage.setItem("carrito", JSON.stringify(cart));
}

function addToCart(product) {
    const cart = getCart();
    const exists = cart.find(item => item.id === product.id);

    if (exists) {
        exists.cantidad++;
    } else {
        cart.push({...product, cantidad: 1});
    }

    saveCart(cart);
    updateCartCount();
    alert("Producto agregado al carrito");
}

function updateCartCount() {
    const count = getCart().reduce((sum, p) => sum + p.cantidad, 0);
    const cartCount = document.getElementById("cart-count");
    if (cartCount) cartCount.textContent = count;
}

document.querySelectorAll(".add-to-cart").forEach(btn => {
    btn.addEventListener("click", () => {
        const product = {
            id: btn.dataset.id,
            name: btn.dataset.name,
            price: Number(btn.dataset.price),
            img: btn.dataset.img
        };
        addToCart(product);
    });
});

updateCartCount();