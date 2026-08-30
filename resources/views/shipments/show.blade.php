<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">
            Shipment Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6">

            <div class="grid grid-cols-2 gap-6">

                <div>
                    <strong>Tracking Number</strong>
                    <p>{{ $shipment->tracking_number }}</p>
                </div>

                <div>
                    <strong>Status</strong>
                    <p>{{ ucfirst(str_replace('_', ' ', $shipment->status)) }}</p>
                </div>

                <div>
                    <strong>Sender Name</strong>
                    <p>{{ $shipment->sender_name }}</p>
                </div>

                <div>
                    <strong>Sender Phone</strong>
                    <p>{{ $shipment->sender_phone }}</p>
                </div>

                <div>
                    <strong>Receiver Name</strong>
                    <p>{{ $shipment->receiver_name }}</p>
                </div>

                <div>
                    <strong>Receiver Phone</strong>
                    <p>{{ $shipment->receiver_phone }}</p>
                </div>

                <div>
                    <strong>Pickup Address</strong>
                    <p>{{ $shipment->pickup_address }}</p>
                </div>

                <div>
                    <strong>Delivery Address</strong>
                    <p>{{ $shipment->delivery_address }}</p>
                </div>

                <div>
                    <strong>Price</strong>
                    <p>{{ number_format($shipment->price, 2) }} DH</p>
                </div>

                <div>
                    <strong>Driver</strong>

                    <p>
                        @if($shipment->driver)
                            {{ $shipment->driver->name }}
                        @else
                            <span class="text-gray-500">Not Assigned</span>
                        @endif
                    </p>
                </div>

                <div>
                    <strong>Created At</strong>
                    <p>{{ $shipment->created_at->format('d/m/Y H:i') }}</p>
                </div>

            </div>

            <div class="mt-8 flex gap-3">

                <a href="{{ route('shipments.edit', $shipment) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded">
                    Edit
                </a>

                <a href="{{ route('shipments.index') }}"
                   class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded">
                    Back
                </a>

            </div>

        </div>
    </div>

</x-app-layout>