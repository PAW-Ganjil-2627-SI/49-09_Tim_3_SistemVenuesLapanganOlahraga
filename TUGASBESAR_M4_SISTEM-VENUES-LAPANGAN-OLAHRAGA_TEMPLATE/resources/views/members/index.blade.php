@extends('layouts.app')

@section('content')
<div class="space-y-4">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-base font-bold text-slate-900">Member</h1>
            <p class="text-xs text-slate-500">Master data pelanggan, level keanggotaan (Basic/Gold/VIP), dan status member</p>
        </div>
    </div>

    {{-- FORM INPUT / EDIT DI ATAS TABEL (KHUSUS ADMIN, TANPA MODAL) --}}
    @if(auth()->user()->role === 'admin')
    <div class="bg-white border border-slate-200 rounded-lg p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 id="form-title" class="text-xs font-bold text-slate-800">Registrasi Member Baru</h2>
            <button type="button" id="btn-batal" onclick="resetForm()" class="hidden text-xs text-slate-500 hover:text-slate-800 underline cursor-pointer">
                Batal Edit
            </button>
        </div>

        <form id="member-form" action="{{ route('members.store') }}" method="POST" class="grid grid-cols-2 md:grid-cols-3 gap-2.5 text-xs">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <div>
                <label class="block font-medium text-slate-700 mb-1">Kode Member</label>
                <input type="text" name="kode_member" id="kode_member" value="{{ old('kode_member') }}" placeholder="MBR-001" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-slate-900">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_member" id="nama_member" value="{{ old('nama_member') }}" placeholder="Dimas Anggara" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-slate-900">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">No. WhatsApp / HP</label>
                <input type="text" name="nomor_telephone_member" id="nomor_telephone_member" value="{{ old('nomor_telephone_member') }}" placeholder="08123456789" required
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-slate-900">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email_member" id="email_member" value="{{ old('email_member') }}" placeholder="nama@email.com"
                       class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg text-slate-900">
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Level Member</label>
                <select name="level_member" id="level_member" required class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg bg-white text-slate-900">
                    <option value="Basic">Basic</option>
                    <option value="Gold">Gold</option>
                    <option value="VIP">VIP</option>
                </select>
            </div>

            <div class="flex gap-2">
                <div class="flex-1">
                    <label class="block font-medium text-slate-700 mb-1">Status Keanggotaan</label>
                    <select name="status" id="status" class="w-full px-2.5 py-1.5 border border-slate-300 rounded-lg bg-white text-slate-900">
                        <option value="Aktif">Aktif</option>
                        <option value="Suspend">Suspend</option>
                        <option value="Expired">Expired</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" id="btn-submit" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-lg cursor-pointer whitespace-nowrap">
                        Simpan Member
                    </button>
                </div>
            </div>
        </form>
    </div>
    @endif

    {{-- FORM CARI & FILTER --}}
    <form method="GET" action="{{ route('members.index') }}" class="bg-white p-2.5 border border-slate-200 rounded-lg flex flex-wrap gap-2 text-xs">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode member, no telp, email..."
               class="flex-1 min-w-[180px] px-2.5 py-1.5 border border-slate-300 rounded-lg">

        <select name="level_member" class="px-2.5 py-1.5 border border-slate-300 rounded-lg bg-white text-slate-700">
            <option value="">Semua Level</option>
            <option value="Basic" {{ request('level_member') == 'Basic' ? 'selected' : '' }}>Basic</option>
            <option value="Gold" {{ request('level_member') == 'Gold' ? 'selected' : '' }}>Gold</option>
            <option value="VIP" {{ request('level_member') == 'VIP' ? 'selected' : '' }}>VIP</option>
        </select>

        <select name="status" class="px-2.5 py-1.5 border border-slate-300 rounded-lg bg-white text-slate-700">
            <option value="">Semua Status</option>
            <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Suspend" {{ request('status') == 'Suspend' ? 'selected' : '' }}>Suspend</option>
            <option value="Expired" {{ request('status') == 'Expired' ? 'selected' : '' }}>Expired</option>
        </select>

        <button type="submit" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-semibold cursor-pointer">
            Cari & Filter
        </button>

        @if(request()->hasAny(['search', 'level_member', 'status']))
            <a href="{{ route('members.index') }}" class="px-3 py-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200">
                Reset
            </a>
        @endif
    </form>

    {{-- TABEL DATA MEMBER --}}
    <div class="bg-white border border-slate-200 rounded-lg overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200 font-semibold">
                <tr>
                    <th class="py-2.5 px-3">Kode ID</th>
                    <th class="py-2.5 px-3">Nama Lengkap</th>
                    <th class="py-2.5 px-3">No. Telepon / WA</th>
                    <th class="py-2.5 px-3">Email</th>
                    <th class="py-2.5 px-3">Level Member</th>
                    <th class="py-2.5 px-3">Status</th>
                    @if(auth()->user()->role === 'admin')
                        <th class="py-2.5 px-3 text-center">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($members as $m)
                <tr class="hover:bg-slate-50">
                    <td class="py-2.5 px-3 font-mono font-medium text-slate-900">{{ $m->kode_member }}</td>
                    <td class="py-2.5 px-3 font-medium text-slate-900">{{ $m->nama_member }}</td>
                    <td class="py-2.5 px-3 font-mono">{{ $m->nomor_telephone_member }}</td>
                    <td class="py-2.5 px-3 text-slate-600">{{ $m->email_member ?? '-' }}</td>
                    <td class="py-2.5 px-3">
                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold {{ $m->level_member == 'VIP' ? 'bg-purple-50 text-purple-700 border border-purple-200' : ($m->level_member == 'Gold' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-700') }}">
                            {{ $m->level_member }}
                        </span>
                    </td>
                    <td class="py-2.5 px-3">
                        <span class="text-xs font-medium {{ $m->status == 'Aktif' ? 'text-emerald-700' : ($m->status == 'Suspend' ? 'text-amber-600' : 'text-slate-400') }}">
                            {{ ucfirst($m->status) }}
                        </span>
                    </td>
                    @if(auth()->user()->role === 'admin')
                    <td class="py-2.5 px-3 text-center space-x-2">
                        <button type="button" onclick='editMember(@json($m))' class="text-blue-600 hover:text-blue-800 font-medium cursor-pointer">
                            Edit
                        </button>
                        <form action="{{ route('members.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus member {{ $m->nama_member }}?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-rose-600 cursor-pointer">Hapus</button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="py-8 text-center text-slate-400 italic">
                        Belum ada data pelanggan / member.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(auth()->user()->role === 'admin')
<script>
    function editMember(m) {
        document.getElementById('form-title').innerText = 'Edit Data Member (' + m.kode_member + ')';
        document.getElementById('member-form').action = '/members/' + m.id;
        document.getElementById('form-method').value = 'PUT';
        document.getElementById('kode_member').value = m.kode_member;
        document.getElementById('kode_member').disabled = true;
        document.getElementById('kode_member').classList.add('bg-slate-100', 'text-slate-500');
        document.getElementById('nama_member').value = m.nama_member;
        document.getElementById('nomor_telephone_member').value = m.nomor_telephone_member;
        document.getElementById('email_member').value = m.email_member || '';
        document.getElementById('level_member').value = m.level_member;
        document.getElementById('status').value = m.status;
        document.getElementById('btn-submit').innerText = 'Perbarui Data';
        document.getElementById('btn-batal').classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetForm() {
        document.getElementById('form-title').innerText = 'Registrasi Member Baru';
        document.getElementById('member-form').action = "{{ route('members.store') }}";
        document.getElementById('form-method').value = 'POST';
        document.getElementById('member-form').reset();
        document.getElementById('kode_member').disabled = false;
        document.getElementById('kode_member').classList.remove('bg-slate-100', 'text-slate-500');
        document.getElementById('btn-submit').innerText = 'Simpan Member';
        document.getElementById('btn-batal').classList.add('hidden');
    }
</script>
@endif
@endsection