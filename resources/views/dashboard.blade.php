@php
    use App\Models\Product;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @php
        $products = Product::where('show', 1)
            ->get()
            ->filter(fn($product) => !owns($product->id));
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($products as $product)
                    <div class="bg-white shadow-lg rounded-lg overflow-hidden hover:shadow-xl transition">

                        <img
                            src="{{ asset('products/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-48 object-cover"
                        >

                        <div class="p-5">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                                {{ $product->name }}
                            </h3>

                            <p class="text-gray-600 text-sm mb-4">
                                {{ $product->description }}
                            </p>

                            <div class="flex items-center justify-between">
                            <span class="text-green-600 font-bold">
                                ${{ number_format($product->price, 2) }}
                            </span>

                                <a href="{{ url('products/demo/' . $product->prev_addr) }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="px-3 py-2 text-sm text-white bg-indigo-600 rounded hover:bg-indigo-700">
                                    View Product
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-500">
                        No products available
                    </div>
                @endforelse

            </div>
        </div>
    </div>

</x-app-layout>
