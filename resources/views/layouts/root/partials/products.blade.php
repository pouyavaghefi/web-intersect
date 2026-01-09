<section class="section">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Our Featured Services</h2>
            <p class="lead">Browse our most popular digital services and solutions</p>
        </div>

        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">

                        {{-- Only image/title clickable --}}
                        <a href="products/demo/{{ $product->prev_addr }}" style="text-decoration: none;">
                            <img src="{{ asset('products/' . $product->image) }}"
                                 class="product-image"
                                 alt="{{ $product->name }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                                <p class="product-price">${{ number_format($product->price, 2) }}</p>
                            </div>
                        </a>

                        {{-- Buttons outside the <a> to avoid redirect --}}
                        <div class="card-body">
                            <button class="btn btn-primary w-100 add-to-cart"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->name }}"
                                    data-price="{{ $product->price }}"
                                    data-image="{{ asset('products/' . $product->image) }}">
                                Add to Cart
                            </button>

                            <a href="products/demo/{{ $product->prev_addr }}"
                               class="btn btn-outline-info btn-large w-100 btn-block mt-2">
                                Preview
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="/services" class="btn btn-outline-primary">View All Services</a>
        </div>
    </div>
</section>
