```blade
<x-app-layout>

    <x-slot name="header">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Shipments
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Manage and track all shipments
                </p>
            </div>

            <a href="{{ route('shipments.create') }}"
               class="inline-flex items-center justify-center
                      bg-indigo-600 hover:bg-indigo-700
                      text-white font-semibold
                      px-5 py-2.5 rounded-lg">

                + New Shipment

            </a>

        </div>

    </x-slot>


    <div class="py-8 bg-slate-50 min-h-screen">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


            {{-- Success Message --}}
            @if(session('success'))

                <div class="mb-6 bg-green-100 border border-green-300
                            text-green-700 px-5 py-4 rounded-xl">

                    {{ session('success') }}

                </div>

            @endif


            {{-- Error Message --}}
            @if(session('error'))

                <div class="mb-6 bg-red-100 border border-red-300
                            text-red-700 px-5 py-4 rounded-xl">

                    {{ session('error') }}

                </div>

            @endif


            {{-- Search & Filter --}}
            <div class="bg-white rounded-xl shadow-sm
                        border border-slate-200 p-5 mb-6">

                <form method="GET"
                      action="{{ route('shipments.index') }}">

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">


                        {{-- Search --}}
                        <div class="md:col-span-2">

                            <label class="block text-sm font-semibold
                                          text-slate-700 mb-2">

                                Search

                            </label>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Tracking, sender, receiver, phone..."
                                class="w-full rounded-lg border-slate-300
                                       focus:border-indigo-500
                                       focus:ring-indigo-500"
                            >

                        </div>


                        {{-- Status --}}
                        <div>

                            <label class="block text-sm font-semibold
                                          text-slate-700 mb-2">

                                Status

                            </label>

                            <select
                                name="status"
                                class="w-full rounded-lg border-slate-300
                                       focus:border-indigo-500
                                       focus:ring-indigo-500"
                            >

                                <option value="">
                                    All Status
                                </option>

                                <option value="pending"
                                    {{ request('status') === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="assigned"
                                    {{ request('status') === 'assigned' ? 'selected' : '' }}>
                                    Assigned
                                </option>

                                <option value="in_transit"
                                    {{ request('status') === 'in_transit' ? 'selected' : '' }}>
                                    In Transit
                                </option>

                                <option value="delivered"
                                    {{ request('status') === 'delivered' ? 'selected' : '' }}>
                                    Delivered
                                </option>

                                <option value="cancelled"
                                    {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>

                            </select>

                        </div>


                        {{-- Buttons --}}
                        <div class="flex items-end gap-2">

                            <button
                                type="submit"
                                class="flex-1 bg-indigo-600
                                       hover:bg-indigo-700
                                       text-white font-semibold
                                       px-4 py-2.5 rounded-lg"
                            >

                                Search

                            </button>

                            <a
                                href="{{ route('shipments.index') }}"
                                class="bg-slate-500 hover:bg-slate-600
                                       text-white font-semibold
                                       px-4 py-2.5 rounded-lg"
                            >

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>


            {{-- Results --}}
            <div class="bg-white rounded-xl shadow-sm
                        border border-slate-200 overflow-hidden">


                {{-- Table Header --}}
                <div class="px-6 py-5 border-b border-slate-200">

                    <div class="flex items-center justify-between">

                        <div>

                            <h3 class="text-lg font-bold text-slate-800">
                                All Shipments
                            </h3>

                            <p class="text-sm text-slate-500 mt-1">

                                {{ $shipments->count() }}
                                shipment(s) found

                            </p>

                        </div>

                    </div>

                </div>


                {{-- Table --}}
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
                                    Driver
                                </th>

                                <th class="px-6 py-4 text-left text-xs
                                           font-bold text-slate-500 uppercase">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-right text-xs
                                           font-bold text-slate-500 uppercase">
                                    Actions
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100">

                            @forelse($shipments as $shipment)

                                <tr class="hover:bg-slate-50">


                                    {{-- Tracking --}}
                                    <td class="px-6 py-5">

                                        <a
                                            href="{{ route('shipments.show', $shipment) }}"
                                            class="font-semibold text-indigo-600
                                                   hover:text-indigo-800"
                                        >

                                            {{ $shipment->tracking_number }}

                                        </a>

                                    </td>


                                    {{-- Sender --}}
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


                                    {{-- Receiver --}}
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


                                    {{-- Price --}}
                                    <td class="px-6 py-5">

                                        <span class="font-semibold text-slate-700">

                                            {{ number_format($shipment->price, 2) }}
                                            DH

                                        </span>

                                    </td>


                                    {{-- Driver --}}
                                    <td class="px-6 py-5">

                                        @if($shipment->driver)

                                            <div class="flex items-center gap-2">

                                                <div class="w-8 h-8 rounded-full
                                                            bg-blue-100 text-blue-600
                                                            flex items-center
                                                            justify-center
                                                            font-bold">

                                                    {{ strtoupper(substr($shipment->driver->name, 0, 1)) }}

                                                </div>

                                                <span class="text-sm font-medium">

                                                    {{ $shipment->driver->name }}

                                                </span>

                                            </div>

                                        @else

                                            <span class="text-sm text-slate-400">
                                                Not Assigned
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Status --}}
                                    <td class="px-6 py-5">

                                        @if($shipment->status === 'pending')

                                            <span class="inline-flex px-3 py-1
                                                         rounded-full text-xs
                                                         font-semibold
                                                         bg-yellow-100
                                                         text-yellow-800">

                                                Pending

                                            </span>

                                        @elseif($shipment->status === 'assigned')

                                            <span class="inline-flex px-3 py-1
                                                         rounded-full text-xs
                                                         font-semibold
                                                         bg-blue-100
                                                         text-blue-800">

                                                Assigned

                                            </span>

                                        @elseif($shipment->status === 'in_transit')

                                            <span class="inline-flex px-3 py-1
                                                         rounded-full text-xs
                                                         font-semibold
                                                         bg-purple-100
                                                         text-purple-800">

                                                In Transit

                                            </span>

                                        @elseif($shipment->status === 'delivered')

                                            <span class="inline-flex px-3 py-1
                                                         rounded-full text-xs
                                                         font-semibold
                                                         bg-green-100
                                                         text-green-800">

                                                Delivered

                                            </span>

                                        @elseif($shipment->status === 'cancelled')

                                            <span class="inline-flex px-3 py-1
                                                         rounded-full text-xs
                                                         font-semibold
                                                         bg-red-100
                                                         text-red-800">

                                                Cancelled

                                            </span>

                                        @endif

                                    </td>


                                    {{-- Actions --}}
                                    <td class="px-6 py-5">

                                        <div class="flex justify-end gap-2">


                                            {{-- Show --}}
                                            <a
                                                href="{{ route('shipments.show', $shipment) }}"
                                                class="bg-blue-500 hover:bg-blue-600
                                                       text-white px-3 py-1.5
                                                       rounded-lg text-sm"
                                            >

                                                Show

                                            </a>


                                            {{-- Edit --}}
                                            <a
                                                href="{{ route('shipments.edit', $shipment) }}"
                                                class="bg-yellow-500 hover:bg-yellow-600
                                                       text-white px-3 py-1.5
                                                       rounded-lg text-sm"
                                            >

                                                Edit

                                            </a>


                                            {{-- Delete --}}
                                            <form
                                                action="{{ route('shipments.destroy', $shipment) }}"
                                                method="POST"
                                                class="inline"
                                            >

                                                @csrf

                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    onclick="return confirm('Delete this shipment?')"
                                                    class="bg-red-600 hover:bg-red-700
                                                           text-white px-3 py-1.5
                                                           rounded-lg text-sm"
                                                >

                                                    Delete

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>


                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        class="px-6 py-12 text-center"
                                    >

                                        <div class="text-4xl mb-3">
                                            📦
                                        </div>

                                        <p class="text-lg font-semibold
                                                  text-slate-700">

                                            No shipments found

                                        </p>

                                        <p class="text-sm text-slate-400 mt-1">

                                            Try changing your search or filter.

                                        </p>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Footer --}}
                <div class="px-6 py-4 border-t border-slate-200
                            flex justify-between items-center">

                    <span class="text-sm text-slate-500">

                        {{ $shipments->count() }} result(s)

                    </span>

                    <a
                        href="{{ route('shipments.create') }}"
                        class="text-sm font-semibold text-indigo-600
                               hover:text-indigo-800"
                    >

                        + Create Shipment

                    </a>

                </div>

            </div>


            {{-- Footer --}}
            <div class="text-center text-sm text-slate-400 mt-8">

                © {{ date('Y') }} DeliveryHub.
                All rights reserved.

            </div>

        </div>

    </div>

</x-app-layout>
```
