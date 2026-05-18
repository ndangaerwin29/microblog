<x-app-layout>

    <div class="max-w-2xl mx-auto mt-10">

        <h1 class="text-2xl font-bold mb-6">
            Utilisateurs
        </h1>

        @foreach($users as $user)

            <div class="border p-4 rounded mb-4 flex justify-between items-center">

                <div>
                    <h2 class="font-bold">
                        {{ $user->name }}
                    </h2>

                    <p class="text-gray-500">
                        {{ $user->email }}
                    </p>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $user->followers->count() }} abonnés
                    </p>
                </div>

                @if(auth()->user()->following->contains($user->id))

                    <form action="/unfollow/{{ $user->id }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button
                            class="bg-red-500 text-white px-4 py-2 rounded">

                            Ne plus suivre

                        </button>

                    </form>

                @else

                    <form action="/follow/{{ $user->id }}" method="POST">

                        @csrf

                        <button
                            class="bg-blue-500 text-white px-4 py-2 rounded">

                            Suivre

                        </button>

                    </form>

                @endif
            </div>

        @endforeach

    </div>

</x-app-layout>