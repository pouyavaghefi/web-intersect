<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Dashboard\DashboardController;

Route::get('/', function () {
    $products = \App\Models\Product::where('show',1)->get();
    $sliders = \App\Models\Slider::all();

    return view('plans.membership', compact('products','sliders'));
});

Route::prefix('products')->group(function () {

    Route::get('/', function () {
        $products = \App\Models\Product::where('show', 1)->get();
        $sliders  = \App\Models\Slider::all();

        return view('plans.membership', compact('products', 'sliders'));
    })->name('products.show');

    Route::get('/demo/{prev_addr}', function ($prev_addr) {
        $product = \App\Models\Product::where('prev_addr', $prev_addr)
            ->where('show', 1)
            ->firstOrFail();

        if ($product->image === 'file-manager.jpg') {
            return view('services.file-manager', compact('product'));
        }

        abort(404);
    })->name('products.demo');

});

Route::get('/user/logout',function(){
    \Illuminate\Support\Facades\Auth::logout();

    return redirect('/');
});

Route::get('/checkout',function(){
    return view('plans.checkout');
})->name('checkout')->middleware('auth');

Route::post('/checkout/update', function(Request $request) {
    $user = auth()->user();

    $validated = $request->validate([
        'firstName' => 'required|string|max:255',
        'lastName'  => 'nullable|string|max:255',
        'email'     => 'required|email|max:255',
        'phone'     => 'required|string|max:20',
    ]);

    $user->update([
        'name'      => $validated['firstName'],
        'last_name' => $validated['lastName'] ?? null,
        'email'     => $validated['email'],
        'phone'     => $validated['phone'] ?? null,
    ]);

    return redirect()->back()->with('success', 'Profile updated successfully.');
})->name('checkout.update')->middleware('auth');

Route::post('/payment/new', function(Request $request) {

    $user = auth()->user();
    $cartItems = $request->cart ?? [];

    if (empty($cartItems)) {
        return response()->json([
            'success' => false,
            'message' => 'Cart is empty.'
        ]);
    }

    // Validate customer info
    $validated = $request->validate([
        'firstName' => 'required|string|max:255',
        'lastName'  => 'nullable|string|max:255',
        'email'     => 'required|email|max:255',
        'phone'     => 'nullable|string|max:20',
    ]);

    DB::beginTransaction();
    try {
        // 1. Store cart items
        $cartId = DB::table('carts')->insertGetId([
            'crt_usr_id'      => $user->id,
            'crt_session_id'  => session()->getId(),
            'crt_content'     => json_encode($cartItems),
            'crt_send_type'   => 0,
            'crt_completed'   => 0,
            'crt_items_count' => count($cartItems),
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        // Calculate total amount
        $total = array_sum(array_column($cartItems, 'price'));

        // 2. Create order
        $orderId = DB::table('orders')->insertGetId([
            'ord_date'       => Carbon::now()->format('Y-m-d'),
            'ord_total'      => $total,
            'ord_status'     => 'pending',
            'ord_creator_id' => $user->id,
            'ord_data'       => json_encode($cartItems),
            'ord_cart_type'  => 'default',
            'ord_cart_id'    => $cartId,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        // 3. Save customer info in order_details table
        DB::table('order_details')->insert([
            'od_order_id' => $orderId,
            'first_name'  => $validated['firstName'],
            'last_name'   => $validated['lastName'] ?? null,
            'email'       => $validated['email'],
            'phone'       => $validated['phone'] ?? null,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        // 4. Populate order_items table
        foreach ($cartItems as $item) {
            DB::table('order_items')->insert([
                'order_id'     => $orderId,
                'product_id'   => $item['id'],
                'product_name' => $item['name'],
                'price'        => $item['price'],
                'quantity'     => $item['quantity'] ?? 1,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }

        // ورود به درگاه =  181
        // تایید پرداخت = 182
        // انصراف از درگاه = 183

        // 5. Create payment record
        $payId = DB::table('payments')->insertGetId([
            'pay_type_id'    => 1, // example: 1 = online
            'pay_date'       => Carbon::now()->format('Y-m-d'),
            'pay_amount'     => $total,
            'pay_status_id'  => 181, // entering payment gateway
            'pay_confirm'    => 0,
            'pay_creator_id' => $user->id,
            'pay_ord_id'     => $orderId,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        DB::commit();

        return response()->json([
            'success'      => true,
            'redirect_url' => route('gateway.start', ['payment' => $payId])
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Payment initialization failed. ' . $e->getMessage()
        ]);
    }
})->name('payment.start')->middleware('auth');

Route::get('/gateway/{payment}', function($paymentId){
    // Example: show payment gateway page
    return "Redirecting to payment gateway for payment ID: $paymentId";
})->name('gateway.start')->middleware('auth');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',

])->group(function () {
    Route::get('/panel',[DashboardController::class,'index'])->name('dashboard');
    Route::get('/panel/orders',[DashboardController::class,'orders'])->name('dashboard');
});

require __DIR__ . '/chat.php';
require __DIR__ . '/files.php';
