<x-layout>
    <form action="{{ route('login') }}" method="POST">
        @csrf

        <h2>Log In to Your Account</h2>

        <label for="email">Email:</label>
        <input type="email" name="email" required value={{ old("email") }}>

        <label for="password">Password:</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn mt-4">Log in</button>

        <!-- validation errors -->
        @if ($errors->any())
        <div class="py-1 bg-red-100 rounded mt-8">
            <ul>
                @foreach ($errors->all() as $error)
                <li class="mb-1 text-red-500">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
    </form>
</x-layout>