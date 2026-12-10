<x-layout>
    <h1 class="text-2xl font-bold mb-4">Add a note</h1>
    <form action="/notes" method="POST" class="space-y-3">
        @csrf
        <textarea name="description" id="description" class="textarea w-full">{{ old('description') }}</textarea>
        @error('description') <div class="alert alert-error">{{ $message }}</div> @enderror
        <button type="submit" class="btn btn-primary">Submit</button>
            <select name="state" class="select w-full">
        <option value="pending">pending</option>
        <option value="done">done</option>
    </select>
    </form>
</x-layout>
