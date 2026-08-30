<x-app-layout>

```
<x-slot name="header">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Edit Shipment
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Update shipment information and assignment
            </p>
        </div>

        <a href="{{ route('shipments.index') }}"
           class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-xl transition">
            ← Back
        </a>
    </div>
</x-slot>

<div class="min-h-screen bg-slate-50 py-8">

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200
                        text-emerald-700 px-5 py-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif


        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200
                        text-red-700 px-5 py-4 rounded-xl">

                <p class="font-semibold mb-2">
                    Please fix the following errors:
                </p>

                <ul class="list-disc ml-5 space-y-1 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif


        {{-- FORM --}}
        <form action="{{ route('shipments.update', $shipment) }}"
              method="POST"
              class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

            @csrf
            @method('PUT')


            {{-- HEADER --}}
            <div class="px-6 py-5 border-b border-slate-100">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl bg-indigo-50
                                flex items-center justify-center">

                        <span class="text-xl">
                            📦
                        </span>

                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Shipment Information
                        </h3>

                        <p class="text-sm text-slate-500">
                            Tracking:
                            <span class="font-semibold text-indigo-600">
                                {{ $shipment->tracking_number }}
                            </span>
                        </p>
                    </div>

                </div>

            </div>


            {{-- FORM CONTENT --}}
            <div class="p-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                    {{-- TRACKING NUMBER --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Tracking Number
                        </label>

                        <input
                            type="text"
                            name="tracking_number"
                            value="{{ old('tracking_number', $shipment->tracking_number) }}"
                            required
                            class="w-full rounded-xl border-slate-300
                                   focus:border-indigo-500
                                   focus:ring-indigo-500">

                    </div>


                    {{-- PRICE --}}
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Price (DH)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="price"
                            value="{{ old('price', $shipment->price) }}"
                            required
                            class="w-full rounded-xl border-slate-300
                                   focus:border-indigo-500
                                   focus:ring-indigo-500">

                    </div>


                    {{-- SENDER --}}
                    <div class="md:col-span-2">

                        <h4 class="text-base font-bold text-slate-800 mb-4">
                            Sender Information
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Sender Name
                                </label>

                                <input
                                    type="text"
                                    name="sender_name"
                                    value="{{ old('sender_name', $shipment->sender_name) }}"
                                    required
                                    class="w-full rounded-xl border-slate-300
                                           focus:border-indigo-500
                                           focus:ring-indigo-500">
                            </div>


                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Sender Phone
                                </label>

                                <input
                                    type="text"
                                    name="sender_phone"
                                    value="{{ old('sender_phone', $shipment->sender_phone) }}"
                                    required
                                    class="w-full rounded-xl border-slate-300
                                           focus:border-indigo-500
                                           focus:ring-indigo-500">
                            </div>

                        </div>

                    </div>


                    {{-- RECEIVER --}}
                    <div class="md:col-span-2">

                        <h4 class="text-base font-bold text-slate-800 mb-4">
                            Receiver Information
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Receiver Name
                                </label>

                                <input
                                    type="text"
                                    name="receiver_name"
                                    value="{{ old('receiver_name', $shipment->receiver_name) }}"
                                    required
                                    class="w-full rounded-xl border-slate-300
                                           focus:border-indigo-500
                                           focus:ring-indigo-500">
                            </div>


                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Receiver Phone
                                </label>

                                <input
                                    type="text"
                                    name="receiver_phone"
                                    value="{{ old('receiver_phone', $shipment->receiver_phone) }}"
                                    required
                                    class="w-full rounded-xl border-slate-300
                                           focus:border-indigo-500
                                           focus:ring-indigo-500">
                            </div>

                        </div>

                    </div>


                    {{-- PICKUP ADDRESS --}}
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Pickup Address
                        </label>

                        <textarea
                            name="pickup_address"
                            rows="3"
                            required
                            class="w-full rounded-xl border-slate-300
                                   focus:border-indigo-500
                                   focus:ring-indigo-500">{{ old('pickup_address', $shipment->pickup_address) }}</textarea>

                    </div>


                    {{-- DELIVERY ADDRESS --}}
                    <div class="md:col-span-2">

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Delivery Address
                        </label>

                        <textarea
                            name="delivery_address"
                            rows="3"
                            required
                            class="w-full rounded-xl border-slate-300
                                   focus:border-indigo-500
                                   focus:ring-indigo-500">{{ old('delivery_address', $shipment->delivery_address) }}</textarea>

                    </div>


                    {{-- STATUS --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Shipment Status
                        </label>

                        <select
                            name="status"
                            required
                            class="w-full rounded-xl border-slate-300
                                   focus:border-indigo-500
                                   focus:ring-indigo-500">

                            <option value="pending"
                                {{ old('status', $shipment->status) == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="assigned"
                                {{ old('status', $shipment->status) == 'assigned' ? 'selected' : '' }}>
                                Assigned
                            </option>

                            <option value="in_transit"
                                {{ old('status', $shipment->status) == 'in_transit' ? 'selected' : '' }}>
                                In Transit
                            </option>

                            <option value="delivered"
                                {{ old('status', $shipment->status) == 'delivered' ? 'selected' : '' }}>
                                Delivered
                            </option>

                            <option value="cancelled"
                                {{ old('status', $shipment->status) == 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>

                        </select>

                    </div>


                    {{-- DRIVER --}}
                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">
                            Assign Driver
                        </label>

                        <select
                            name="assigned_to"
                            class="w-full rounded-xl border-slate-300
                                   focus:border-indigo-500
                                   focus:ring-indigo-500">

                            <option value="">
                                -- Select Driver --
                            </option>

                            @foreach($drivers as $driver)

                                <option
                                    value="{{ $driver->id }}"
                                    {{ old('assigned_to', $shipment->assigned_to) == $driver->id ? 'selected' : '' }}>

                                    {{ $driver->name }}

                                </option>

                            @endforeach

                        </select>

                        <p class="text-xs text-slate-400 mt-2">
                            Select a livreur responsible for this shipment.
                        </p>

                    </div>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="px-6 py-5 bg-slate-50 border-t border-slate-200
                        flex flex-col sm:flex-row
                        justify-end gap-3">

                <a href="{{ route('shipments.index') }}"
                   class="px-6 py-2.5 rounded-xl
                          bg-white border border-slate-300
                          text-slate-700 font-semibold
                          hover:bg-slate-100 transition
                          text-center">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-xl
                           bg-indigo-600 hover:bg-indigo-700
                           text-white font-semibold
                           shadow-lg shadow-indigo-200
                           transition">

                    Update Shipment

                </button>

            </div>

        </form>

    </div>

</div>
```

</x-app-layout>
