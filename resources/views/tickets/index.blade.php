<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 px-4">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">My Tickets</h1>
            <a href="{{ route('tickets.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + Create Ticket
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3">#</th>
                        <th class="p-3">Subject</th>
                        <th class="p-3">Category</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Created</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr class="border-t">
                            <td class="p-3">{{ $ticket->id }}</td>
                            <td class="p-3 font-medium">{{ $ticket->subject }}</td>
                            <td class="p-3">{{ $ticket->category ?? '-' }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-xs
                                    @if($ticket->status === 'open') bg-blue-100 text-blue-800
                                    @elseif($ticket->status === 'pending') bg-yellow-100 text-yellow-800
                                    @else bg-gray-200 text-gray-800 @endif
                                ">
                                    {{ strtoupper($ticket->status) }}
                                </span>
                            </td>
                            <td class="p-3">{{ $ticket->created_at->format('d M Y') }}</td>
                            <td class="p-3 text-right">
                                <a href="{{ route('tickets.show', $ticket) }}"
                                   class="text-blue-600 hover:underline">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-4 text-center text-gray-500" colspan="6">
                                No tickets yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $tickets->links() }}
        </div>
    </div>
</x-app-layout>
