@extends('layouts.table-layout')
@section('title', 'گزارش ذخیره‌شده')
@section('header') @include('partials.header') @endsection
@section('h1', 'گزارش ذخیره‌شده')
@section('btn2')
    <div class="no-print flex gap-2">
        <a href="{{ route('cost-estimation-snapshots.index', ['part_id' => $snapshot->part_id]) }}"
            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm">تاریخچه قطعه</a><button
            onclick="window.print()" class="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white">چاپ A4</button>
    </div>
@endsection
@section('table')
    @php($data = $snapshot->snapshot_data)
    @php($usd = fn($value) => number_format((float) $value, 4))
    <div class="mb-5 rounded-xl border border-slate-200 bg-white p-5">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <p class="text-xs text-slate-500">قطعه</p>
                <p class="mt-1 font-bold">{{ $snapshot->part_code }} - {{ $snapshot->part_name }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">تاریخ ذخیره</p>
                <p class="mt-1 font-bold">{{ $snapshot->created_at->format('Y/m/d H:i:s') }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">نرخ استفاده‌شده دلار (ریال)</p>
                <p class="mt-1 font-bold">{{ number_format($snapshot->exchange_rate) }}</p>
            </div>
        </div>
        <div class="mt-5 grid grid-cols-1 gap-4 border-t pt-4 sm:grid-cols-3">
            <div>
                <p class="text-xs text-slate-500">هزینه مواد</p>
                <p class="mt-1 font-bold">{{ $usd($snapshot->material_cost_usd) }} دلار</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">هزینه فرآیندها</p>
                <p class="mt-1 font-bold">{{ $usd($snapshot->process_cost_usd) }} دلار</p>
            </div>
            <div>
                <p class="text-xs text-slate-500">قیمت نهایی</p>
                <p class="mt-1 text-lg font-extrabold text-orange-700">{{ number_format($snapshot->total_cost_irr) }} ریال
                </p>
                <p class="text-xs text-slate-500">{{ $usd($snapshot->total_cost_usd) }} دلار</p>
            </div>
        </div>
        @if ($snapshot->exchange_rate_source)
            <p class="mt-4 break-all text-xs text-slate-500">منبع نرخ: {{ $snapshot->exchange_rate_source }}</p>
        @endif
        @if ($snapshot->exchange_rate_fetched_at)
            <p class="mt-1 text-xs text-slate-500">زمان دریافت نرخ:
                {{ $snapshot->exchange_rate_fetched_at->format('Y/m/d H:i:s') }}</p>
        @endif
        @if ($snapshot->exchange_rate_published_at)
            <p class="mt-1 text-xs text-slate-500">تاریخ انتشار نرخ:
                {{ $snapshot->exchange_rate_published_at->format('Y/m/d') }}</p>
        @endif
    </div>

    <section class="mb-8 rounded-xl border border-slate-200 bg-white p-5">
        <h2 class="mb-3 font-bold">جزئیات مواد</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-right text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="p-2">ماده</th>
                        <th class="p-2">مقدار</th>
                        <th class="p-2">نرخ واحد (دلار)</th>
                        <th class="p-2">هزینه (دلار)</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($data['materials'] ?? [] as $material)
                        <tr>
                            <td class="p-2">{{ $material['name'] }}</td>
                            <td class="p-2">{{ $material['quantity'] }}</td>
                            <td class="p-2">{{ $usd($material['unit_price']) }}</td>
                            <td class="p-2">{{ $usd($material['cost']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="mb-8">
        <h2 class="mb-3 font-bold">جزئیات فرآیندها</h2>
        @foreach ($data['processes'] ?? [] as $process)
            <div class="mb-4 rounded-xl border border-slate-200 bg-white p-5">
                <div class="flex flex-wrap justify-between gap-2">
                    <h3 class="font-bold">{{ $process['name'] }}</h3><strong
                        class="text-orange-700">{{ $usd($process['final_cost']) }} دلار</strong>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-3 text-sm sm:grid-cols-4">
                    <div>مقدار: {{ $process['quantity'] }}</div>
                    <div>نرخ: {{ $usd($process['rate']) }} دلار</div>
                    <div>هزینه پایه: {{ $usd($process['base_cost']) }} دلار</div>
                    <div>ضریب: {{ number_format($process['coefficient'], 4) }}</div>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-right text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="p-2">عامل</th>
                                <th class="p-2">وزن</th>
                                <th class="p-2">مقدار واقعی</th>
                                <th class="p-2">حاصل‌ضرب</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @foreach ($process['factors'] ?? [] as $factor)
                                <tr>
                                    <td class="p-2">{{ $factor['factor'] }}</td>
                                    <td class="p-2">{{ $factor['weight'] }}</td>
                                    <td class="p-2">{{ $factor['value'] }}</td>
                                    <td class="p-2">{{ number_format($factor['result'], 4) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </section>
@endsection
@section('script')
    <style>
        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            body * {
                visibility: hidden;
            }

            main,
            main * {
                visibility: visible;
            }

            aside,
            nav,
            header,
            .no-print {
                display: none !important;
            }

            main {
                position: absolute;
                inset: 0;
                width: 100%;
                overflow: visible !important;
                padding: 0 !important;
            }

            main>div {
                max-width: none !important;
            }

            section,
            tr {
                break-inside: avoid;
            }

            .shadow-sm {
                box-shadow: none !important;
            }
        }
    </style>
@endsection
