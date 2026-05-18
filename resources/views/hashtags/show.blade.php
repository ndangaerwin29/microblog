<x-app-layout>

    <div class="max-w-2xl mx-auto mt-10">

        <h1 class="text-3xl font-bold mb-6">
            #{{ $hashtag->name }}
        </h1>

        @foreach($statuses as $status)

            <div class="border rounded p-4 mb-4">

                <h2 class="font-bold">
                    {{ $status->user->name }}
                </h2>

                <p class="mt-2">
                    {{ $status->content }}
                </p>

                <small class="text-gray-500">
                    {{ $status->created_at->diffForHumans() }}
                </small>

            </div>

        @endforeach

    </div>

</x-app-layout>