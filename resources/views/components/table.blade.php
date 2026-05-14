@props([
    'striped' => false,
    'hoverable' => true,
])

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table {{ $attributes->merge(['class' => 'min-w-full divide-y divide-slate-200']) }}>
            @if(isset($head))
            <thead class="bg-slate-50">
                {{ $head }}
            </thead>
            @endif
            
            <tbody class="divide-y divide-slate-200 {{ $striped ? '[&>tr:nth-child(even)]:bg-slate-50' : '' }} {{ $hoverable ? '[&>tr]:hover:bg-slate-50' : '' }}">
                {{ $slot }}
            </tbody>
            
            @if(isset($foot))
            <tfoot class="bg-slate-50">
                {{ $foot }}
            </tfoot>
            @endif
        </table>
    </div>
    
    @if(isset($pagination))
    <div class="px-6 py-4 border-t border-slate-200">
        {{ $pagination }}
    </div>
    @endif
</div>
