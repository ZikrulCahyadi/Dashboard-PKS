<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-lg text-slate-900 leading-tight">
            {{ $user ? 'Edit Pengguna' : 'Tambah Pengguna' }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded shadow-sm">
                    <div class="text-red-700 font-bold mb-2">Terjadi kesalahan:</div>
                    <ul class="list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border-t-4 border-green-600 mb-8">
                <form method="POST" action="{{ $user ? route('pengguna.update', $user->id) : route('pengguna.store') }}" class="p-6">
                    @csrf
                    @if($user)
                        @method('PUT')
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user?->name) }}" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user?->email) }}" required
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Peran (Role)</label>
                            <select name="role" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                                <option value="viewer" {{ old('role', $user?->role) === 'viewer' ? 'selected' : '' }}>Viewer</option>
                                <option value="admin" {{ old('role', $user?->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                    </div>

                    @if(!$user)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                            <input type="password" name="password" required minlength="8"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" required minlength="8"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200">
                        </div>
                    </div>
                    @endif

                    <div class="mt-8 pt-5 border-t border-gray-200 flex justify-end gap-3">
                        <a href="{{ route('pengguna') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-6 rounded shadow transition">
                            Batal
                        </a>
                        <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-8 rounded shadow transition">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>

            @if($user)
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border-t-4 border-yellow-500 mt-8">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-yellow-800 mb-4 border-b pb-2">Reset Password</h3>
                    <form method="POST" action="{{ route('pengguna.reset_password', $user->id) }}">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                                <input type="password" name="password" required minlength="8"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring focus:ring-yellow-200">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" required minlength="8"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-yellow-500 focus:ring focus:ring-yellow-200">
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-8 rounded shadow transition">
                                Reset Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>

