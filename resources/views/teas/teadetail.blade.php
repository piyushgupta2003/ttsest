<x-layout>
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-md overflow-hidden md:max-w-2xl p-6">
        <h1 class="text-3xl font-bold mb-4 text-gray-800">{{ $tea['name'] }}</h1>
        <p class="text-xl text-gray-600">Price: ₹{{ $tea['price'] }}</p>
        <a href="/teas" class="mt-4 inline-block text-blue-500 hover:underline">← Back to Teas</a>
    </div>
</x-layout>