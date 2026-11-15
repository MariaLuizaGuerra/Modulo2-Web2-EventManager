@if (session('success'))
    <div class="mb-6 flex items-center gap-2 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800">
        <span class="font-bold">✔</span> {{ session('success') }}
    </div>
@endif
@if ($errors->any())
    <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800">
        @foreach ($errors->all() as $error)
            <p>• {{ $error }}</p>
        @endforeach
    </div>
@endif
