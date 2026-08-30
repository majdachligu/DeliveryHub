<x-app-layout>

```
<x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">
            Modifier l'utilisateur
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

            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Nom
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           class="w-full border-gray-300 rounded-lg">
                </div>

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           required
                           class="w-full border-gray-300 rounded-lg">
                </div>

                <div class="mb-5">
                    <label class="block font-medium text-gray-700 mb-2">
                        Nouveau mot de passe
                    </label>

                    <input type="password"
                           name="password"
                           class="w-full border-gray-300 rounded-lg">

                    <p class="text-sm text-gray-500 mt-1">
                        Laissez vide pour conserver l'ancien mot de passe.
                    </p>
                </div>

                <div class="mb-6">
                    <label class="block font-medium text-gray-700 mb-2">
                        Confirmer le mot de passe
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           class="w-full border-gray-300 rounded-lg">
                </div>

                <div class="flex justify-end gap-3">

                    <a href="{{ route('users.index') }}"
                       class="px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg">
                        Annuler
                    </a>

                    <button type="submit"
                            class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                        Enregistrer
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>
```

</x-app-layout>
