<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold">
                Shipments
            </h2>

            <a href="{{ route('shipments.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                + New Shipment
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-hidden">

                <table class="w-full">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4 text-left">Tracking</th>
                            <th class="p-4 text-left">Sender</th>
                            <th class="p-4 text-left">Receiver</th>
                            <th class="p-4 text-left">Price</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($shipments as $shipment)

                        <tr class="border-t">

                            <td class="p-4">{{ $shipment->tracking_number }}</td>

                            <td class="p-4">{{ $shipment->sender_name }}</td>

                            <td class="p-4">{{ $shipment->receiver_name }}</td>

                            <td class="p-4">{{ number_format($shipment->price,2) }} DH</td>

                            <td class="p-4">
                                @if($shipment->status=='pending')
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full">Pending</span>

                                @elseif($shipment->status=='assigned')
                                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full">Assigned</span>

                                @elseif($shipment->status=='in_transit')
                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full">In Transit</span>

                                @elseif($shipment->status=='delivered')
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full">Delivered</span>

                                @else
                                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full">Cancelled</span>
                                @endif
                            </td>

                            <td class="p-4 text-center space-x-2">

                                <a href="{{ route('shipments.show',$shipment) }}"
                                   class="bg-blue-500 text-white px-3 py-1 rounded">
                                    Show
                                </a>

                                <a href="{{ route('shipments.edit',$shipment) }}"
                                   class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('shipments.destroy',$shipment) }}"
                                      method="POST"
                                      class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Delete this shipment?')"
                                        class="bg-red-600 text-white px-3 py-1 rounded">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center p-6 text-gray-500">
                                No shipments found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</x-app-layout>