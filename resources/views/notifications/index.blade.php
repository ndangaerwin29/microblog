<x-app-layout>

    <div class="max-w-2xl mx-auto mt-10">

        <h1 class="text-2xl font-bold mb-6">
            Notifications
        </h1>

        @forelse($notifications as $notification)

            <div class="border rounded p-4 mb-4">

                {{ $notification->data['message'] }}

            </div>

        @empty

            <p>Aucune notification.</p>

        @endforelse

    </div>

</x-app-layout>