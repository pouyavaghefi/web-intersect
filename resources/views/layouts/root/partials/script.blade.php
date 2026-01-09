<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    function updateCartDisplay() {
        const cartCount = document.querySelector('.cart-count');
        const cartItems = document.getElementById('cartItems');
        cartCount.textContent = cart.length;
        if (cart.length === 0) {
            cartItems.innerHTML = '<li class="text-center text-muted small">Cart is empty</li>';
        } else {
            cartItems.innerHTML = cart.map(item => `
            <li class="d-flex justify-content-between align-items-center mb-2">
                <span>${item.name}</span><strong>$${item.price.toFixed(2)}</strong>
            </li>`).join('');
        }
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            const id = btn.dataset.id;
            if (cart.some(p => p.id === id)) {
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-success');
                btn.textContent = 'Added to Cart';
                btn.disabled = true;
            } else {
                btn.classList.remove('btn-success');
                btn.classList.add('btn-primary');
                btn.textContent = 'Add to Cart';
                btn.disabled = false;
            }
        });
    }

    document.addEventListener('click', e => {
        if (e.target.classList.contains('add-to-cart')) {
            const btn = e.target;
            const id = btn.dataset.id;
            const name = btn.dataset.name;
            const price = parseFloat(btn.dataset.price);
            const image = btn.dataset.image;
            if (!cart.some(p => p.id === id)) {
                cart.push({ id, name, price, image });
                localStorage.setItem('cart', JSON.stringify(cart));
                updateCartDisplay();
            }
        }
    });

    document.addEventListener('DOMContentLoaded', updateCartDisplay);
</script>
