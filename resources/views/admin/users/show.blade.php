@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">User Details</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4">
            <p><strong>Name:</strong> {{ $user->first_name }} {{ $user->last_name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Username:</strong> {{ $user->username }}</p>
            <p><strong>User Type:</strong> {{ $user->user_type }}</p>
            <p><strong>Status:</strong> {{ $user->status }}</p>
            <p><strong>Birthdate:</strong> {{ $user->birthdate }}</p>
            <p><strong>Gender:</strong> {{ $user->gender }}</p>
            <p><strong>Civil Status:</strong> {{ $user->civil_status }}</p>
        </div>
    </div>
</div>
@endsection
