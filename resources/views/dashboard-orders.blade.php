<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Orders Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                {{-- ORDERS TABLE --}}
                <table class="w-full border text-sm mb-12">
                    <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="p-2 border">ID</th>
                        <th class="p-2 border">Customer</th>
                        <th class="p-2 border">Phone</th>
                        <th class="p-2 border">Total</th>
                        <th class="p-2 border">Status</th>
                        <th class="p-2 border">Items</th>
                        <th class="p-2 border">Date</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="p-2 border">{{ $order->ord_id }}</td>

                            <td class="p-2 border">
                                @if($order->details)
                                    {{ $order->details->first_name }} {{ $order->details->last_name }}
                                @else
                                    <span class="text-gray-400">No details</span>
                                @endif
                            </td>

                            <td class="p-2 border">
                                {{ $order->details->phone ?? '-' }}
                            </td>

                            <td class="p-2 border">€ {{ number_format($order->ord_total, 2) }}</td>

                            <td class="p-2 border capitalize">
                                {{ $order->ord_status }}
                            </td>

                            <td class="p-2 border">
                                {{ count($order->items) }} items
                            </td>

                            <td class="p-2 border">
                                {{ $order->ord_date }}
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>


                {{-- PAYMENTS TABLE --}}
                <br>
                <h3 class="font-semibold text-lg text-gray-700 mb-4">Payments</h3>

                <table class="w-full border text-sm">
                    <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="p-2 border">ID</th>
                        <th class="p-2 border">Order ID</th>
                        <th class="p-2 border">Amount</th>
                        <th class="p-2 border">Payment Type</th>
                        <th class="p-2 border">Status</th>
                        <th class="p-2 border">Bank Invoice</th>
                        <th class="p-2 border">Confirmed</th>
                        <th class="p-2 border">Date</th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($payments as $p)
                        <tr>
                            <td class="p-2 border">{{ $p->pay_id }}</td>
                            <td class="p-2 border">{{ $p->pay_ord_id }}</td>
                            <td class="p-2 border">€ {{ number_format($p->pay_amount, 2) }}</td>
                            <td class="p-2 border">{{ $p->pay_type_id }}</td>
                            <td class="p-2 border">{{ $p->pay_status_id }}</td>
                            <td class="p-2 border">{{ $p->pay_invoice_bank_id ?? '-' }}</td>

                            <td class="p-2 border">
                                @if($p->pay_confirm)
                                    <span class="text-green-600 font-semibold">Yes</span>
                                @else
                                    <span class="text-red-600 font-semibold">No</span>
                                @endif
                            </td>

                            <td class="p-2 border">{{ $p->pay_date }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
