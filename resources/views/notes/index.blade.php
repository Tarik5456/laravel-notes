<x-layout>
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Notes</h1>
            @can('create', App\Models\Note::class)

                <a href="/notes/create" class="btn btn-primary">Add a note</a>
            @endcan
    </div>

    @forelse ($notes as $note)
        <div class="card bg-base-200 mb-2">
            <div class="card-body">
                <a href="/notes/{{ $note->id }}" class="link">{{ $note->description }}</a>
            </div>
        </div>
    @empty
        <div class="alert">No notes saved yet.</div>
    @endforelse
</x-layout>
