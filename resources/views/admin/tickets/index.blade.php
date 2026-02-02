<x-app-layout>
    <div class="max-w-7xl mx-auto py-8 px-4">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">All Tickets (Admin)</h1>

            <form method="GET" class="flex items-center gap-2">
                <select name="status" class="border rounded p-2">
                    <option value="">All Status</option>
                    @foreach (['open','pending','closed'] as $st)
                        <option value="{{ $st }}" @selected(request('status')===$st)>
                            {{ strtoupper($st) }}
                        </option>
                    @endforeach
                </select>
                <button class="border px-4 py-2 rounded hover:bg-gray-50">Filter</button>
                @if(request()->filled('status'))
                    <a href="{{ route('admin.tickets.index') }}" class="text-blue-600 hover:underline text-sm">
                        Clear
                    </a>
                @endif
            </form>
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
                        <th class="p-3">User</th>
                        <th class="p-3">Subject</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Created</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr class="border-t">
                            <td class="p-3">{{ $ticket->id }}</td>
                            <td class="p-3">
                                <div class="font-medium">{{ $ticket->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $ticket->user->email }}</div>
                            </td>
                            <td class="p-3 font-medium">{{ $ticket->subject }}</td>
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
                                <a href="{{ route('admin.tickets.show', $ticket) }}"
                                   class="text-blue-600 hover:underline">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-4 text-center text-gray-500" colspan="6">
                                No tickets found.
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
