<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-extrabold text-xl text-[#12544F] leading-tight tracking-tight">
                Manajemen Pengguna
            </h2>
            <a href="{{ route('pengguna.create') }}" 
               class="bg-[#12544F] hover:bg-[#0e433f] text-white text-xs sm:text-sm font-bold py-2 px-4 rounded-xl shadow-sm hover:shadow transition duration-150 ease-in-out inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Pengguna
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-xl shadow-xs text-sm font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-xl shadow-xs text-sm font-medium flex items-center justify-between">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="table-custom-striped w-full min-w-full">
                    <thead>
                        <tr>
                            <th class="py-3.5 px-6 text-left text-xs font-bold uppercase tracking-wider text-white">Nama</th>
                            <th class="py-3.5 px-6 text-left text-xs font-bold uppercase tracking-wider text-white">Email</th>
                            <th class="py-3.5 px-6 text-center text-xs font-bold uppercase tracking-wider text-white w-28">Peran</th>
                            <th class="py-3.5 px-6 text-center text-xs font-bold uppercase tracking-wider text-white w-28">Status</th>
                            <th class="py-3.5 px-6 text-center text-xs font-bold uppercase tracking-wider text-white w-64 min-w-[240px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr class="hover:bg-emerald-50/40 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-gray-900 border-r border-gray-100 font-semibold text-sm">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-[#12544F]/10 text-[#12544F] font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <span>{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600 border-r border-gray-100 text-sm">
                                    {{ $user->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap border-r border-gray-100 text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800 border border-purple-200' : 'bg-blue-100 text-blue-800 border border-blue-200' }}">
                                        {{ strtoupper($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap border-r border-gray-100 text-center">
                                    @if($user->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-full text-xs font-bold">
                                            AKTIF
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 bg-rose-100 text-rose-800 border border-rose-200 rounded-full text-xs font-bold">
                                            NONAKTIF
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('pengguna.edit', $user->id) }}" 
                                           class="inline-flex items-center px-2.5 py-1 text-xs font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 border border-blue-200/80 rounded-lg transition shadow-2xs">
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('pengguna.toggle_status', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengubah status pengguna ini?');" class="inline m-0">
                                            @csrf
                                            <button type="submit" 
                                                    class="inline-flex items-center px-2.5 py-1 text-xs font-bold rounded-lg border transition shadow-2xs {{ $user->is_active ? 'text-amber-800 bg-amber-50 hover:bg-amber-100 border-amber-200/80' : 'text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border-emerald-200/80' }}">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        @if(auth()->id() !== $user->id)
                                        <form action="{{ route('pengguna.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $user->name }} secara permanen?');" class="inline m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="inline-flex items-center px-2.5 py-1 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 rounded-lg transition shadow-2xs">
                                                Hapus
                                            </button>
                                        </form>
                                        @else
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium text-gray-400 italic">
                                            (Anda)
                                        </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
