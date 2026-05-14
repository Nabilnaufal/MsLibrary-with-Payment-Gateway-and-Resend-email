@extends('layouts.app')

@section('title', 'Membership Card')

@section('content')
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-900">Membership Card</h1>
        <p class="text-slate-500 mt-1">Kartu Digital Perpustakaanmu</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Card Preview -->
        <div>
            <h2 class="text-lg font-semibold text-slate-900 mb-4">Card Preview</h2>

            <!-- Front of Card -->
            <div id="print-area">
                <div
                    class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-3xl p-6 text-white shadow-2xl shadow-blue-600/25 mb-4 relative overflow-hidden">
                    <!-- Decorative elements -->
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2">
                    </div>

                    <!-- Card Content -->
                    <div class="relative">
                        <!-- Header -->
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                        </path>
                                    </svg>
                                </div>
                                <span class="text-lg font-bold">LibraryMS</span>
                            </div>
                            <span class="text-xs font-medium bg-white/20 px-3 py-1 rounded-full">MEMBER</span>
                        </div>

                        <!-- Member Info -->
                        <div class="mb-6">
                            <p class="text-sm text-white/70 uppercase tracking-wider">Member Name</p>
                            <p class="text-xl font-bold mt-1">{{ Auth::user()->name ?? 'John Doe' }}</p>
                        </div>

                        <!-- Card Details -->
                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-sm text-white/70 uppercase tracking-wider">Member ID</p>
                                <p class="text-lg font-mono font-bold mt-1">{{ Auth::user()->memid ?? 'Eror' }}</p>
                            </div>
                            <div class="text-right">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Actions & Info -->
        <div class="space-y-6">
            <!-- Actions -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Card Actions</h2>

                <div class="space-y-3">
                    <x-button class="w-full" variant="primary" as="a" href="{{ route('member.card.download') }}">
                        <x-icon name="download" class="w-4 h-4" />
                        Download Card
                    </x-button>
                    <x-button class="w-full" variant="outline" onclick='window.print()'>
                        <x-icon name="print" class="w-4 h-4" />
                        Print Card
                    </x-button>
                </div>
            </x-card>

            <!-- Membership Info -->
            <x-card>
                <h2 class="text-lg font-semibold text-slate-900 mb-4">Informasi Membership</h2>

                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                        <span class="text-sm text-slate-500">Member Sejak</span>
                        <span
                            class="text-sm font-medium text-slate-900">{{ Auth::user()->created_at->format('d-m-Y') ?? '' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                        <span class="text-sm text-slate-500">Tipe Membership</span>
                        <x-badge type="primary">{{ Auth::user()->tipe }}</x-badge>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-slate-100">
                        <span class="text-sm text-slate-500">Limit Pinjaman</span>
                        <span class="text-sm font-medium text-slate-900">{{ $maxBooks }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3">
                        <span class="text-sm text-slate-500">Status</span>
                        <x-badge type="success" dot>Aktif</x-badge>
                    </div>
                </div>
            </x-card>

            <!-- Renewal Notice -->
            <x-alert type="info" :dismissible="false">
                Mohon <strong>Jangan Hilangkan</strong> Kartumu, Karna aku ga suka kau Jika kau menghilangkanya
            </x-alert>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            #print-area,
            #print-area * {
                visibility: visible;
            }

            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            /* optional: hilangkan tombol & elemen lain */
            button,
            nav,
            header,
            footer {
                display: none !important;
            }
        }
    </style>
@endsection
