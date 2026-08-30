<x-app-layout>

```
<x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">
            Nouvel utilisateur
        </h2>

        <a href="{{ route('users.index') }}"
           class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
            ← Retour
        </a>
    </div>
</x-slot>

<div class="py-8">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white rounded-xl shadow p-8">

            @if($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
                    <ul class="list-disc ml-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Nom
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div class="mb-6">
                    <label class="block font-medium text-gray-700 mb-2">
                        Confirmer le mot de passe
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div class="flex justify-end gap-3">

                    <a href="{{ route('users.index') }}"
                       class="px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                        Annuler
                    </a>

                    <button
                        type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg"
                    >
                        Créer l'utilisateur
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>
```

</x-app-layout>
