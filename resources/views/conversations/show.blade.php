@extends('layouts.app')

@section('title', 'Chat - ChatApp')

@section('content')
<div class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('conversations.index') }}" class="text-sm text-gray-500 hover:text-gray-700 mr-4">&larr; Back</a>
                    <h1 class="text-xl font-bold text-gray-900">{{ $conversation->name ?? 'Private Chat' }}</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-700">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="mb-4">
                    <span class="text-sm text-gray-500">Type: {{ $conversation->type }}</span>
                </div>

                <div id="messages" class="space-y-4 mb-4" style="min-height: 400px;">
                    <p class="text-gray-500 text-center">Messages will appear here...</p>
                </div>

                <form id="message-form" class="flex space-x-2">
                    @csrf
                    <input type="text" name="content" id="content"
                           class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                           placeholder="Type a message..." required>
                    <button type="submit"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        Send
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
