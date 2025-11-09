<div class="flex flex-wrap justify-center gap-4 mt-5 p-10">
    @foreach ($requests as $r)
        <div wire:key="{{ $r->request_id }}" class="w-64 bg-white p-4 rounded-lg shadow hover:shadow-lg transition duration-200">
            <h4 class="text-lg font-semibold mb-2">Request ID: {{ $r->request_id }}</h4>
            <p class="text-gray-700"><strong>Requestor:</strong> {{ $r->requestor }}</p>
            <p class="text-gray-700"><strong>Fuel Type:</strong> {{ $r->fuel_type }}</p>
            <button wire:click="delete({{ $r->id }})" class="cursor-pointer bg-red-500 py-2 px-3 text-white rounded mt-2">Delete</button>
        </div>
    @endforeach
</div>
