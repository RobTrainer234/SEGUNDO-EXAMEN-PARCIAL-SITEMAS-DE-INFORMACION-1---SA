<div {{ $attributes->merge(['class' => 'bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition-shadow duration-300']) }}>
    <div class="p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full {{ $bgColor ?? 'bg-indigo-500' }} bg-opacity-75">
                {{ $icon }}
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">{{ $title }}</p>
                <p class="text-3xl font-semibold text-gray-700">{{ $value }}</p>
            </div>
        </div>
    </div>
</div>