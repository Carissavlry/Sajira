@extends('layouts.admin')
@section('title', 'Data Consumer')
@section('content')


{{-- Header: Search + Export --}}
<div class="flex items-center gap-3 mb-5">
    <div class="relative flex-1 max-w-sm">
        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
        </div>
        <input type="text" id="consumer-search"
            class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
            placeholder="Cari nama, email, atau nomor HP...">
    </div>
    <a href="{{ route('admin.consumers.export') }}"
       class="flex items-center gap-2 px-4 py-2.5 bg-green-600 text-white rounded-xl text-sm font-semibold hover:bg-green-700 transition flex-shrink-0">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
        <span class="hidden sm:inline">Export CSV</span>
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800 text-sm">Daftar Consumer</h3>
        <span class="text-xs text-gray-400 bg-gray-100 px-2.5 py-1 rounded-full font-medium">
            Total {{ $consumers->total() }} consumer
        </span>
    </div>

    @if($consumers->isEmpty())
        <div class="py-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
            </div>
            <p class="font-semibold text-gray-500">Belum ada consumer terdaftar</p>
        </div>
    @else
        {{-- Empty state live search --}}
        <div id="no-result" class="hidden py-16 text-center">
            <div class="w-16 h-16 rounded-2xl bg-gray-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
            </div>
            <p class="font-semibold text-gray-500">Tidak ada consumer ditemukan</p>
            <p class="text-sm text-gray-400 mt-1">Coba kata kunci lain</p>
        </div>

        {{-- Mobile --}}
        <div class="md:hidden divide-y divide-gray-100">
            @foreach($consumers as $consumer)
            <div class="p-4 consumer-row {{ $consumer->is_suspended ? 'bg-red-50' : '' }}"
                 data-search="{{ strtolower($consumer->name . ' ' . $consumer->email . ' ' . $consumer->phone) }}">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-full {{ $consumer->is_suspended ? 'bg-red-100' : 'bg-blue-100' }} flex items-center justify-center {{ $consumer->is_suspended ? 'text-red-500' : 'text-blue-600' }} font-bold text-sm flex-shrink-0">
                        {{ strtoupper(substr($consumer->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <p class="font-semibold text-gray-800 text-sm truncate">{{ $consumer->name }}</p>
                            @if($consumer->is_suspended)
                                <span class="px-1.5 py-0.5 bg-red-100 text-red-600 rounded text-[10px] font-bold flex-shrink-0">Suspended</span>
                            @endif
                        </div>
                        <p class="text-xs text-gray-400 truncate">{{ $consumer->email }}</p>
                    </div>
                    <a href="{{ route('admin.consumers.show', $consumer) }}"
                       class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold flex-shrink-0">Detail</a>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Desktop --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Consumer</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. HP</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Pesanan</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Bergabung</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($consumers as $consumer)
                    <tr class="transition consumer-row {{ $consumer->is_suspended ? 'opacity-60 hover:opacity-100 hover:bg-gray-50' : 'hover:bg-gray-50' }}"
                        data-search="{{ strtolower($consumer->name . ' ' . $consumer->email . ' ' . $consumer->phone) }}">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                @if($consumer->photo && !$consumer->is_suspended)
                                    <img src="{{ Storage::url($consumer->photo) }}" class="w-9 h-9 rounded-full object-cover flex-shrink-0">
                                @else
                                    <div class="w-9 h-9 rounded-full {{ $consumer->is_suspended ? 'bg-red-100' : 'bg-blue-100' }} flex items-center justify-center {{ $consumer->is_suspended ? 'text-red-500' : 'text-blue-600' }} font-bold text-xs flex-shrink-0">
                                        {{ strtoupper(substr($consumer->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold {{ $consumer->is_suspended ? 'text-red-700' : 'text-gray-800' }}">{{ $consumer->name }}</p>
                                    @if($consumer->is_suspended && $consumer->suspension_reason)
                                        <p class="text-xs text-red-400 mt-0.5 max-w-[180px] truncate" title="{{ $consumer->suspension_reason }}">
                                            Alasan: {{ $consumer->suspension_reason }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 {{ $consumer->is_suspended ? 'text-red-400' : 'text-gray-600' }}">{{ $consumer->email }}</td>
                        <td class="px-5 py-3.5 {{ $consumer->is_suspended ? 'text-red-400' : 'text-gray-600' }}">{{ $consumer->phone ?? '-' }}</td>
                        <td class="px-5 py-3.5">
                            <span class="font-bold {{ $consumer->is_suspended ? 'text-red-400' : 'text-blue-600' }}">{{ $consumer->orders_count }}</span>
                            <span class="text-xs text-gray-400 ml-1">pesanan</span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-400">{{ $consumer->created_at->format('d M Y') }}</td>
                        <td class="px-5 py-3.5">
                            @if($consumer->is_suspended)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-100 text-red-600 rounded-full text-xs font-semibold">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                    Suspended
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                    Aktif
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.consumers.show', $consumer) }}"
                                   class="px-3 py-1.5 bg-gray-100 text-gray-600 rounded-xl text-xs font-semibold hover:bg-gray-200 transition">
                                    Detail
                                </a>

                                @if($consumer->is_suspended)
                                    {{-- Tombol Aktifkan --}}
                                    <form method="POST" action="{{ route('admin.consumers.suspend', $consumer) }}">
                                        @csrf
                                        <button type="submit"
                                            onclick="return confirm('Aktifkan kembali akun {{ addslashes($consumer->name) }}?')"
                                            class="px-3 py-1.5 bg-green-100 text-green-700 rounded-xl text-xs font-semibold hover:bg-green-200 transition flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                            Aktifkan
                                        </button>
                                    </form>
                                @else
                                    {{-- Tombol Suspend → buka modal --}}
                                    <button onclick="openSuspendModal({{ $consumer->id }}, '{{ addslashes($consumer->name) }}')"
                                        class="px-3 py-1.5 bg-red-100 text-red-600 rounded-xl text-xs font-semibold hover:bg-red-200 transition flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                        Suspend
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="px-5 py-4 border-t border-gray-100">
            {{ $consumers->links() }}
        </div>
    @endif
</div>

{{-- ── Modal Suspend ─────────────────────────────────── --}}
<div id="suspend-modal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 items-center justify-center p-4" style="display:none">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6" onclick="event.stopPropagation()">
        {{-- Header --}}
        <div class="flex items-start gap-3 mb-5">
            <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-800 text-base">Suspend Akun Consumer</h3>
                <p class="text-sm text-gray-500 mt-0.5">Consumer: <span id="suspend-name" class="font-semibold text-gray-700"></span></p>
            </div>
        </div>

        {{-- Penjelasan --}}
        <div class="bg-red-50 border border-red-100 rounded-xl p-3 mb-5">
            <p class="text-xs text-red-700 font-semibold mb-1">Dampak suspend akun:</p>
            <ul class="text-xs text-red-600 space-y-0.5 list-disc list-inside">
                <li>Consumer tidak bisa login ke aplikasi</li>
                <li>Consumer tidak bisa melakukan pemesanan</li>
                <li>Riwayat pesanan tetap tersimpan</li>
                <li>Akun bisa diaktifkan kembali kapan saja</li>
            </ul>
        </div>

        <form id="suspend-form" method="POST">
            @csrf
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Alasan Suspend
                    <span class="text-red-500">*</span>
                    <span class="text-gray-400 font-normal">(wajib diisi)</span>
                </label>
                <select name="suspension_reason" id="suspend-reason-select"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent mb-2"
                    onchange="handleReasonSelect(this)">
                    <option value="">-- Pilih alasan --</option>
                    <option value="Melanggar ketentuan penggunaan platform">Melanggar ketentuan penggunaan platform</option>
                    <option value="Aktivitas mencurigakan atau penipuan">Aktivitas mencurigakan atau penipuan</option>
                    <option value="Spam atau penyalahgunaan sistem">Spam atau penyalahgunaan sistem</option>
                    <option value="Komplain dari merchant">Komplain dari merchant</option>
                    <option value="other">Lainnya (tulis manual)...</option>
                </select>
                <textarea id="suspend-reason-text" name="suspension_reason_manual" rows="3"
                    class="hidden w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent resize-none"
                    placeholder="Jelaskan alasan suspend secara detail..."></textarea>
                <p id="reason-error" class="hidden text-xs text-red-500 mt-1">Alasan suspend wajib diisi.</p>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeSuspendModal()"
                    class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-200 transition">
                    Batal
                </button>
                <button type="button" onclick="submitSuspend()"
                    class="flex-1 px-4 py-2.5 bg-red-500 text-white rounded-xl text-sm font-semibold hover:bg-red-600 transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    Suspend Akun
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// ── Live Search ───────────────────────────────────────────
document.getElementById('consumer-search').addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    let visible = 0;
    document.querySelectorAll('.consumer-row').forEach(row => {
        const data = row.dataset.search || '';
        const show = !q || data.includes(q);
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    const noResult = document.getElementById('no-result');
    if (noResult) noResult.classList.toggle('hidden', visible > 0 || !q);
});

// ── Modal Suspend ─────────────────────────────────────────
function openSuspendModal(id, name) {
    document.getElementById('suspend-name').textContent = name;
    document.getElementById('suspend-form').action = '/admin/consumers/' + id + '/suspend';
    document.getElementById('suspend-reason-select').value = '';
    document.getElementById('suspend-reason-text').value = '';
    document.getElementById('suspend-reason-text').classList.add('hidden');
    document.getElementById('reason-error').classList.add('hidden');
    document.getElementById('suspend-modal').style.display = 'flex';
}

function closeSuspendModal() {
    document.getElementById('suspend-modal').style.display = 'none';
}

document.getElementById('suspend-modal').addEventListener('click', function(e) {
    if (e.target === this) closeSuspendModal();
});

function handleReasonSelect(select) {
    const textarea = document.getElementById('suspend-reason-text');
    if (select.value === 'other') {
        textarea.classList.remove('hidden');
        textarea.focus();
    } else {
        textarea.classList.add('hidden');
        textarea.value = '';
    }
    document.getElementById('reason-error').classList.add('hidden');
}

function submitSuspend() {
    const select   = document.getElementById('suspend-reason-select');
    const textarea = document.getElementById('suspend-reason-text');
    const errEl    = document.getElementById('reason-error');
    const form     = document.getElementById('suspend-form');

    let reason = '';
    if (select.value === 'other') {
        reason = textarea.value.trim();
    } else {
        reason = select.value.trim();
    }

    if (!reason) {
        errEl.classList.remove('hidden');
        return;
    }

    // Inject reason ke form sebagai hidden input
    let hidden = form.querySelector('input[name="suspension_reason"]');
    if (!hidden) {
        hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'suspension_reason';
        form.appendChild(hidden);
    }
    hidden.value = reason;

    form.submit();
}
</script>
@endpush
