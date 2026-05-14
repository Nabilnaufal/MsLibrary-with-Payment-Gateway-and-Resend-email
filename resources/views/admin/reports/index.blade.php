@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Reports</h1>
            <p class="text-slate-500 mt-1">Generate and export library reports</p>
        </div>
    </div>

    <!-- Report Types -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Borrowing Report -->
        <x-card hover>
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <x-icon name="exchange" class="w-6 h-6 text-blue-600" />
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-slate-900">Borrowing Report</h3>
                    <p class="text-sm text-slate-500 mt-1">View all borrowing transactions for a period</p>
                    <x-button size="sm" class="mt-4" onclick="openModal('borrowing-report')">Generate</x-button>
                </div>
            </div>
        </x-card>

        <!-- Overdue Report -->
        <x-card hover>
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <x-icon name="clock" class="w-6 h-6 text-red-600" />
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-slate-900">Overdue Report</h3>
                    <p class="text-sm text-slate-500 mt-1">List of all overdue books and fines</p>
                    <x-button size="sm" class="mt-4" onclick="openModal('overdue-report')">Generate</x-button>
                </div>
            </div>
        </x-card>

        <!-- Inventory Report -->
        <x-card hover>
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <x-icon name="book" class="w-6 h-6 text-emerald-600" />
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-slate-900">Inventory Report</h3>
                    <p class="text-sm text-slate-500 mt-1">Complete book inventory with status</p>
                    <x-button size="sm" class="mt-4" onclick="openModal('inventory-report')">Generate</x-button>
                </div>
            </div>
        </x-card>

        <!-- Member Report -->
        <x-card hover>
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <x-icon name="users" class="w-6 h-6 text-indigo-600" />
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-slate-900">Member Report</h3>
                    <p class="text-sm text-slate-500 mt-1">Member statistics and activity</p>
                    <x-button size="sm" class="mt-4" onclick="openModal('member-report')">Generate</x-button>
                </div>
            </div>
        </x-card>

        <!-- Fine Collection Report -->
        <x-card hover>
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <x-icon name="card" class="w-6 h-6 text-amber-600" />
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-slate-900">Fine Collection</h3>
                    <p class="text-sm text-slate-500 mt-1">Fine collection summary and details</p>
                    <x-button size="sm" class="mt-4" onclick="openModal('fine-report')">Generate</x-button>
                </div>
            </div>
        </x-card>

        <!-- Popular Books Report -->
        <x-card hover>
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <x-icon name="chart" class="w-6 h-6 text-pink-600" />
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-slate-900">Popular Books</h3>
                    <p class="text-sm text-slate-500 mt-1">Most borrowed books analysis</p>
                    <x-button size="sm" class="mt-4" onclick="openModal('popular-report')">Generate</x-button>
                </div>
            </div>
        </x-card>
    </div>

    <!-- Recent Reports -->
    <x-card>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Recent Reports</h2>
        </div>

        <div class="overflow-x-auto -mx-6">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">Report Name</th>
                        <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">Type</th>
                        <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">Generated</th>
                        <th class="text-left text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">Generated By</th>
                        <th class="text-right text-xs font-medium text-slate-500 uppercase tracking-wider px-6 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @php
                        $reports = [
                            ['name' => 'Borrowing Report - April 2024', 'type' => 'Borrowing', 'date' => 'Apr 20, 2024', 'by' => 'Admin'],
                            ['name' => 'Monthly Overdue Summary', 'type' => 'Overdue', 'date' => 'Apr 19, 2024', 'by' => 'Sarah'],
                            ['name' => 'Q1 Inventory Report', 'type' => 'Inventory', 'date' => 'Apr 15, 2024', 'by' => 'Admin'],
                            ['name' => 'New Members - March 2024', 'type' => 'Member', 'date' => 'Apr 10, 2024', 'by' => 'Mike'],
                        ];
                    @endphp
                    @foreach($reports as $report)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $report['name'] }}</td>
                            <td class="px-6 py-4">
                                <x-badge type="info">{{ $report['type'] }}</x-badge>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $report['date'] }}</td>
                            <td class="px-6 py-4 text-sm text-slate-600">{{ $report['by'] }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <button type="button" class="p-2 rounded-lg text-slate-400 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="View">
                                        <x-icon name="eye" class="w-4 h-4" />
                                    </button>
                                    <button type="button" class="p-2 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition-colors" title="Download">
                                        <x-icon name="download" class="w-4 h-4" />
                                    </button>
                                    <button type="button" class="p-2 rounded-lg text-slate-400 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Print">
                                        <x-icon name="print" class="w-4 h-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card>

    <!-- Report Generation Modal -->
    <x-modal name="borrowing-report" title="Generate Borrowing Report" maxWidth="md">
        <form action="#" method="POST" class="space-y-5">
            @csrf
            
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label for="start_date" class="block text-sm font-medium text-slate-700">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-colors">
                </div>
                <div class="space-y-1.5">
                    <label for="end_date" class="block text-sm font-medium text-slate-700">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-colors">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="format" class="block text-sm font-medium text-slate-700">Export Format</label>
                <select name="format" id="format" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 transition-colors">
                    <option value="pdf">PDF</option>
                    <option value="excel">Excel</option>
                    <option value="csv">CSV</option>
                </select>
            </div>

            <div class="flex gap-3 pt-4">
                <x-button type="button" variant="outline" class="flex-1" onclick="closeModal('borrowing-report')">Cancel</x-button>
                <x-button type="submit" class="flex-1">
                    <x-icon name="download" class="w-4 h-4" />
                    Generate
                </x-button>
            </div>
        </form>
    </x-modal>
@endsection
