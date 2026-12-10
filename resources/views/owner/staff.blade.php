<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
    <title>Kelola Akun Staff - kasir.in | Kuah Kuwi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
</head>
<body class="bg-[#F8F9FA] h-screen overflow-hidden flex flex-col text-gray-800">

    @include('owner.partials.sidebar', ['pageTitle' => 'Kelola Akun Staff'])

    <main class="flex-1 px-6 py-4 overflow-y-auto">
        @if (session('success'))
            <div class="mb-3 px-4 py-2.5 rounded-xl bg-green-50 border border-green-200 text-green-700 text-xs font-semibold flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-3 px-4 py-2.5 rounded-xl bg-red-50 border border-red-200 text-[#D21F2B] text-xs font-semibold flex items-center justify-between">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">&times;</button>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-3 px-4 py-2.5 rounded-xl bg-red-50 border border-red-200 text-[#D21F2B] text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Manajemen Akun Pengguna</h2>
                <p class="text-[11px] text-gray-500">Atur hak akses login untuk Owner, Kasir, dan Staff Dapur Kuah Kuwi</p>
            </div>

            <button type="button" onclick="openAddStaffModal()"
                    class="px-4 py-2 rounded-xl bg-[#D21F2B] hover:bg-[#b51924] text-white text-xs font-bold shadow-sm transition">
                + Tambah Akun Staff
            </button>
        </div>

        <!-- 3 Ringkasan Role -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 mb-4">
            <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#D21F2B]">Akun Owner</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $users->where('role', 'owner')->count() }} <span class="text-xs font-normal text-gray-400">Pengguna</span></p>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-blue-700">Akun Kasir</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $users->where('role', 'kasir')->count() }} <span class="text-xs font-normal text-gray-400">Pengguna</span></p>
            </div>
            <div class="bg-white p-3.5 rounded-2xl border border-gray-200 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Akun Staff Dapur</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">{{ $users->where('role', 'staff_dapur')->count() }} <span class="text-xs font-normal text-gray-400">Pengguna</span></p>
            </div>
        </div>

        <!-- Tabel Daftar Pengguna -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#590D12] text-white text-[11px] font-bold uppercase tracking-wider">
                            <th class="py-3 px-4 text-center w-12">NO</th>
                            <th class="py-3 px-4">NAMA LENGKAP</th>
                            <th class="py-3 px-4">USERNAME LOGIN</th>
                            <th class="py-3 px-4">HAK AKSES (ROLE)</th>
                            <th class="py-3 px-4 text-center">TRANSAKSI DITANGANI</th>
                            <th class="py-3 px-4 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs">
                        @foreach ($users as $u)
                            <tr class="hover:bg-red-50/30 transition">
                                <td class="py-3.5 px-4 text-center font-semibold text-gray-400">{{ $loop->iteration }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-gray-900">{{ $u->name }}</span>
                                    @if ($u->id === Auth::id())
                                        <span class="ml-1.5 px-2 py-0.5 rounded-full bg-red-50 text-[#D21F2B] text-[10px] font-bold">Anda</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-mono text-gray-600">{{ $u->username }}</td>
                                <td class="py-3.5 px-4">
                                    @if ($u->role === 'owner')
                                        <span class="px-2.5 py-1 rounded-full bg-red-100 text-[#D21F2B] font-bold text-[11px]">Owner</span>
                                    @elseif ($u->role === 'kasir')
                                        <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-700 font-bold text-[11px]">Kasir</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 font-bold text-[11px]">Staff Dapur</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-gray-700">
                                    {{ $u->role === 'kasir' ? $u->transactions_count . ' nota' : '-' }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick='openEditStaffModal(@json($u))'
                                                class="px-3 py-1 rounded-lg border border-gray-200 hover:border-[#D21F2B] hover:text-[#D21F2B] font-bold text-[11px] transition">
                                            Edit / Reset PW
                                        </button>
                                        @if ($u->id !== Auth::id())
                                            <form action="{{ route('owner.staff.destroy', $u->id) }}" method="POST"
                                                  onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2.5 py-1 rounded-lg bg-red-50 hover:bg-[#D21F2B] text-[#D21F2B] hover:text-white font-bold text-[11px] transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal Tambah / Edit Akun Staff -->
<div id="staff-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-[2px] items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl p-6">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
            <h3 id="staff-modal-title" class="text-sm font-extrabold text-gray-900">Tambah Akun Staff</h3>
            <button type="button" onclick="closeStaffModal()" class="text-gray-400 hover:text-gray-700 text-xl font-bold leading-none">&times;</button>
        </div>

        <form id="staff-form" action="{{ route('owner.staff.store') }}" method="POST" class="space-y-3.5 text-xs">
            @csrf
            <input type="hidden" id="staff-method-input" name="_method" value="POST">

            <div>
                <label class="block font-bold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" id="staff-name" name="name" required placeholder="Contoh: Kasir Shift Sore"
                       class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Username Login</label>
                    <input type="text" id="staff-username" name="username" required placeholder="kasir_sore"
                           class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Hak Akses (Role)</label>
                    <select id="staff-role" name="role" required
                            class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
                        <option value="kasir">Kasir</option>
                        <option value="staff_dapur">Staff Dapur</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
            </div>

            <div>
                <label id="staff-password-label" class="block font-bold text-gray-700 mb-1">Password (min. 6 karakter)</label>
                <input type="password" id="staff-password" name="password" required placeholder="••••••••"
                       class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:border-[#D21F2B] focus:outline-none">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeStaffModal()" class="px-4 py-2 rounded-xl border border-gray-300 font-bold text-gray-600">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#D21F2B] hover:bg-[#b51924] text-white font-bold shadow-sm">
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>

@include('owner.partials.setting-modal')

<script>
    function openAddStaffModal() {
        document.getElementById('staff-modal-title').textContent = 'Tambah Akun Staff Baru';
        document.getElementById('staff-form').action = "{{ route('owner.staff.store') }}";
        document.getElementById('staff-method-input').value = 'POST';
        document.getElementById('staff-name').value = '';
        document.getElementById('staff-username').value = '';
        document.getElementById('staff-role').value = 'kasir';
        document.getElementById('staff-password').value = '';
        document.getElementById('staff-password').required = true;
        document.getElementById('staff-password-label').textContent = 'Password (min. 6 karakter)';

        const modal = document.getElementById('staff-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function openEditStaffModal(user) {
        document.getElementById('staff-modal-title').textContent = 'Edit Akun & Reset Password';
        document.getElementById('staff-form').action = `/owner/staff/${user.id}`;
        document.getElementById('staff-method-input').value = 'PUT';
        document.getElementById('staff-name').value = user.name;
        document.getElementById('staff-username').value = user.username;
        document.getElementById('staff-role').value = user.role;
        document.getElementById('staff-password').value = '';
        document.getElementById('staff-password').required = false;
        document.getElementById('staff-password-label').textContent = 'Password Baru (kosongkan jika tidak diubah)';

        const modal = document.getElementById('staff-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeStaffModal() {
        const modal = document.getElementById('staff-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
</body>
</html>