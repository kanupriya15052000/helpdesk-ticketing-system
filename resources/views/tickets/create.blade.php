<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold mb-6">Create Ticket</h1>

        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow rounded p-6">
            <form method="POST" action="{{ route('tickets.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block font-medium mb-1">Subject</label>
                    <input name="subject" value="{{ old('subject') }}"
                           class="border rounded w-full p-2" placeholder="Ticket subject">
                </div>

                <div class="mb-4">
                    <label class="block font-medium mb-1">Description</label>
                    <textarea name="description" rows="6"
                              class="border rounded w-full p-2"
                              placeholder="Describe your issue...">{{ old('description') }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block font-medium mb-1">Category (optional)</label>
                    <input name="category" value="{{ old('category') }}"
                           class="border rounded w-full p-2"
                           placeholder="Billing / Technical / Login etc.">
                </div>

                <div class="flex gap-3">
                    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700" style="background: blue;">
                        Submit
                    </button>
                    <a href="{{ route('tickets.index') }}"
                       class="px-4 py-2 rounded border hover:bg-gray-50">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
