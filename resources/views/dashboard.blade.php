<x-app-layout>

    <div class="min-h-screen bg-slate-50">

        <div class="flex">

            {{-- ================= SIDEBAR ================= --}}
            <aside class="hidden lg:flex lg:w-64 min-h-screen bg-white border-r border-slate-200 flex-col">

                {{-- Logo --}}
                <div class="h-20 flex items-center px-7 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-200">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 8h14M5 12h14M5 16h14"/>
                            </svg>
                        </div>

                        <span class="text-xl font-bold text-slate-800">
                            Delivery<span class="text-indigo-600">Hub</span>
                        </span>
                    </div>
                </div>


                {{-- Navigation --}}
                <nav class="flex-1 px-4 py-6">

                    {{-- Dashboard --}}
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl
                              bg-indigo-50 text-indigo-600 font-semibold mb-2">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1"/>
                        </svg>

                        Dashboard
                    </a>


                    <p class="px-4 mt-8 mb-3 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        Management
                    </p>


                    {{-- Shipments --}}
                    <a href="{{ route('shipments.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl
                              text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 17h6m-8 4h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>

                        Shipments
                    </a>


                    {{-- Users --}}
                    @if(Route::has('users.index'))
                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl
                                  text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-8a4 4 0 110 8 4 4 0 010-8zm6 4a3 3 0 10-6 0"/>
                            </svg>

                            Users
                        </a>
                    @endif


                    <p class="px-4 mt-8 mb-3 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        Settings
                    </p>


                    {{-- Profile --}}
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl
                              text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>

                        Profile
                    </a>

                </nav>


                {{-- Logout --}}
                <div class="p-4 border-t border-slate-100">

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl
                                       text-slate-600 hover:bg-red-50 hover:text-red-600 transition">

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                            </svg>

                            Logout
                        </button>

                    </form>

                </div>

            </aside>



            {{-- ================= MAIN ================= --}}
            <main class="flex-1 min-w-0">


                {{-- HEADER --}}
                <header class="bg-white border-b border-slate-200">

                    <div class="px-6 lg:px-10 py-5">

                        <div class="flex flex-col md:flex-row md:items-center
                                    md:justify-between gap-4">

                            <div>
                                <h1 class="text-2xl lg:text-3xl font-bold text-slate-800">
                                    Dashboard
                                </h1>

                                <p class="text-sm text-slate-500 mt-1">
                                    Welcome back, {{ Auth::user()->name }}!
                                    Here's what's happening with your deliveries.
                                </p>
                            </div>


                            <div class="flex items-center gap-4">

                                {{-- Search --}}
                                <div class="hidden md:flex items-center bg-slate-50
                                            border border-slate-200 rounded-xl px-4 py-2.5">

                                    <svg class="w-5 h-5 text-slate-400 mr-2"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"/>

                                    </svg>

                                    <input type="text"
                                           placeholder="Search shipments..."
                                           class="border-0 bg-transparent focus:ring-0
                                                  text-sm w-48">

                                </div>


                                {{-- User --}}
                                <div class="flex items-center gap-3">

                                    <div class="w-10 h-10 rounded-full bg-indigo-100
                                                text-indigo-600 flex items-center
                                                justify-center font-bold">

                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                                    </div>

                                    <div class="hidden sm:block">

                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ Auth::user()->name }}
                                        </p>

                                        <p class="text-xs text-indigo-500">
                                            Admin
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </header>



                {{-- CONTENT --}}
                <div class="p-6 lg:p-10">


                    {{-- ================= STATISTICS ================= --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5 mb-8">


                        {{-- USERS --}}
                        <div class="bg-white rounded-2xl border border-slate-100
                                    p-6 shadow-sm hover:shadow-md transition">

                            <div class="flex items-center justify-between">

                                <div class="w-12 h-12 rounded-xl bg-indigo-50
                                            flex items-center justify-center">

                                    <svg class="w-6 h-6 text-indigo-600"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m4-8a4 4 0 110 8 4 4 0 010-8zm6 4a3 3 0 10-6 0"/>

                                    </svg>

                                </div>

                            </div>

                            <p class="text-sm text-slate-500 mt-5">
                                Users
                            </p>

                            <h3 class="text-3xl font-bold text-slate-800 mt-1">
                                {{ $users }}
                            </h3>

                            <p class="text-xs text-slate-400 mt-1">
                                Registered users
                            </p>

                        </div>



                        {{-- SHIPMENTS --}}
                        <div class="bg-white rounded-2xl border border-slate-100
                                    p-6 shadow-sm hover:shadow-md transition">

                            <div class="w-12 h-12 rounded-xl bg-blue-50
                                        flex items-center justify-center">

                                <svg class="w-6 h-6 text-blue-600"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 10l-8-4V7m8 14V11m0 0L4 7m8 4l8-4"/>

                                </svg>

                            </div>

                            <p class="text-sm text-slate-500 mt-5">
                                Shipments
                            </p>

                            <h3 class="text-3xl font-bold text-slate-800 mt-1">
                                {{ $total }}
                            </h3>

                            <p class="text-xs text-slate-400 mt-1">
                                Total shipments
                            </p>

                        </div>



                        {{-- REVENUE --}}
                        <div class="bg-white rounded-2xl border border-slate-100
                                    p-6 shadow-sm hover:shadow-md transition">

                            <div class="w-12 h-12 rounded-xl bg-emerald-50
                                        flex items-center justify-center">

                                <svg class="w-6 h-6 text-emerald-600"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 8c-3 0-5 1.5-5 3.5S9 15 12 15s5 1.5 5 3.5S15 22 12 22m0-20v20"/>

                                </svg>

                            </div>

                            <p class="text-sm text-slate-500 mt-5">
                                Revenue
                            </p>

                            <h3 class="text-2xl font-bold text-emerald-600 mt-1">
                                {{ number_format($revenue, 2) }} DH
                            </h3>

                            <p class="text-xs text-slate-400 mt-1">
                                Total revenue
                            </p>

                        </div>



                        {{-- DELIVERED --}}
                        <div class="bg-white rounded-2xl border border-slate-100
                                    p-6 shadow-sm hover:shadow-md transition">

                            <div class="w-12 h-12 rounded-xl bg-amber-50
                                        flex items-center justify-center">

                                <svg class="w-6 h-6 text-amber-500"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>

                                </svg>

                            </div>

                            <p class="text-sm text-slate-500 mt-5">
                                Delivered
                            </p>

                            <h3 class="text-3xl font-bold text-slate-800 mt-1">
                                {{ $delivered }}
                            </h3>

                            <p class="text-xs text-slate-400 mt-1">
                                Delivered shipments
                            </p>

                        </div>



                        {{-- PENDING --}}
                        <div class="bg-white rounded-2xl border border-slate-100
                                    p-6 shadow-sm hover:shadow-md transition">

                            <div class="w-12 h-12 rounded-xl bg-purple-50
                                        flex items-center justify-center">

                                <svg class="w-6 h-6 text-purple-600"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>

                                </svg>

                            </div>

                            <p class="text-sm text-slate-500 mt-5">
                                Pending
                            </p>

                            <h3 class="text-3xl font-bold text-slate-800 mt-1">
                                {{ $pending }}
                            </h3>

                            <p class="text-xs text-slate-400 mt-1">
                                Pending shipments
                            </p>

                        </div>

                    </div>



                    {{-- ================= SHIPMENTS TABLE ================= --}}
                    <div class="bg-white rounded-2xl border border-slate-100
                                shadow-sm overflow-hidden">


                        {{-- TABLE HEADER --}}
                        <div class="p-6 border-b border-slate-100">

                            <div class="flex flex-col md:flex-row
                                        md:items-center md:justify-between gap-4">

                                <div>

                                    <h2 class="text-xl font-bold text-slate-800">
                                        Shipments
                                    </h2>

                                    <p class="text-sm text-slate-500 mt-1">
                                        Manage and track all shipments
                                    </p>

                                </div>


                                <div class="flex items-center gap-3">

                                    {{-- Filter --}}
                                    <select
                                        class="rounded-xl border-slate-200 text-sm
                                               focus:border-indigo-500
                                               focus:ring-indigo-500">

                                        <option>All Status</option>
                                        <option>Pending</option>
                                        <option>Assigned</option>
                                        <option>In Transit</option>
                                        <option>Delivered</option>
                                        <option>Cancelled</option>

                                    </select>


                                    {{-- New Shipment --}}
                                    <a href="{{ route('shipments.create') }}"
                                       class="inline-flex items-center gap-2
                                              bg-indigo-600 hover:bg-indigo-700
                                              text-white font-semibold
                                              px-5 py-2.5 rounded-xl
                                              shadow-lg shadow-indigo-200
                                              transition">

                                        <span class="text-xl">+</span>
                                        New Shipment

                                    </a>

                                </div>

                            </div>

                        </div>



                        {{-- TABLE --}}
                        <div class="overflow-x-auto">

                            <table class="min-w-full">

                                <thead class="bg-slate-50">

                                    <tr class="text-left">

                                        <th class="px-6 py-4 text-xs font-bold
                                                   text-slate-500 uppercase">
                                            Tracking
                                        </th>

                                        <th class="px-6 py-4 text-xs font-bold
                                                   text-slate-500 uppercase">
                                            Sender
                                        </th>

                                        <th class="px-6 py-4 text-xs font-bold
                                                   text-slate-500 uppercase">
                                            Receiver
                                        </th>

                                        <th class="px-6 py-4 text-xs font-bold
                                                   text-slate-500 uppercase">
                                            Driver
                                        </th>

                                        <th class="px-6 py-4 text-xs font-bold
                                                   text-slate-500 uppercase">
                                            Price
                                        </th>

                                        <th class="px-6 py-4 text-xs font-bold
                                                   text-slate-500 uppercase">
                                            Status
                                        </th>

                                        <th class="px-6 py-4 text-xs font-bold
                                                   text-slate-500 uppercase text-right">
                                            Actions
                                        </th>

                                    </tr>

                                </thead>


                                <tbody class="divide-y divide-slate-100">

                                    @forelse($latestShipments as $shipment)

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

                                                <div class="flex items-center gap-3">

                                                    <div class="w-9 h-9 rounded-full
                                                                bg-indigo-100 text-indigo-600
                                                                flex items-center justify-center
                                                                font-semibold">

                                                        {{ strtoupper(substr($shipment->sender_name, 0, 1)) }}

                                                    </div>

                                                    <div>

                                                        <p class="font-medium text-slate-700">
                                                            {{ $shipment->sender_name }}
                                                        </p>

                                                        @if($shipment->sender_phone)
                                                            <p class="text-xs text-slate-400">
                                                                {{ $shipment->sender_phone }}
                                                            </p>
                                                        @endif

                                                    </div>

                                                </div>

                                            </td>



                                            {{-- RECEIVER --}}
                                            <td class="px-6 py-5">

                                                <div class="flex items-center gap-3">

                                                    <div class="w-9 h-9 rounded-full
                                                                bg-emerald-100 text-emerald-600
                                                                flex items-center justify-center
                                                                font-semibold">

                                                        {{ strtoupper(substr($shipment->receiver_name, 0, 1)) }}

                                                    </div>

                                                    <div>

                                                        <p class="font-medium text-slate-700">
                                                            {{ $shipment->receiver_name }}
                                                        </p>

                                                        @if($shipment->receiver_phone)
                                                            <p class="text-xs text-slate-400">
                                                                {{ $shipment->receiver_phone }}
                                                            </p>
                                                        @endif

                                                    </div>

                                                </div>

                                            </td>



                                            {{-- DRIVER --}}
                                            <td class="px-6 py-5">

                                                @if($shipment->driver)

                                                    <div class="flex items-center gap-2">

                                                        <div class="w-9 h-9 rounded-full
                                                                    bg-blue-100 text-blue-600
                                                                    flex items-center justify-center
                                                                    font-semibold">

                                                            {{ strtoupper(substr($shipment->driver->name, 0, 1)) }}

                                                        </div>

                                                        <span class="text-sm font-medium text-slate-700">
                                                            {{ $shipment->driver->name }}
                                                        </span>

                                                    </div>

                                                @else

                                                    <span class="text-sm text-slate-400">
                                                        Not Assigned
                                                    </span>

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

                                                @php

                                                    $statusClasses = [
                                                        'pending' => 'bg-amber-50 text-amber-700',
                                                        'assigned' => 'bg-blue-50 text-blue-700',
                                                        'in_transit' => 'bg-purple-50 text-purple-700',
                                                        'delivered' => 'bg-emerald-50 text-emerald-700',
                                                        'cancelled' => 'bg-red-50 text-red-700',
                                                    ];

                                                    $statusClass =
                                                        $statusClasses[$shipment->status]
                                                        ?? 'bg-slate-50 text-slate-600';

                                                @endphp


                                                <span class="inline-flex items-center gap-2
                                                             px-3 py-1.5 rounded-full
                                                             text-xs font-semibold
                                                             {{ $statusClass }}">

                                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>

                                                    {{ ucfirst(str_replace('_', ' ', $shipment->status)) }}

                                                </span>

                                            </td>



                                            {{-- ACTIONS --}}
                                            <td class="px-6 py-5">

                                                <div class="flex justify-end items-center gap-2">

                                                    {{-- View --}}
                                                    <a href="{{ route('shipments.show', $shipment) }}"
                                                       title="View"
                                                       class="w-9 h-9 rounded-lg border
                                                              border-slate-200
                                                              flex items-center justify-center
                                                              text-slate-500
                                                              hover:text-indigo-600
                                                              hover:bg-indigo-50">

                                                        👁
                                                    </a>


                                                    {{-- Edit --}}
                                                    <a href="{{ route('shipments.edit', $shipment) }}"
                                                       title="Edit"
                                                       class="w-9 h-9 rounded-lg border
                                                              border-slate-200
                                                              flex items-center justify-center
                                                              text-slate-500
                                                              hover:text-indigo-600
                                                              hover:bg-indigo-50">

                                                        ✎
                                                    </a>


                                                    {{-- Delete --}}
                                                    <form method="POST"
                                                          action="{{ route('shipments.destroy', $shipment) }}"
                                                          onsubmit="return confirm('Are you sure you want to delete this shipment?');">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                title="Delete"
                                                                class="w-9 h-9 rounded-lg border
                                                                       border-red-200
                                                                       flex items-center justify-center
                                                                       text-red-500
                                                                       hover:bg-red-50">

                                                            🗑

                                                        </button>

                                                    </form>

                                                </div>

                                            </td>

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="7"
                                                class="px-6 py-12 text-center">

                                                <div class="text-slate-400">

                                                    <div class="text-4xl mb-3">
                                                        📦
                                                    </div>

                                                    <p class="font-medium">
                                                        No shipments found
                                                    </p>

                                                    <p class="text-sm mt-1">
                                                        Create your first shipment.
                                                    </p>

                                                </div>

                                            </td>

                                        </tr>

                                    @endforelse

                                </tbody>

                            </table>

                        </div>


                        {{-- FOOTER --}}
                        <div class="px-6 py-5 border-t border-slate-100
                                    flex flex-col sm:flex-row
                                    justify-between items-center gap-3">

                            <p class="text-sm text-slate-500">

                                Showing
                                <span class="font-semibold text-slate-700">
                                    {{ $latestShipments->count() }}
                                </span>
                                shipments

                            </p>


                            <a href="{{ route('shipments.index') }}"
                               class="text-sm font-semibold text-indigo-600
                                      hover:text-indigo-800">

                                View all shipments →

                            </a>

                        </div>

                    </div>


                    {{-- FOOTER --}}
                    <div class="text-center mt-8 text-sm text-slate-400">

                        © {{ date('Y') }} DeliveryHub.
                        All rights reserved.

                    </div>

                </div>

            </main>

        </div>

    </div>

</x-app-layout>