<x-layout>
    <h1 class="text-3xl font-bold mb-4">Teas</h1>
    <ul class="list-none space-y-2">
        @foreach ($teas as $tea)    
            <li>
                <a href="/teas/{{ $tea['id'] }}" class="text-blue-600 hover:text-blue-800 underline">
                    {{ $tea['name'] }}
                </a>
            </li>
        @endforeach
    </ul>
</x-layout>