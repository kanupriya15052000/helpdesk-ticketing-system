<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 px-4">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold">{{ $ticket->subject }}</h1>
                <p class="text-sm text-gray-600">
                    Ticket #{{ $ticket->id }} • {{ $ticket->created_at->format('d M Y, h:i A') }}
                </p>
            </div>
            <a href="{{ route('tickets.index') }}" class="text-blue-600 hover:underline">
                ← Back
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded p-6 mb-6">
            <div class="flex items-center gap-3 mb-4">
                <span class="px-2 py-1 rounded text-xs
                    @if($ticket->status === 'open') bg-blue-100 text-blue-800
                    @elseif($ticket->status === 'pending') bg-yellow-100 text-yellow-800
                    @else bg-gray-200 text-gray-800 @endif
                ">
                    {{ strtoupper($ticket->status) }}
                </span>

                <span class="text-sm text-gray-600">
                    Category: {{ $ticket->category ?? '-' }}
                </span>
            </div>

            <p class="text-gray-800 whitespace-pre-line">{{ $ticket->description }}</p>
        </div>

        <h2 class="text-xl font-bold mb-3">Admin Responses</h2>

        <div class="space-y-3">
            @forelse($ticket->responses as $response)
                <div class="bg-white shadow rounded p-4">
                    <div class="flex items-center justify-between mb-1">
                        <p class="font-semibold">
                            {{ $response->admin->name }} <span class="text-xs text-gray-500">(Admin)</span>
                        </p>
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
