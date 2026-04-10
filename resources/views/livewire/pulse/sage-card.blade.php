<x-pulse::card :cols="$cols" :rows="$rows" class="overflow-hidden">
    <x-pulse::card-header
        name="Sage Semantic Cache"
        title="Semantic cache hit rates and estimated savings."
        details="live"
    >
        <x-slot:icon>
            <x-pulse::icons.bolt />
        </x-slot:icon>
    </x-pulse::card-header>

    <x-pulse::scroll :expanding="$expanding">
        <div class="grid grid-cols-4 gap-4 px-4 py-3">
            <div>
                <div class="text-2xl font-bold text-green-500">{{ $hitRate }}%</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Hit rate</div>
            </div>
            <div>
                <div class="text-2xl font-bold">{{ $tokensSaved }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Tokens saved</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-green-500">${{ $costSaved }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Cost saved</div>
            </div>
            <div>
                <div class="text-2xl font-bold">{{ $hits }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Cache hits</div>
            </div>
        </div>

        <div class="px-4 pb-3">
            <div class="flex items-center gap-2 mb-2">
                <div class="flex-1 text-xs text-gray-500 dark:text-gray-400">Hits vs Misses</div>
            </div>
            <div class="flex h-1 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                <div class="bg-green-500" style="width: {{ $hitRate }}%"></div>
                <div class="bg-amber-500" style="width: {{ 100 - $hitRate }}%"></div>
            </div>
            <div class="flex justify-between mt-1 text-[10px] text-gray-400 uppercase font-bold tracking-wider">
                <span>{{ $hits }} hit</span>
                <span>{{ $misses }} miss</span>
            </div>
        </div>
    </x-pulse::scroll>
</x-pulse::card>
