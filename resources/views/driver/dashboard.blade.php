```blade
<x-app-layout>

    <div class="min-h-screen bg-slate-50">

        {{-- HEADER --}}
        <header class="bg-white border-b border-slate-200">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <h1 class="text-3xl font-bold text-slate-800">
                            Driver Dashboard
                        </h1>

                        <p class="text-sm text-slate-500 mt-1">
                            Welcome back, {{ auth()->user()->name }}!
                        </p>
                    </div>

                    <div class="flex items-center gap-3">

                        <a href="{{ route('driver.shipments') }}"
                           class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700
                                  text-white rounded-lg font-semibold transition">
                            My Shipments
                        </a>

                        <div class="w-10 h-10 rounded-full bg-indigo-100
                                    text-indigo-600 flex items-center justify-center
                                    font-bold">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>

                    </div>

                </div>

            </div>

        </header>


        {{-- CONTENT --}}
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">


            {{-- SUCCESS --}}
            @if(session('success'))

                <div class="mb-6 bg-green-50 border border-green-200
                            text-green-700 px-5 py-4 rounded-xl">

                    {{ session('success') }}

                </div>

            @endif


            {{-- ERROR --}}
            @if(session('error'))

                <div class="mb-6 bg-red-50 border border-red-200
                            text-red-700 px-5 py-4 rounded-xl">

                    {{ session('error') }}

                </div>

            @endif


            {{-- STATISTICS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">


                {{-- TOTAL --}}
                <div class="bg-white rounded-2xl border border-slate-200
                            shadow-sm p-6">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-slate-500">
                                Total Shipments
                            </p>

                            <p class="text-3xl font-bold text-slate-800 mt-2">
                                {{ $total }}
                            </p>

                        </div>

                        <div class="w-12 h-12 rounded-xl bg-indigo-50
                                    flex items-center justify-center text-2xl">
                            📦
                        </div>

                    </div>

                </div>


                {{-- ASSIGNED --}}
                <div class="bg-white rounded-2xl border border-slate-200
                            shadow-sm p-6">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-slate-500">
                                Assigned
                            </p>

                            <p class="text-3xl font-bold text-blue-600 mt-2">
                                {{ $assigned }}
                            </p>

                        </div>

                        <div class="w-12 h-12 rounded-xl bg-blue-50
                                    flex items-center justify-center text-2xl">
                            🚚
                        </div>

                    </div>

                </div>


                {{-- IN TRANSIT --}}
                <div class="bg-white rounded-2xl border border-slate-200
                            shadow-sm p-6">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-slate-500">
                                In Transit
                            </p>

                            <p class="text-3xl font-bold text-purple-600 mt-2">
                                {{ $in_transit }}
                            </p>

                        </div>

                        <div class="w-12 h-12 rounded-xl bg-purple-50
                                    flex items-center justify-center text-2xl">
                            🛵
                        </div>

                    </div>

                </div>


                {{-- DELIVERED --}}
                <div class="bg-white rounded-2xl border border-slate-200
                            shadow-sm p-6">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-sm text-slate-500">
                                Delivered
                            </p>

                            <p class="text-3xl font-bold text-green-600 mt-2">
                                {{ $delivered }}
                            </p>

                        </div>

                        <div class="w-12 h-12 rounded-xl bg-green-50
                                    flex items-center justify-center text-2xl">
                            ✅
                        </div>

                    </div>

                </div>

            </div>


            {{-- SHIPMENTS --}}
            <div class="bg-white rounded-2xl border border-slate-200
                        shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-200">

                    <div class="flex flex-col sm:flex-row
                                sm:items-center sm:justify-between gap-3">

                        <div>

                            <h2 class="text-xl font-bold text-slate-800">
                                My Recent Shipments
                            </h2>

                            <p class="text-sm text-slate-500 mt-1">
                                Shipments assigned to you
                            </p>

                        </div>

                        <a href="{{ route('driver.shipments') }}"
                           class="text-sm font-semibold text-indigo-600
                                  hover:text-indigo-800">

                            View all →

                        </a>

                    </div>

                </div>


                <div class="overflow-x-auto">

                    <table class="min-w-full">

                        <thead class="bg-slate-50">

                            <tr>

                                <th class="px-6 py-4 text-left text-xs
                                           font-bold text-slate-500 uppercase">
                                    Tracking
                                </th>

                                <th class="px-6 py-4 text-left text-xs
                                           font-bold text-slate-500 uppercase">
                                    Sender
                                </th>

                                <th class="px-6 py-4 text-left text-xs
                                           font-bold text-slate-500 uppercase">
                                    Receiver
                                </th>

                                <th class="px-6 py-4 text-left text-xs
                                           font-bold text-slate-500 uppercase">
                                    Price
                                </th>

                                <th class="px-6 py-4 text-left text-xs
                                           font-bold text-slate-500 uppercase">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-right text-xs
                                           font-bold text-slate-500 uppercase">
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100">

                            @forelse($shipments->take(5) as $shipment)

                                <tr class="hover:bg-slate-50 transition">


                                    {{-- TRACKING --}}
                                    <td class="px-6 py-5">

                                        <a href="{{ route('shipments.show', $shipment) }}"
                                           class="font-semibold text-indigo-600
                                                  hover:text-indigo-800">

                                            {{ $shipment->tracking_number }}

                                        </a>

                                    </td>


                                    {{-- SENDER --}}
                                    <td class="px-6 py-5">

                                        <div class="font-medium text-slate-700">
                                            {{ $shipment->sender_name }}
                                        </div>

                                        @if($shipment->sender_phone)

                                            <div class="text-xs text-slate-400 mt-1">
                                                {{ $shipment->sender_phone }}
                                            </div>

                                        @endif

                                    </td>


                                    {{-- RECEIVER --}}
                                    <td class="px-6 py-5">

                                        <div class="font-medium text-slate-700">
                                            {{ $shipment->receiver_name }}
                                        </div>

                                        @if($shipment->receiver_phone)

                                            <div class="text-xs text-slate-400 mt-1">
                                                {{ $shipment->receiver_phone }}
                                            </div>

                                        @endif

                                    </td>


                                    {{-- PRICE --}}
                                    <td class="px-6 py-5">

                                        <span class="font-semibold text-slate-700">
                                            {{ number_format($shipment->price, 2) }} DH
                                        </span>

                                    </td>


                                    {{-- STATUS --}}
                                    <td class="px-6 py-5">

                                        @if($shipment->status === 'assigned')

                                            <span class="inline-flex px-3 py-1.5
                                                         rounded-full bg-blue-100
                                                         text-blue-700 text-xs
                                                         font-semibold">
                                                Assigned
                                            </span>

                                        @elseif($shipment->status === 'in_transit')

                                            <span class="inline-flex px-3 py-1.5
                                                         rounded-full bg-purple-100
                                                         text-purple-700 text-xs
                                                         font-semibold">
                                                In Transit
                                            </span>

                                        @elseif($shipment->status === 'delivered')

                                            <span class="inline-flex px-3 py-1.5
                                                         rounded-full bg-green-100
                                                         text-green-700 text-xs
                                                         font-semibold">
                                                Delivered
                                            </span>

                                        @elseif($shipment->status === 'cancelled')

                                            <span class="inline-flex px-3 py-1.5
                                                         rounded-full bg-red-100
                                                         text-red-700 text-xs
                                                         font-semibold">
                                                Cancelled
                                            </span>

                                        @else

                                            <span class="inline-flex px-3 py-1.5
                                                         rounded-full bg-gray-100
                                                         text-gray-700 text-xs
                                                         font-semibold">

                                                {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}

                                            </span>

                                        @endif

                                    </td>


                                    {{-- ACTION --}}
                                    <td class="px-6 py-5 text-right">

                                        @if($shipment->status === 'assigned')

                                            <form method="POST"
                                                  action="{{ route('driver.shipments.status', $shipment) }}"
                                                  class="inline">

                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden"
                                                       name="status"
                                                       value="in_transit">

                                                <button type="submit"
                                                        class="bg-purple-600
                                                               hover:bg-purple-700
                                                               text-white px-4 py-2
                                                               rounded-lg text-sm
                                                               font-semibold">

                                                    Start Delivery

                                                </button>

                                            </form>

                                        @elseif($shipment->status === 'in_transit')

                                            <form method="POST"
                                                  action="{{ route('driver.shipments.status', $shipment) }}"
                                                  class="inline">

                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden"
                                                       name="status"
                                                       value="delivered">

                                                <button type="submit"
                                                        class="bg-green-600
                                                               hover:bg-green-700
                                                               text-white px-4 py-2
                                                               rounded-lg text-sm
                                                               font-semibold">

                                                    Mark Delivered

                                                </button>

                                            </form>

                                        @elseif($shipment->status === 'delivered')

                                            <span class="text-green-600
                                                         font-semibold text-sm">
                                                ✓ Completed
                                            </span>

                                        @else

                                            <span class="text-slate-400 text-sm">
                                                No action
                                            </span>

                                        @endif

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td colspan="6"
                                        class="px-6 py-14 text-center">

                                        <div class="text-5xl mb-4">
                                            📦
                                        </div>

                                        <p class="text-lg font-semibold
                                                  text-slate-700">
                                            No shipments assigned
                                        </p>

                                        <p class="text-sm text-slate-400 mt-1">
                                            You currently have no shipments.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="text-center text-sm text-slate-400 mt-8">

                © {{ date('Y') }} DeliveryHub.
                All rights reserved.

            </div>

        </main>

    </div>

</x-app-layout>
```
