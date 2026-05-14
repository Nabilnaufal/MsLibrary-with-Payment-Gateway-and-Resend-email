@extends('layouts.app')

@section('title', 'Upgrade Plan')

@section('content')

    {{-- FULL BODY GRADIENT SECTION --}}
    <div class="relative left-1/2 w-screen -translate-x-1/2 -mt-8 -mb-8 overflow-hidden px-4 pb-12 pt-0 sm:px-6 lg:px-8">

        {{-- FULL SCREEN SOFT GRADIENT BACKGROUND --}}
        <div class="pointer-events-none absolute inset-0">

            {{-- BASE WHITE FADE --}}
            <div class="absolute inset-0 bg-white"></div>

            {{-- CENTER COLOR AREA --}}
            <div
                class="absolute left-1/2 top-0 h-[570px] w-[900px] -translate-x-1/2 rounded-b-full bg-[radial-gradient(circle_at_center,rgba(99,102,241,0.24)_0%,rgba(14,165,233,0.16)_28%,rgba(34,211,238,0.10)_45%,rgba(255,255,255,0)_72%)] blur-[4px]">
            </div>

            {{-- STRONGER CENTER GLOW --}}
            <div
                class="absolute left-1/2 top-20 h-[390px] w-[615px] -translate-x-1/2 rounded-full bg-[radial-gradient(circle_at_center,rgba(79,70,229,0.24)_0%,rgba(56,189,248,0.16)_38%,rgba(255,255,255,0)_70%)] blur-[60px]">
            </div>

            {{-- CYAN SOFT SIDE --}}
            <div class="absolute left-[20%] top-36 h-[315px] w-[315px] rounded-full bg-cyan-300/18 blur-[90px]">
            </div>

            {{-- INDIGO SOFT SIDE --}}
            <div class="absolute right-[18%] top-28 h-[345px] w-[345px] rounded-full bg-indigo-400/18 blur-[95px]">
            </div>

            {{-- BOTTOM WHITE FADE --}}
            <div class="absolute inset-x-0 bottom-0 h-[270px] bg-gradient-to-b from-transparent via-white/80 to-white">
            </div>

        </div>

        {{-- CONTENT --}}
        <div class="relative z-10 mx-auto max-w-6xl px-0 pb-6 pt-9 lg:pb-8 lg:pt-10">

            {{-- HEADER SECTION --}}
            <div class="mx-auto mb-10 max-w-2xl text-center">
                <div
                    class="mb-4 inline-flex items-center rounded-full border border-indigo-200 bg-white/70 px-4 py-1.5 text-xs font-bold text-indigo-600 shadow-sm backdrop-blur">
                    Premium Membership
                </div>

                <h1 class="mb-4 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-5xl">
                    Upgrade Plan
                    <span
                        class="mt-1.5 block bg-gradient-to-r from-indigo-600 via-sky-500 to-cyan-500 bg-clip-text text-transparent">
                        {{ $Setting->library_name }}
                    </span>
                </h1>

                <p class="mx-auto max-w-xl text-base leading-relaxed text-slate-600 mb-12">
                    Pilih paket membership terbaik untuk pengalaman peminjaman buku yang lebih nyaman,
                    fleksibel, dan premium.
                </p>
            </div>

            {{-- PRICING GRID --}}
            <div class="mx-auto grid max-w-6xl grid-cols-1 gap-6 lg:grid-cols-3 lg:items-stretch">

                {{-- PLAN: FREE --}}
                <div
                    class="group relative flex min-h-[465px] flex-col rounded-[28px] border border-slate-200/80 bg-white/85 p-7 shadow-lg shadow-slate-200/60 backdrop-blur-md transition-all duration-300 hover:-translate-y-1.5 hover:bg-white hover:shadow-xl hover:shadow-slate-300/50">

                    <div
                        class="pointer-events-none absolute inset-0 rounded-[28px] bg-gradient-to-b from-white via-white/80 to-slate-50/60">
                    </div>

                    <div class="relative z-10 text-center">
                        <span
                            class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[11px] font-black tracking-wide text-emerald-600">
                            ACTIVE
                        </span>

                        <h3 class="mt-6 text-3xl font-black tracking-tight text-slate-950">
                            Free
                        </h3>

                        <p class="mt-3 min-h-[42px] text-sm leading-relaxed text-slate-600">
                            Plan standar untuk member dengan fitur dasar perpustakaan.
                        </p>
                    </div>

                    <div class="relative z-10 mt-7 text-center">
                        <div class="flex items-end justify-center gap-2">
                            <span class="text-4xl font-semibold tracking-tight text-slate-900">
                                Rp0
                            </span>

                            <span class="pb-1.5 text-xs font-medium text-slate-500">
                                /selamanya
                            </span>
                        </div>
                    </div>

                    <button disabled
                        class="relative z-10 mt-7 w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 py-3 text-xs font-black text-slate-400">
                        Current Plan
                    </button>

                    <ul class="relative z-10 mt-7 space-y-3.5 border-t border-slate-200 pt-7">
                        <li class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-700">
                            <span>Pinjam hingga 3 buku</span>
                            <span class="text-slate-400">✓</span>
                        </li>

                        <li class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-700">
                            <span>Durasi pinjam 14 hari</span>
                            <span class="text-slate-400">✓</span>
                        </li>


                        <li class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-700">
                            <span>Kartu member digital</span>
                            <span class="text-slate-400">✓</span>
                        </li>
                    </ul>

                </div>

                {{-- PLAN: VIP --}}
                <div
                    class="group relative z-20 flex min-h-[510px] flex-col rounded-[30px] border-2 border-indigo-500/80 bg-white/90 p-7 shadow-xl shadow-indigo-200/70 backdrop-blur-md transition-all duration-300 hover:-translate-y-2 hover:bg-white hover:shadow-2xl hover:shadow-indigo-300/70 lg:-mt-6">

                    {{-- SOFT CARD GRADIENT --}}
                    <div
                        class="pointer-events-none absolute inset-0 rounded-[30px] bg-[radial-gradient(circle_at_top,rgba(99,102,241,0.16),transparent_42%),linear-gradient(to_bottom,rgba(255,255,255,0.95),rgba(255,255,255,0.88),rgba(239,246,255,0.55))]">
                    </div>

                    <div
                        class="pointer-events-none absolute -top-20 left-1/2 h-56 w-56 -translate-x-1/2 rounded-full bg-indigo-500/12 blur-[80px]">
                    </div>

                    <div
                        class="absolute -top-4 left-1/2 z-20 -translate-x-1/2 rounded-full bg-gradient-to-r from-indigo-600 to-blue-600 px-5 py-1.5 text-[11px] font-black tracking-wide text-white shadow-lg shadow-indigo-500/30">
                        MOST POPULAR
                    </div>

                    <div class="relative z-10 text-center">
                        <span
                            class="inline-flex rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-[11px] font-black tracking-wide text-indigo-600">
                            BEST VALUE
                        </span>

                        <h3 class="mt-6 text-4xl font-black tracking-tight text-slate-950">
                            VIP Member
                        </h3>

                        <p class="mt-3 min-h-[42px] text-sm leading-relaxed text-slate-600">
                            Prioritas akses dan limit peminjaman jauh lebih besar.
                        </p>
                    </div>

                    <div class="relative z-10 mt-7 text-center">
                        <div class="flex items-end justify-center gap-2">
                            <span class="text-4xl font-semibold tracking-tight text-slate-900">
                                Rp 89.000
                            </span>

                            <span class="pb-2 text-xs font-medium text-slate-500">
                                /selamanya
                            </span>
                        </div>
                    </div>

                    @if (Auth::user()->tipe === 'vip')
                        <button disabled
                            class="relative z-10 mt-7 w-full cursor-not-allowed rounded-xl border border-indigo-200 bg-indigo-50 py-3 text-xs font-black text-indigo-400">
                            Already Purchased
                        </button>
                    @else
                        <button type="button" id="pay-button"
                            class="relative z-10 mt-7 w-full rounded-xl bg-gradient-to-r from-indigo-600 to-blue-600 py-3 text-xs font-black text-white shadow-lg shadow-indigo-500/30 transition-all duration-300 hover:scale-[1.02] hover:shadow-xl hover:shadow-indigo-500/40">
                            Upgrade Sekarang
                        </button>
                    @endif

                    <ul class="relative z-10 mt-7 space-y-3.5 border-t border-slate-200 pt-7">
                        <li class="flex items-center justify-between gap-3 text-xs font-bold text-slate-800">
                            <span>Pinjam hingga 10 buku</span>
                            <span class="text-indigo-600">✓</span>
                        </li>

                        <li class="flex items-center justify-between gap-3 text-xs font-bold text-slate-800">
                            <span>Durasi pinjam 14 hari</span>
                            <span class="text-indigo-600">✓</span>
                        </li>

                        <li class="flex items-center justify-between gap-3 text-xs font-bold text-slate-800">
                            <span>Prioritas peminjaman</span>
                            <span class="text-indigo-600">✓</span>
                        </li>

                        <li class="flex items-center justify-between gap-3 text-xs font-bold text-slate-800">
                            <span>Kartu member digital</span>
                            <span class="text-indigo-600">✓</span>
                        </li>

                    </ul>

                </div>

                {{-- PLAN: DEWA --}}
                <div
                    class="group relative flex min-h-[465px] flex-col rounded-[28px] border border-slate-200/80 bg-white/85 p-7 shadow-lg shadow-slate-200/60 backdrop-blur-md transition-all duration-300 hover:-translate-y-1.5 hover:bg-white hover:shadow-xl hover:shadow-amber-200/60">

                    <div
                        class="pointer-events-none absolute inset-0 rounded-[28px] bg-[radial-gradient(circle_at_top,rgba(251,191,36,0.13),transparent_40%),linear-gradient(to_bottom,rgba(255,255,255,0.95),rgba(255,255,255,0.82),rgba(255,251,235,0.55))]">
                    </div>

                    <div
                        class="pointer-events-none absolute -bottom-20 -right-16 h-56 w-56 rounded-full bg-amber-400/12 blur-[80px]">
                    </div>

                    <div class="relative z-10 text-center">
                        <span
                            class="inline-flex rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[11px] font-black tracking-wide text-amber-600">
                            COMING SOON
                        </span>

                        <h3 class="mt-6 text-3xl font-black tracking-tight text-slate-950">
                            Paket Dewa Maharaja
                        </h3>

                        <p class="mt-3 min-h-[42px] text-sm leading-relaxed text-slate-600">
                            Yang Beli Ini Auto Jadi Dewa Dan Bisa jadi presiden
                        </p>
                    </div>

                    <div class="relative z-10 mt-7 text-center">
                        <div class="flex items-end justify-center gap-2">
                            <span class="text-4xl font-semibold tracking-tight text-slate-900">
                                ???
                            </span>

                            <span class="pb-1.5 text-xs font-medium text-slate-500">
                                /menit
                            </span>
                        </div>
                    </div>

                    <button disabled
                        class="relative z-10 mt-7 w-full cursor-not-allowed rounded-xl border border-amber-200 bg-amber-50 py-3 text-xs font-black text-amber-500">
                        Tidak Akan Mampu Kau beli
                    </button>

                    <ul class="relative z-10 mt-7 space-y-3.5 border-t border-slate-200 pt-7">
                        <li class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-700">
                            <span>Bisa Mengakses Perpustakaan Abad Kekosongan </span>
                            <span class="text-amber-500">✓</span>
                        </li>

                        <li class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-700">
                            <span>Perpustakaan Nya jadi punyamu</span>
                            <span class="text-amber-500">✓</span>
                        </li>

                        <li class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-700">
                            <span>Surat Tanah Dan Bangunan akan Menjadi Milikmu</span>
                            <span class="text-amber-500">✓</span>
                        </li>

                        <li class="flex items-center justify-between gap-3 text-xs font-semibold text-slate-700">
                            <span>Bisa Berenang Di perpustakaan</span>
                            <span class="text-amber-500">✓</span>
                        </li>
                    </ul>

                </div>

            </div>
        </div>
    </div>

    {{-- scriptsnapy --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>

    <script>
        const payButton = document.getElementById('pay-button');

        if (payButton) {
            payButton.addEventListener('click', async function() {
                payButton.disabled = true;
                payButton.innerText = 'Memproses...';

                try {
                    const response = await fetch("{{ route('membership.pay') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        },
                        body: JSON.stringify({})
                    });

                    const data = await response.json();

                    if (data.status === 'already_vip') {
                        alert(data.message);
                        window.location.href = "{{ route('dashboard') }}";
                        return;
                    }

                    if (data.status !== 'success') {
                        alert(data.message ?? 'Gagal membuat transaksi.');
                        payButton.disabled = false;
                        payButton.innerText = 'Upgrade Sekarang';
                        return;
                    }

                    window.snap.pay(data.snap_token, {
                        onSuccess: function() {
                            window.location.href = `/membership/success/${data.order_id}`;
                        },

                        onPending: function() {
                            window.location.href = `/membership/pending/${data.order_id}`;
                        },

                        onError: function() {
                            alert('Pembayaran gagal. Silakan coba lagi.');
                            payButton.disabled = false;
                            payButton.innerText = 'Upgrade Sekarang';
                        },

                        onClose: function() {
                            payButton.disabled = false;
                            payButton.innerText = 'Upgrade Sekarang';
                        }
                    });

                } catch (error) {
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                    payButton.disabled = false;
                    payButton.innerText = 'Upgrade Sekarang';
                }
            });
        }
    </script>
@endsection
