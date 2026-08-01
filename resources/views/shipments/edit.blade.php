<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">
            Edit Shipment
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-3xl mx-auto bg-white shadow rounded-lg p-6">

            <form action="{{ route('shipments.update',$shipment) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label>Sender</label>
                    <input
                        type="text"
                        name="sender_name"
                        value="{{ old('sender_name',$shipment->sender_name) }}"
                        class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label>Receiver</label>
                    <input
                        type="text"
                        name="receiver_name"
                        value="{{ old('receiver_name',$shipment->receiver_name) }}"
                        class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label>Price</label>
                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        value="{{ old('price',$shipment->price) }}"
                        class="w-full border rounded p-2">
                </div>

                <div class="mb-4">
                    <label>Status</label>

                    <select name="status" class="w-full border rounded p-2">

                        <option value="pending" {{ $shipment->status=='pending'?'selected':'' }}>Pending</option>

                        <option value="assigned" {{ $shipment->status=='assigned'?'selected':'' }}>Assigned</option>

                        <option value="in_transit" {{ $shipment->status=='in_transit'?'selected':'' }}>In Transit</option>

                        <option value="delivered" {{ $shipment->status=='delivered'?'selected':'' }}>Delivered</option>

                    </select>

                </div>

                <button
                    class="bg-blue-600 text-white px-6 py-2 rounded">
                    Update Shipment
                </button>

                <a href="{{ route('shipments.index') }}"
                    class="bg-gray-500 text-white px-6 py-2 rounded">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</x-app-layout>