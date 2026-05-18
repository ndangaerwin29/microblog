<x-app-layout>

    <div class="max-w-2xl mx-auto mt-10">

        <form action="{{ route('statuses.store') }}" method="POST">

            @csrf

            <textarea
                name="content"
                rows="4"
                class="w-full border rounded p-3"
                placeholder="Que se passe-t-il ?"></textarea>

            <button
                type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded mt-2">

                Publier

            </button>

        </form>

        <div class="mt-8">

           @foreach($statuses as $status)

    <div class="border rounded p-4 mb-4">

        <h3 class="font-bold">
            {{ $status->user->name }}
        </h3>

        <p class="mt-2">
            {!! preg_replace(
                '/#(\w+)/',
                '<a href="/hashtags/$1" class="text-blue-500 font-bold">#$1</a>',
                e($status->content)
            ) !!}
        </p>

        <small class="text-gray-500">
            {{ $status->created_at->diffForHumans() }}
        </small>

        <div class="mt-4 flex items-center gap-4">

            <p>
                ❤️ {{ $status->likes->count() }}
            </p>

            @if($status->likes->where('user_id', auth()->id())->count())

                <form action="/unlike/{{ $status->id }}" method="POST">

                    @csrf
                    @method('DELETE')

                    <button class="text-red-500">
                        Unlike
                    </button>

                </form>

            @else

                <form action="/like/{{ $status->id }}" method="POST">

                    @csrf

                    <button class="text-blue-500">
                        Like
                    </button>

                </form>

                   @endif

    </div>

    <div class="mt-4">

        <h4 class="font-bold mb-2">
            Commentaires
        </h4>

        @foreach($status->comments as $comment)

            <div class="border rounded p-2 mb-2">

                <strong>
                    {{ $comment->user->name }}
                </strong>

                <p>
                    {{ $comment->content }}
                </p>

            </div>

        @endforeach

        <form action="/comments/{{ $status->id }}" method="POST">

            @csrf

            <input
                type="text"
                name="content"
                placeholder="Ajouter un commentaire..."
                class="w-full border rounded p-2 mt-2">

            <button
                class="bg-green-500 text-white px-4 py-2 rounded mt-2">

                Commenter

            </button>

        </form>

    </div>

</div>

@endforeach
        </div>

    </div>

</x-app-layout>