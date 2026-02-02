<x-app-layout>
    <div class="max-w-5xl mx-auto py-8 px-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">Manage Ticket #{{ $ticket->id }}</h1>
                <p class="text-sm text-gray-600">
                    From: {{ $ticket->user->name }} ({{ $ticket->user->email }})
                </p>
            </div>

            <a href="{{ route('admin.tickets.index') }}" class="text-blue-600 hover:underline">
                ← Back
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow rounded p-6 mb-6">
            <div class="flex items-center justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-xl font-semibold">{{ $ticket->subject }}</h2>
                    <p class="text-sm text-gray-600">
                        Category: {{ $ticket->category ?? '-' }} • Created: {{ $ticket->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')

                    <select name="status" class="border rounded p-2">
                        @foreach (['open','pending','closed'] as $st)
                            <option value="{{ $st }}" @selected($ticket->status===$st)>
                                {{ strtoupper($st) }}
                            </option>
                        @endforeach
                    </select>
                    <button class="bg-gray-900 text-white px-4 py-2 rounded hover:bg-black" style="background: blu;">
                        Update Status
                    </button>
                </form>
            </div>

            <p class="text-gray-800 whitespace-pre-line">{{ $ticket->description }}</p>
        </div>

        <div class="bg-white shadow rounded p-6 mb-6">
            <h2 class="text-xl font-bold mb-3">Add Response</h2>

            <form method="POST" action="{{ route('admin.tickets.responses.store', $ticket) }}">
                @csrf
                <textarea name="message" rows="4" class="border rounded w-full p-2 mb-3"
                          placeholder="Write your response...">{{ old('message') }}</textarea>
                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700" style="background: blue;">
                    Submit Response
                </button>
            </form>
        </div>

        <h2 class="text-xl font-bold mb-3">Responses</h2>
        <div class="space-y-3">
            @forelse($ticket->responses as $response)
                <div class="bg-white shadow rounded p-4">
                    <div class="flex items-center justify-between mb-1">
                        <p class="font-semibold">{{ $response->admin->name }} <span class="text-xs text-gray-500">(Admin)</span></p>
                        <p class="text-xs text-gray-500">{{ $response->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                    <p class="text-gray-800 whitespace-pre-line">{{ $response->message }}</p>
                </div>
            @empty
                <div class="bg-white shadow rounded p-4 text-gray-600">
                    No responses yet.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
