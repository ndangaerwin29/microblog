<x-app-layout>

    <div class="max-w-2xl mx-auto mt-10">

        <div class="border rounded p-6">

            @if($user->avatar)

                <img
                    src="{{ asset('storage/'.$user->avatar) }}"
                    class="w-32 h-32 rounded-full mb-4">

            @endif

            <h1 class="text-2xl font-bold">
                {{ $user->name }}
            </h1>

            <p class="text-gray-600 mt-2">
                {{ $user->bio }}
            </p>

            <div class="flex gap-6 mt-4">

                <p>
                    <strong>
                        {{ $user->statuses->count() }}
                    </strong>
                    posts
                </p>

                <p>
                    <strong>
                        {{ $user->followers->count() }}
                    </strong>
                    followers
                </p>

                <p>
                    <strong>
                        {{ $user->following->count() }}
                    </strong>
                    following
                </p>

            </div>

            @if(auth()->id() == $user->id)

                <a
                    href="/profile/{{ $user->id }}/edit"
                    class="inline-block bg-blue-500 text-white px-4 py-2 rounded mt-4">

                    Modifier profil

                </a>

            @endif

        </div>

    </div>

</x-app-layout>