@php
    use App\Models\Product;
    use Illuminate\Support\Facades\Auth;

    $url = config('app.url');

    // Map prev_addr to routes
    $routeMap = [
        'chat-room' => $url.'/',
        'file-manager-social-network' => $url.'/file-manager/home',
        'resume-maker' => $url.'/resumes',
        'survey-builder' => $url.'/surveys',
        'code-reminder' => $url.'/codes',
        // add more mappings as needed
    ];

    // Get all products the user owns
    $ownedProducts = Product::where('show', 1)
        ->get()
        ->filter(fn($product) => owns($product->id));
@endphp

<nav x-data="{ open: @entangle('open') }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Left Logo -->
            <div class="flex items-center">
                <a href="/" class="text-2xl font-bold text-gray-800">
                    WebTools
                </a>
            </div>

            <!-- Desktop Links -->
            <div class="hidden sm:flex sm:items-center sm:ml-10 space-x-4">
                <a href="{{ route('dashboard') }}"
                   class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                    Dashboard
                </a>

                @foreach($ownedProducts as $product)
                    @php
                        $productUrl = $routeMap[$product->prev_addr] ?? $url.'/products/demo/'.$product->prev_addr;
                    @endphp
                    <a href="{{ $productUrl }}"
                       class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        {{ $product->name }}
                    </a>
                @endforeach
            </div>

            <!-- Right User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <div class="relative" x-data="{ dropdownOpen: false }">
                    <button @click="dropdownOpen = !dropdownOpen"
                            class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                  clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div x-show="dropdownOpen" @click.away="dropdownOpen = false"
                         class="absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-md py-1 z-50">
                        <a href="{{ route('profile.show') }}"
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Mobile Hamburger -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = !open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }"
                              class="inline-flex" stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open }"
                              class="hidden" stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                Dashboard
            </a>

            @foreach($ownedProducts as $product)
                @php
                    $productUrl = $routeMap[$product->prev_addr] ?? $url.'/products/demo/'.$product->prev_addr;
                @endphp
                <a href="{{ $productUrl }}"
                   class="block px-3 py-2 text-base font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50">
                    {{ $product->name }}
                </a>
            @endforeach

            <a href="{{ route('profile.show') }}"
               class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:bg-gray-50">
                Profile
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left px-3 py-2 text-base font-medium text-gray-700 hover:bg-gray-50">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
