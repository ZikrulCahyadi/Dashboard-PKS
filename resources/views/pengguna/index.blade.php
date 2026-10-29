<x-app-layout>

    <style>
        .custom-scrollbar::-webkit-scrollbar { height: 8px; width: 8px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>

    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-900 leading-tight">
            Manajemen Pengguna
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-6 flex justify-end">
                <a href="{{ route('pengguna.create') }}" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded shadow transition duration-150 ease-in-out">
                    + Tambah Pengguna
                </a>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border-t-4 border-green-600">
                <div class="overflow-x-auto rounded-xl border border-gray-200">
                    <table class="table-custom-striped">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th class="text-center">Peran</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 border-r border-gray-200 font-medium">{{ $user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600 border-r border-gray-200">{{ $user->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap border-r border-gray-200 text-center">
                                        <span class="px-2 py-1 rounded text-xs font-bold {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                            {{ strtoupper($user->role) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap border-r border-gray-200 text-center">
                                        @if($user->is_active)
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-bold">AKTIF</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-bold">NONAKTIF</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('pengguna.edit', $user->id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded transition">Edit</a>
                                            
                                            <form action="{{ route('pengguna.toggle_status', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status pengguna ini?');">
                                                @csrf
                                                <button type="submit" class="{{ $user->is_active ? 'text-orange-600 hover:text-orange-900 bg-orange-50 hover:bg-orange-100' : 'text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100' }} px-3 py-1 rounded transition">
                                                    {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

