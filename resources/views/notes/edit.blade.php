<x-layout>
    <h1 class="text-2xl font-bold mb-4">Edit Note {{ $note->id }}</h1>
    <form action="/notes/{{ $note->id }}" method="POST" class="space-y-3">
        @csrf
        @method('PATCH')
        <textarea name="description" id="description" class="textarea w-full">{{ old('description', $note->description) }}</textarea>
        @error('description') <div class="alert alert-error">{{ $message }}</div> @enderror
        <select name="state" class="select w-full">
            <option value="pending" @selected($note->state == 'pending')>pending</option>
            <option value="done" @selected($note->state == 'done')>done</option>
        </select>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</x-layout>
