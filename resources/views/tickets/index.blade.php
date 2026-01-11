<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Laporan Saya</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <table class="w-full border text-center">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Judul</th>
                            <th class="border p-2">Status</th>
                            <th class="border p-2">Foto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                        <tr>
                            <td class="border p-2">{{ $ticket->title }}</td>
                            <td class="border p-2">
                                @if($ticket->status == 'Pending')
                                    <span class="bg-red-500 text-white px-2 py-1 rounded text-xs">PENDING</span>
                                @else
                                    <span class="bg-green-500 text-white px-2 py-1 rounded text-xs">SELESAI</span>
                                @endif
                            </td>
                            <td class="border p-2">
                                <img src="{{ asset('storage/' . $ticket->image_path) }}" width="100" class="mx-auto rounded shadow">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>