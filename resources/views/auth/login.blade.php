@extends('client.layout')
@section('title', 'Login - TifawinSouk')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Login</h1>

    <form method="POST" action="{{ route('login') }}"
          class="flex max-w-md flex-col gap-4 rounded bg-white p-4 shadow">
        @csrf
        <label class="flex flex-col text-sm">Email
            <input type="email" name="email" required autofocus value="{{ old('email') }}"
                   class="rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Password
            <input type="password" name="password" required class="rounded border px-3 py-2">
        </label>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button type="submit" class="rounded bg-indigo-600 px-5 py-2 text-white">Login</button>
        <p class="text-sm">No account yet? <a href="{{ route('register') }}" class="text-indigo-600">Register</a></p>
    </form>
@endsection
