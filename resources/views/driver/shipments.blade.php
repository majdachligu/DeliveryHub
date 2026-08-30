```blade
<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    My Shipments
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Manage shipments assigned to you
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg">
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-slate-50 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Success message --}}
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-300
                            text-green-700 px-5 py-4 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error message --}}
            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-300
                            text-red-700 px-5 py-4 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation errors --}}
            @if($errors->any())
                <div class="mb-6 bg-red-100 border border-red-300
                            text-red-700 px-5 py-4 rounded-xl">

                    <ul class="list-disc ml-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <p class="text-sm text-slate-500">
                        Total
                    </p>

                    <p class="text-3xl font-bold text-slate-800 mt-2">
                        {{ $shipments->count() }}
                    </p>
                </div>


                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <p class="text-sm text-slate-500">
                        Assigned
                    </p>

                    <p class="text-3xl font-bold text-blue-600 mt-2">
                        {{ $shipments->where('status', 'assigned')->count() }}
                    </p>
                </div>


                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <p class="text-sm text-slate-500">
                        In Transit
                    </p>

                    <p class="text-3xl font-bold text-purple-600 mt-2">
                        {{ $shipments->where('status', 'in_transit')->count() }}
                    </p>
                </div>


                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <p class="text-sm text-slate-500">
                        Delivered
                    </p>

                    <p class="text-3xl font-bold text-green-600 mt-2">
                        {{ $shipments->where('status', 'delivered')->count() }}
                    </p>
                </div>

            </div>


            {{-- Shipments table --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-200">

                    <h3 class="text-lg font-bold text-slate-800">
                        Assigned Shipments
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Shipments currently assigned to you
                    </p>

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

                            @forelse($shipments as $shipment)

                                <tr class="hover:bg-slate-50">

                                    {{-- Tracking --}}
                                    <td class="px-6 py-5">

                                        <a href="{{ route('shipments.show', $shipment) }}"
                                           class="font-semibold text-indigo-600 hover:text-indigo-800">

                                            {{ $shipment->tracking_number }}

                                        </a>

                                    </td>


                                    {{-- Sender --}}
                                    <td class="px-6 py-5">

                                        <p class="font-medium text-slate-700">
                                            {{ $shipment->sender_name }}
                                        </p>

                                        @if($shipment->sender_phone)
                                            <p class="text-xs text-slate-400">
                                                {{ $shipment->sender_phone }}
                                            </p>
                                        @endif

                                    </td>


                                    {{-- Receiver --}}
                                    <td class="px-6 py-5">

                                        <p class="font-medium text-slate-700">
                                            {{ $shipment->receiver_name }}
                                        </p>

                                        @if($shipment->receiver_phone)
                                            <p class="text-xs text-slate-400">
                                                {{ $shipment->receiver_phone }}
                                            </p>
                                        @endif

                                    </td>


                                    {{-- Price --}}
                                    <td class="px-6 py-5">

                                        <span class="font-semibold text-slate-700">
                                            {{ number_format($shipment->price, 2) }} DH
                                        </span>

                                    </td>


                                    {{-- Status --}}
                                    <td class="px-6 py-5">

                                        @if($shipment->status === 'assigned')

                                            <span class="px-3 py-1.5 rounded-full
                                                         bg-blue-100 text-blue-700
                                                         text-xs font-semibold">
                                                Assigned
                                            </span>

                                        @elseif($shipment->status === 'in_transit')

                                            <span class="px-3 py-1.5 rounded-full
                                                         bg-purple-100 text-purple-700
                                                         text-xs font-semibold">
                                                In Transit
                                            </span>

                                        @elseif($shipment->status === 'delivered')

                                            <span class="px-3 py-1.5 rounded-full
                                                         bg-green-100 text-green-700
                                                         text-xs font-semibold">
                                                Delivered
                                            </span>

                                        @elseif($shipment->status === 'cancelled')

                                            <span class="px-3 py-1.5 rounded-full
                                                         bg-red-100 text-red-700
                                                         text-xs font-semibold">
                                                Cancelled
                                            </span>

                                        @else

                                            <span class="px-3 py-1.5 rounded-full
                                                         bg-gray-100 text-gray-700
                                                         text-xs font-semibold">
                                                {{ ucfirst($shipment->status) }}
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Action --}}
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
                                                        class="bg-purple-600 hover:bg-purple-700
                                                               text-white px-4 py-2 rounded-lg
                                                               text-sm font-semibold">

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
                                                        class="bg-green-600 hover:bg-green-700
                                                               text-white px-4 py-2 rounded-lg
                                                               text-sm font-semibold">

                                                    Mark Delivered

                                                </button>

                                            </form>

                                        @elseif($shipment->status === 'delivered')

                                            <span class="text-green-600 font-semibold text-sm">
                                                ✓ Completed
                                            </span>

                                        @elseif($shipment->status === 'cancelled')

                                            <span class="text-red-500 font-semibold text-sm">
                                                Cancelled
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
                                        class="px-6 py-12 text-center">

                                        <div class="text-5xl mb-3">
                                            📦
                                        </div>

                                        <p class="text-lg font-semibold text-slate-700">
                                            No shipments assigned
                                        </p>

                                        <p class="text-sm text-slate-400 mt-1">
                                            You currently have no shipments to deliver.
                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            <div class="text-center text-sm text-slate-400 mt-8">
                © {{ date('Y') }} DeliveryHub. All rights reserved.
            </div>

        </div>

    </div>

</x-app-layout>
```
