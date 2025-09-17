<x-layout>
    <h2>Edit {{ $ninja->name }}'s Profile</h2>

    <form method="POST" action="{{ route('ninjas.update', $ninja) }}">
        @csrf
        @method('PUT')

        {{-- ninja info --}}
        <div class="bg-gray-200 p-4 rounded">
            <label for="name" class="block mb-2">Name:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $ninja->name) }}" class="w-full p-2 mb-4 border border-gray-400 rounded">

            <label for="skill" class="block mb-2">Skill level:</label>
            <input type="number" id="skill" name="skill" value="{{ old('skill', $ninja->skill) }}" class="w-full p-2 mb-4 border border-gray-400 rounded">

            <label for="bio" class="block mb-2">About me:</label>
            <textarea id="bio" name="bio" class="w-full p-2 mb-4 border border-gray-400 rounded">{{ old('bio', $ninja->bio) }}</textarea>
        </div>

        {{-- dojo info --}}
        <div class="border-2 border-dashed bg-white px-4 pb-4 my-4 rounded">
            <h3>Dojo Information</h3>
            <label for="dojo_id" class="block mb-2">Dojo:</label>
            <select id="dojo_id" name="dojo_id" class="w-full p-2 mb-4 border border-gray-400 rounded">
                @foreach($dojos as $dojo)
                    <option value="{{ $dojo->id }}" {{ old('dojo_id', $ninja->dojo_id) == $dojo->id ? 'selected' : '' }}>
                        {{ $dojo->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- update button --}}
        <button type="submit" class="btn my-4">Update Ninja</button>
    </form>
</x-layout>
