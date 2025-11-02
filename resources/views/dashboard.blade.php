<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Dashboard</h2>
    </x-slot>

    <div class="p-6">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <h3 class="font-bold mb-2">Upload Recipients</h3>
        <form action="{{ route('upload.recipients') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" required>
            <button class="bg-blue-600 text-white px-3 py-1 rounded">Upload</button>
        </form>

        <hr class="my-5">

        <h3 class="font-bold mb-2">Send Message</h3>
        <form action="{{ route('send.sms') }}" method="POST">
            @csrf
            <textarea name="body" class="border w-full p-2" rows="3" placeholder="Enter message..." required></textarea>
            <button class="bg-green-600 text-white px-3 py-1 rounded mt-2">Send SMS</button>
        </form>

        <hr class="my-5">

        <h3 class="font-bold mb-2">Recipients ({{ $recipients->count() }})</h3>
        <table class="table-auto w-full border">
            <thead><tr><th>Name</th><th>Phone</th></tr></thead>
            <tbody>
                @foreach($recipients as $r)
                    <tr><td>{{ $r->first_name }} {{ $r->last_name }}</td><td>{{ $r->phone }}</td></tr>
                @endforeach
            </tbody>
        </table>

        <hr class="my-5">

        <h3 class="font-bold mb-2">Messages</h3>
        <table class="table-auto w-full border">
            <thead><tr><th>ID</th><th>Body</th><th>Status</th></tr></thead>
            <tbody>
                @foreach($messages as $m)
                    <tr><td>{{ $m->id }}</td><td>{{ $m->body }}</td><td>{{ $m->status }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
