@extends('layouts.app')

@section('title', 'Conversations - ChatApp')

@section('content')
<div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-900">ChatApp</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-700">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-gray-700">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-semibold">Conversations</h2>
                    <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-500">Back to Dashboard</a>
                </div>

                @if(empty($conversations))
                    <p class="text-gray-500">No conversations yet. Start a new one!</p>
                @else
                    <div class="space-y-4">
                        @foreach($conversations as $conversation)
                            <div class="border rounded-lg p-4 hover:bg-gray-50">
                                <a href="{{ route('conversations.show', $conversation['id']) }}">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <h3 class="font-medium">{{ $conversation['name'] ?? 'Private Chat' }}</h3>
                                            <p class="text-sm text-gray-500">{{ $conversation['type'] }}</p>
                                        </div>
                                        <span class="text-xs text-gray-400">{{ $conversation['created_at'] }}</span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
