<x-app-layout>

    <div class="max-w-2xl mx-auto mt-10">

        <form
            action="/profile/{{ $user->id }}"
            method="POST"
            enctype="multipart/form-data"
            class="border rounded p-6">

            @csrf

            <div class="mb-4">

                <label class="block mb-2">
                    Photo
                </label>

                <input type="file" name="avatar">

            </div>

            <div class="mb-4">

                <label class="block mb-2">
                    Bio
                </label>

                <textarea
                    name="bio"
                    class="w-full border rounded p-2"
                    rows="4">{{ $user->bio }}</textarea>

            </div>

            <button
                class="bg-blue-500 text-white px-4 py-2 rounded">

                Sauvegarder

            </button>

        </form>

    </div>

</x-app-layout>