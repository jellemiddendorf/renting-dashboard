<div>
    <!-- Zoek- en filterbalk -->
    <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <!-- Live zoeken — wire:model.live koppelt dit aan $search in PHP -->
        <input
            type="text"
            wire:model.live="search"
            placeholder="Zoek items..."
            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        >

        <!-- Status filter -->
        <select
            wire:model.live="statusFilter"
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
        >
            <option value="">Alle statussen</option>
            <option value="beschikbaar">Beschikbaar</option>
            <option value="verhuurd">Verhuurd</option>
            <option value="in_inspectie">In inspectie</option>
            <option value="defect">Defect</option>
        </select>
    </div>

    <!-- Stats bovenaan — Alpine.js voor animatie -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg p-4 shadow-sm">
            <div class="text-sm text-gray-500">Totaal</div>
            <div class="text-2xl font-bold">{{ $items->count() }}</div>
        </div>
        <div class="bg-white rounded-lg p-4 shadow-sm">
            <div class="text-sm text-gray-500">Beschikbaar</div>
            <div class="text-2xl font-bold text-green-600">
                {{ $items->where('status', 'beschikbaar')->count() }}
            </div>
        </div>
        <div class="bg-white rounded-lg p-4 shadow-sm">
            <div class="text-sm text-gray-500">Verhuurd</div>
            <div class="text-2xl font-bold text-blue-600">
                {{ $items->where('status', 'verhuurd')->count() }}
            </div>
        </div>
        <div class="bg-white rounded-lg p-4 shadow-sm">
            <div class="text-sm text-gray-500">Defect</div>
            <div class="text-2xl font-bold text-red-600">
                {{ $items->where('status', 'defect')->count() }}
            </div>
        </div>
    </div>

    <!-- Items grid -->
    @if($items->isEmpty())
        <div class="bg-white rounded-lg p-12 text-center shadow-sm">
            <p class="text-gray-500 mb-4">Nog geen items gevonden.</p>
            <a href="/items/create" class="text-blue-600 hover:underline">Voeg je eerste item toe →</a>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($items as $item)
                <!-- Alpine.js: x-data voor lokale state, x-on:click voor events -->
                <div
                    x-data="{ showActions: false }"
                    class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition-shadow"
                >
                    <div class="p-5">
                        <div class="flex items-start justify-between">
                            <h3 class="font-semibold text-lg text-gray-800">{{ $item->name }}</h3>

                            <!-- Status badge -->
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                @if($item->status === 'beschikbaar') bg-green-100 text-green-800
                                @elseif($item->status === 'verhuurd') bg-blue-100 text-blue-800
                                @elseif($item->status === 'in_inspectie') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif
                            ">
                                {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </div>

                        @if($item->description)
                            <p class="text-gray-600 text-sm mt-2">{{ Str::limit($item->description, 100) }}</p>
                        @endif

                        <div class="mt-3 text-lg font-bold text-gray-900">
                            €{{ number_format($item->price_per_day, 2, ',', '.') }}
                            <span class="text-sm font-normal text-gray-500">/ dag</span>
                        </div>

                        <!-- Actieknoppen — Alpine.js toggle -->
                        <div class="mt-4 flex gap-2">
                            <button
                                x-on:click="showActions = !showActions"
                                class="text-sm text-gray-500 hover:text-gray-700"
                            >
                                ⚡ Acties
                            </button>
                            <a href="/items/{{ $item->id }}/edit" class="text-sm text-blue-600 hover:underline">
                                ✏️ Bewerk
                            </a>
                        </div>

                        <!-- Uitklapbare acties — Alpine.js x-show -->
                        <div x-show="showActions" x-transition class="mt-3 flex flex-wrap gap-2">
                            @if($item->status !== 'verhuurd')
                                <button
                                    wire:click="updateStatus({{ $item->id }}, 'verhuurd')"
                                    class="text-xs bg-blue-50 text-blue-700 px-3 py-1 rounded-full hover:bg-blue-100"
                                >
                                    Verhuur
                                </button>
                            @endif
                            @if($item->status === 'verhuurd')
                                <button
                                    wire:click="updateStatus({{ $item->id }}, 'in_inspectie')"
                                    class="text-xs bg-yellow-50 text-yellow-700 px-3 py-1 rounded-full hover:bg-yellow-100"
                                >
                                    Retour (inspectie)
                                </button>
                            @endif
                            @if($item->status === 'in_inspectie')
                                <button
                                    wire:click="updateStatus({{ $item->id }}, 'beschikbaar')"
                                    class="text-xs bg-green-50 text-green-700 px-3 py-1 rounded-full hover:bg-green-100"
                                >
                                    ✓ Goedgekeurd
                                </button>
                                <button
                                    wire:click="updateStatus({{ $item->id }}, 'defect')"
                                    class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full hover:bg-red-100"
                                >
                                    ✗ Defect
                                </button>
                            @endif
                            <button
                                wire:click="delete({{ $item->id }})"
                                wire:confirm="Weet je zeker dat je '{{ $item->name }}' wilt verwijderen?"
                                class="text-xs bg-red-50 text-red-700 px-3 py-1 rounded-full hover:bg-red-100"
                            >
                                🗑 Verwijder
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>