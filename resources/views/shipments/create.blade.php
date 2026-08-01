<x-app-layout>

    <x-slot name="header">
        <h2 class="text-2xl font-bold">
            Nouvelle Expédition
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8">

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('shipments.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
            @csrf

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2">Tracking Number</label>
                    <input type="text" name="tracking_number" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-2">Price</label>
                    <input type="number" step="0.01" name="price" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-2">Sender Name</label>
                    <input type="text" name="sender_name" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-2">Sender Phone</label>
                    <input type="text" name="sender_phone" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-2">Receiver Name</label>
                    <input type="text" name="receiver_name" class="w-full border rounded p-2" required>
                </div>

                <div>
                    <label class="block mb-2">Receiver Phone</label>
                    <input type="text" name="receiver_phone" class="w-full border rounded p-2" required>
                </div>

                <div class="col-span-2">
                    <label class="block mb-2">Pickup Address</label>
                    <textarea name="pickup_address" class="w-full border rounded p-2" rows="3" required></textarea>
                </div>

                <div class="col-span-2">
                    <label class="block mb-2">Delivery Address</label>
                    <textarea name="delivery_address" class="w-full border rounded p-2" rows="3" required></textarea>
                </div>

                <div>
                    <label class="block mb-2">Status</label>

                    <select name="status" class="w-full border rounded p-2">
                        <option value="pending">Pending</option>
                        <option value="assigned">Assigned</option>
                        <option value="in_transit">In Transit</option>
                        <option value="delivered">Delivered</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

            </div>

            <div class="mt-6">
                <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Enregistrer
                </button>
            </div>

        </form>

    </div>

</x-app-layout>