<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ env('APP_URL') }}">
            <i class="fas fa-laptop-code me-2"></i>WebTools
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link active" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ env('personal_main') }}/blog">Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ env('personal_main') }}/contact">Contact</a></li>
            </ul>

            <ul class="navbar-nav">
                <!-- Account Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-1"></i> Account
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                        @if(auth()->check())
                            <li><a class="dropdown-item" href="/panel"><i class="fas fa-user me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="/panel/orders"><i class="fas fa-shopping-bag me-2"></i>Orders</a></li>
                            <li><a class="dropdown-item" href="/user/profile"><i class="fas fa-cog me-2"></i>Profile Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/user/logout"><i class="fas fa-sign-out-alt me-2"></i>Sign Out</a></li>
                        @else
                            <li><a class="dropdown-item" href="/login"><i class="fas fa-sign-in-alt me-2"></i>Login</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/register"><i class="fas fa-user-plus me-2"></i>Register</a></li>
                        @endif
                    </ul>
                </li>

                <!-- Cart Dropdown -->
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link cart-icon dropdown-toggle" data-bs-toggle="dropdown" id="cartDropdown">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end p-3" style="min-width:300px;">
                        <ul id="cartItems" class="list-unstyled mb-2" style="max-height:200px;overflow-y:auto;">
                            <li class="text-center text-muted small">Cart is empty</li>
                        </ul>
                        <div class="d-grid">
                            <a href="/checkout" class="btn btn-primary btn-sm">Checkout</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    // Example cart (replace this with your session/cart data)
    let cart = [
        { id: 1, name: 'Product 1', qty: 1 },
        { id: 2, name: 'Product 2', qty: 2 }
    ];

    function renderCart() {
        const cartItems = document.getElementById('cartItems');
        const cartCount = document.querySelector('.cart-count');
        cartItems.innerHTML = '';

        if(cart.length === 0){
            cartItems.innerHTML = '<li class="text-center text-muted small">Cart is empty</li>';
        } else {
            cart.forEach(item => {
                const li = document.createElement('li');
                li.classList.add('d-flex','justify-content-between','align-items-center','mb-1');

                li.innerHTML = `
                    <span>${item.name} x ${item.qty}</span>
                    <button class="btn btn-sm btn-danger btn-remove" data-id="${item.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                `;
                cartItems.appendChild(li);
            });
        }

        cartCount.textContent = cart.length;
        addRemoveListeners();
    }

    function addRemoveListeners(){
        const buttons = document.querySelectorAll('.btn-remove');
        buttons.forEach(btn => {
            btn.addEventListener('click', function(){
                const id = parseInt(this.getAttribute('data-id'));
                cart = cart.filter(item => item.id !== id);
                renderCart();
            });
        });
    }

    // Initial render
    renderCart();
</script>
