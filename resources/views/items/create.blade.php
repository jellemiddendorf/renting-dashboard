<x-layouts.app>
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Nieuw item toevoegen</h1>

        <form action="{{ route('items.store') }}" method="POST" class="bg-white rounded-lg shadow-sm p-6">
            @csrf

            <!-- Naam -->
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Naam</label>
                <input
                    type="text" name="name" id="name"
                    value="{{ old('name') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                >
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Beschrijving -->
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Beschrijving</label>
                <textarea
                    name="description" id="description" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >{{ old('description') }}</textarea>
            </div>

            <!-- Dagprijs -->
            <div class="mb-4">
                <label for="price_per_day" class="block text-sm font-medium text-gray-700 mb-1">Dagprijs (€)</label>
                <input
                    type="number" name="price_per_day" id="price_per_day"
                    value="{{ old('price_per_day') }}"
                    step="0.01" min="0"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                >
                @error('price_per_day')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status -->
            <div class="mb-6">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select
                    name="status" id="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                >
                    <option value="beschikbaar">Beschikbaar</option>
                    <option value="verhuurd">Verhuurd</option>
                    <option value="in_inspectie">In inspectie</option>
                    <option value="defect">Defect</option>
                </select>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Opslaan
                </button>
                <a href="{{ route('items.index') }}" class="text-gray-500 px-6 py-2 hover:text-gray-700">
                    Annuleren
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>