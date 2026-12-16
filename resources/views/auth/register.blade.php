@extends('client.layout')
@section('title', 'Register - TifawinSouk')

@section('content')
    <h1 class="mb-6 text-2xl font-bold">Create your account</h1>

    <form method="POST" action="{{ route('register') }}"
          class="flex max-w-md flex-col gap-4 rounded bg-white p-4 shadow">
        @csrf
        <label class="flex flex-col text-sm">Name
            <input type="text" name="name" required autofocus value="{{ old('name') }}"
                   class="rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Email
            <input type="email" name="email" required value="{{ old('email') }}"
                   class="rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Password
            <input type="password" name="password" required class="rounded border px-3 py-2">
        </label>
        <label class="flex flex-col text-sm">Confirm password
            <input type="password" name="password_confirmation" required class="rounded border px-3 py-2">
        </label>
        <button type="submit" class="rounded bg-indigo-600 px-5 py-2 text-white">Register</button>
        <p class="text-sm">Already registered? <a href="{{ route('login') }}" class="text-indigo-600">Login</a></p>
    </form>
@endsection
