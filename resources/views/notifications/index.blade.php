<x-app-layout>
    <x-slot name="header">Notifikasi</x-slot>

    <div class="p-6 space-y-3">
        @foreach($notifications as $notif)
            <div class="border p-4 rounded
                {{ $notif->is_read ? 'bg-gray-100' : 'bg-yellow-100' }}">
                <h3 class="font-bold">{{ $notif->title }}</h3>
                <p>{{ $notif->message }}</p>

                @if(!$notif->is_read)
                    <form method="POST"
                          action="{{ route('notifications.read',$notif) }}">
                        @csrf @method('PATCH')
                        <button class="text-blue-600 text-sm">
                            Tandai dibaca
                        </button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
</x-app-layout>
