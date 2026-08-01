<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    DeliveryHub Dashboard
                </h2>
                <p class="text-gray-500">
                    Tableau de bord
                </p>
            </div>

            <div class="text-right">
                <p class="font-semibold text-gray-800">
                    {{ Auth::user()->name }}
                </p>

                <p class="text-sm text-gray-500">
                    {{ Auth::user()->email }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-6">

            <!-- Welcome -->
            <div class="bg-white rounded-xl shadow p-6 mb-6">
                <h1 class="text-2xl font-bold">
                    Bienvenue {{ Auth::user()->name }} 👋
                </h1>

                <p class="text-gray-500 mt-2">
                    Système de gestion des livraisons DeliveryHub.
                </p>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-gray-500">Utilisateurs</p>

                    <h2 class="text-4xl font-bold mt-3">
                        {{ $users }}
                    </h2>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-gray-500">Expéditions</p>

                    <h2 class="text-4xl font-bold mt-3">
                        {{ $total }}
                    </h2>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-gray-500">En transit</p>

                    <h2 class="text-4xl font-bold mt-3">
                        {{ $in_transit }}
                    </h2>
                </div>

                <div class="bg-white rounded-xl shadow p-6">
                    <p class="text-gray-500">Revenus</p>

                    <h2 class="text-4xl font-bold mt-3">
                        {{ number_format($revenue,2) }} DH
                    </h2>
                </div>

            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow p-6">

                <h2 class="text-xl font-bold mb-6">
                    Accès rapide
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <a href="{{ route('shipments.index') }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg p-5 text-center">

                        <h3 class="font-bold text-lg">
                            📦 Expéditions
                        </h3>

                        <p class="text-sm mt-2">
                            Gérer toutes les expéditions
                        </p>

                    </a>

                    <a href="{{ route('shipments.create') }}"
                        class="bg-green-600 hover:bg-green-700 text-white rounded-lg p-5 text-center">

                        <h3 class="font-bold text-lg">
                            ➕ Nouvelle Expédition
                        </h3>

                        <p class="text-sm mt-2">
                            Ajouter une nouvelle expédition
                        </p>

                    </a>

                    <a href="{{ route('users.index') }}"
                        class="bg-purple-600 hover:bg-purple-700 text-white rounded-lg p-5 text-center">

                        <h3 class="font-bold text-lg">
                            👥 Utilisateurs
                        </h3>

                        <p class="text-sm mt-2">
                            Gérer les utilisateurs
                        </p>

                    </a>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>