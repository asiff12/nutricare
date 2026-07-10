@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="page-title">Manajemen User</h1>
            <a href="/user/create" class="btn-primary">
                + Tambah User
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <div class="card overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Nama</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Username</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Role</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tgl Dibuat</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($users as $index => $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $user->username }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">{{ $user->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="/user/{{ $user->id }}/edit" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                        Edit
                                    </a>
                                    <button type="button" class="text-yellow-600 hover:text-yellow-800 font-semibold text-sm" onclick="openResetModal({{ $user->id }}, '{{ $user->name }}')">
                                        Reset Pass
                                    </button>
                                    @if($user->is_protected)
                                        <span class="text-gray-400 text-sm cursor-not-allowed" title="Akun sistem tidak dapat dihapus">
                                            Hapus
                                        </span>
                                    @elseif(auth()->user()->id != $user->id)
                                        <form method="POST" action="/user/{{ $user->id }}" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm" onclick="return confirm('Yakin ingin menghapus user ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-sm cursor-not-allowed">
                                            Hapus
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>7
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada data user
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

<!-- Reset Password Modal -->
<div id="resetModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="card p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Reset Password</h2>
        
        <form id="resetForm" method="POST" onsubmit="submitResetForm(event)">
            @csrf
            <input type="hidden" id="userId" name="user_id">

            <div class="mb-4">
                <p class="text-gray-600 mb-4">Reset password untuk: <strong id="userName"></strong></p>
            </div>

            <div class="mb-4">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password Baru</label>
                <input type="password" id="password" name="password" required minlength="6" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                    placeholder="Masukkan password baru">
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                    placeholder="Konfirmasi password baru">
            </div>

            <div class="flex gap-3 justify-end">
                <button type="button" onclick="closeResetModal()" class="btn-secondary">
                    Batal
                </button>
                <button type="submit" class="btn-primary">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openResetModal(userId, userName) {
        document.getElementById('userId').value = userId;
        document.getElementById('userName').textContent = userName;
        document.getElementById('resetModal').classList.remove('hidden');
    }

    function closeResetModal() {
        document.getElementById('resetModal').classList.add('hidden');
        document.getElementById('resetForm').reset();
    }

    function submitResetForm(event) {
        event.preventDefault();
        const userId = document.getElementById('userId').value;
        const password = document.getElementById('password').value;
        const passwordConfirmation = document.getElementById('password_confirmation').value;

        if (password !== passwordConfirmation) {
            alert('Password tidak cocok!');
            return;
        }

        if (password.length < 6) {
            alert('Password minimal 6 karakter!');
            return;
        }

        // Submit form ke server
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/user/${userId}/reset-password`;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || 
                         document.querySelector('input[name="_token"]')?.value;
        
        form.innerHTML = `
            <input type="hidden" name="_token" value="${csrfToken}">
            <input type="hidden" name="password" value="${password}">
            <input type="hidden" name="password_confirmation" value="${passwordConfirmation}">
        `;
        
        document.body.appendChild(form);
        form.submit();
    }

    // Close modal when clicking outside
    document.getElementById('resetModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeResetModal();
        }
    });
</script>
@endsection
