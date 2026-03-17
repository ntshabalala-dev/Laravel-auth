<x-layout>
    <h2>Currently Available Ninjas</h2>
    @auth
    <a class="btn mb-2" href="{{ route('ninjas.create') }}">Create New Ninja</a>
    @endauth

    <ul>

        @foreach($ninjas as $ninja)
        <li>
            <x-card href="{{ route('ninjas.show', $ninja->id) }}" :highlight="$ninja['skill'] > 70">
                <div>
                    <h3>{{ $ninja->name }}</h3>
                    <p>{{ $ninja->dojo->name }}</p>
                </div>
            </x-card>
        </li>
        @endforeach
    </ul>

    {{ $ninjas->links() }}
</x-layout>