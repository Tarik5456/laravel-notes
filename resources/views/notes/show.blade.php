<x-layout>
    <div class="card bg-base-200">
        <div class="card-body">
            <h1 class="card-title">Note {{ $note->id }}</h1>
            <p>{{ $note->description }}</p>
            <div class="card-actions">
                @can('update', $note)
                    <a href="/notes/{{ $note->id }}/edit" class="btn btn-primary">Edit</a>
                @endcan

                @can('delete', $note)
                    <form method="POST" action="/notes/{{ $note->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-error">Delete</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</x-layout>
