@extends('layouts.table-layout')

@section('title', 'محاسبات نهایی')
@section('header')
    @include('partials.header')
@endsection
@section('h1', 'محاسبات نهایی')

@section('btn2')
    <div class="flex flex-wrap gap-2 no-print">
        <a href="{{ route('cost-estimation-snapshots.index', ['part_id' => $part->id]) }}"
            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">تاریخچه
            این قطعه</a>
        <a href="{{ route('cost-estimation-snapshots.index') }}"
            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">همه
            گزارش‌ها</a>
        <button type="button" onclick="window.print()"
            class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">چاپ A4</button>
    </div>
@endsection

@section('table')
    <div class="mb-6 hidden print:block">
        <h1 class="text-xl font-bold">گزارش محاسبه قیمت تمام‌شده</h1>
        <p class="mt-2 text-sm">کد قطعه: {{ $part->code }} | نام قطعه: {{ $part->name }}</p>
        <p class="text-sm">تاریخ تهیه گزارش: {{ now()->format('Y/m/d H:i') }}</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 no-print">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if ($exchangeRateError)
        <div class="mb-4 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 no-print">
            {{ $exchangeRateError }}</div>
    @endif

    @php
        $usd = fn($value) => number_format((float) $value, 4, '.', ',');
        $irr = fn($value) => number_format((float) $value, 0, '.', ',');
        $previousUsd = $latestSnapshot?->total_cost_usd;
        $differenceUsd = $previousUsd !== null ? $result['totalCost'] - (float) $previousUsd : null;
        $differencePercent =
            $previousUsd !== null && (float) $previousUsd != 0 ? ($differenceUsd / (float) $previousUsd) * 100 : null;
    @endphp

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">قطعه</p>
            <p class="mt-2 font-bold text-slate-800">{{ $part->code }} - {{ $part->name }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">هزینه مواد</p>
            <p class="mt-2 font-bold text-slate-800">{{ $usd($result['materialCost']) }} <span class="text-xs">دلار</span>
            </p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">هزینه فرآیندها</p>
            <p class="mt-2 font-bold text-slate-800">{{ $usd($result['processCost']) }} <span class="text-xs">دلار</span>
            </p>
        </div>
        <div class="rounded-xl border border-orange-200 bg-orange-50 p-5 shadow-sm">
            <p class="text-xs font-semibold text-orange-700">قیمت تمام‌شده جدید</p>
            <p class="mt-2 text-lg font-extrabold text-orange-800">{{ $usd($result['totalCost']) }} <span
                    class="text-xs">دلار</span></p>
        </div>
    </div>

    <section class="mb-8 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-bold text-slate-800">مقایسه با آخرین محاسبه ذخیره‌شده</h2>
            @if ($latestSnapshot)
                <span class="text-xs text-slate-500">آخرین ذخیره:
                    {{ $latestSnapshot->created_at->format('Y/m/d H:i') }}</span>
            @endif
        </div>
        @if ($latestSnapshot)
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <p class="text-xs text-slate-500">قیمت قبلی</p>
                    <p class="mt-1 font-bold text-slate-800">{{ $usd($previousUsd) }} دلار</p>
                    <p class="mt-1 text-xs text-slate-500">{{ number_format($latestSnapshot->total_cost_irr) }} ریال</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">اختلاف دلاری</p>
                    <p
                        class="mt-1 font-bold {{ $differenceUsd > 0 ? 'text-red-600' : ($differenceUsd < 0 ? 'text-green-600' : 'text-slate-800') }}">
                        {{ $differenceUsd > 0 ? '+' : '' }}{{ $usd($differenceUsd) }} دلار</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">درصد تغییر</p>
                    <p
                        class="mt-1 font-bold {{ ($differencePercent ?? 0) > 0 ? 'text-red-600' : (($differencePercent ?? 0) < 0 ? 'text-green-600' : 'text-slate-800') }}">
                        {{ $differencePercent === null ? '—' : number_format($differencePercent, 2) . '%' }}</p>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500">قیمت قبلی از آخرین Snapshot ذخیره‌شده همین قطعه خوانده شده است؛ باز کردن
                صفحه به‌تنهایی تاریخچه ایجاد نمی‌کند.</p>
        @else
            <p class="text-sm text-slate-500">برای این قطعه هنوز گزارشی ذخیره نشده است؛ پس از اولین ذخیره، قیمت قبلی در این
                بخش نمایش داده می‌شود.</p>
        @endif
    </section>

    <section class="mb-8 rounded-xl border border-slate-200 bg-white p-5 shadow-sm no-print">
        <h2 class="mb-4 font-bold text-slate-800">تبدیل قیمت به ریال</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3 md:items-end">
            <div>
                <label for="exchange_rate" class="mb-2 block text-sm font-medium text-slate-700">نرخ رسمی هر دلار
                    (ریال)</label>
                <input id="exchange_rate" type="number" min="0.01" step="0.01" value="{{ $exchangeRate ?? '' }}"
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-left" placeholder="نرخ را وارد کنید"
                    required>
                @if ($exchangeRatePublishedDate)
                    <p class="mt-1 text-xs text-slate-500">تاریخ انتشار بانک مرکزی: {{ $exchangeRatePublishedDate }}</p>
                @endif
                @if ($exchangeRateFetchedAt)
                    <p class="mt-1 text-xs text-slate-500">زمان دریافت: {{ $exchangeRateFetchedAt->format('Y/m/d H:i:s') }}
                    </p>
                @endif
            </div>
            <div>
                <p class="text-sm text-slate-500">قیمت نهایی دلاری</p>
                <p class="mt-2 font-bold text-slate-800">{{ $usd($result['totalCost']) }} دلار</p>
            </div>
            <div class="rounded-lg bg-orange-50 p-4">
                <p class="text-sm text-orange-700">قیمت نهایی به ریال</p>
                <p id="total-cost-irr" class="mt-1 text-xl font-extrabold text-orange-800">—</p>
            </div>
        </div>
        <p class="mt-3 text-xs text-slate-500">در صورت ویرایش نرخ، همان مقدار واردشده مبنای محاسبه و ذخیره Snapshot خواهد
            بود.</p>
    </section>

    <form id="snapshot-form" method="POST" action="{{ route('cost-estimation-snapshots.store', $part) }}"
        class="mb-8 flex flex-wrap items-center justify-end gap-3 no-print">
        @csrf
        <input type="hidden" name="exchange_rate" id="snapshot-exchange-rate" value="{{ $exchangeRate ?? '' }}">
        <input type="hidden" name="exchange_rate_source" id="exchange-rate-source" value="{{ $exchangeRateSource }}">
        <input type="hidden" name="exchange_rate_fetched_at" value="{{ $exchangeRateFetchedAt?->toDateTimeString() }}">
        <input type="hidden" name="exchange_rate_published_at" value="{{ $exchangeRatePublishedDate }}">
        <input type="hidden" name="snapshot_payload"
            value="{{ \Illuminate\Support\Facades\Crypt::encryptString(json_encode($result, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) }}">
        <button type="submit" class="rounded-lg bg-orange-600 px-6 py-3 font-bold text-white hover:bg-orange-700">ذخیره
            گزارش و ایجاد Snapshot</button>
    </form>

    <section class="mb-10">
        <h2 class="mb-4 text-lg font-bold text-slate-800">مواد اولیه</h2>
        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full text-right text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-3">ماده</th>
                        <th class="px-5 py-3">مقدار مصرف</th>
                        <th class="px-5 py-3">نرخ واحد (دلار)</th>
                        <th class="px-5 py-3">هزینه (دلار)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($result['materials'] as $material)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $material['name'] }}</td>
                            <td class="px-5 py-3">{{ $material['quantity'] }}</td>
                            <td class="px-5 py-3">{{ $usd($material['unit_price']) }}</td>
                            <td class="px-5 py-3 font-semibold">{{ $usd($material['cost']) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-5 text-center text-slate-500">ماده‌ای برای این قطعه ثبت نشده
                                است.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot class="bg-slate-50">
                    <tr>
                        <td colspan="3" class="px-5 py-3 font-bold">جمع هزینه مواد</td>
                        <td class="px-5 py-3 font-bold">{{ $usd($result['materialCost']) }} دلار</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <section class="mb-8">
        <h2 class="mb-4 text-lg font-bold text-slate-800">فرآیندها</h2>
        @forelse ($result['processes'] as $process)
            <div class="mb-5 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b bg-slate-50 px-5 py-4">
                    <h3 class="font-bold text-slate-800">{{ $process['name'] }}</h3><span
                        class="font-bold text-orange-700">{{ $usd($process['final_cost']) }} دلار</span>
                </div>
                <div class="overflow-x-auto p-5">
                    <h4 class="mb-3 text-sm font-semibold text-slate-600">عوامل مؤثر</h4>
                    <table class="mb-5 w-full text-right text-sm">
                        <thead class="border-b text-slate-500">
                            <tr>
                                <th class="py-2">عامل</th>
                                <th class="py-2">وزن</th>
                                <th class="py-2">مقدار واقعی</th>
                                <th class="py-2">حاصل‌ضرب</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($process['factors'] as $factor)
                                <tr>
                                    <td class="py-2">{{ $factor['factor'] }}</td>
                                    <td class="py-2">{{ $factor['weight'] }}</td>
                                    <td class="py-2">{{ $factor['value'] }}</td>
                                    <td class="py-2">{{ number_format($factor['result'], 4) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-3 text-slate-500">عاملی برای این فرآیند ثبت نشده است.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="grid grid-cols-2 gap-4 border-t pt-4 md:grid-cols-4">
                        <div>
                            <p class="text-xs text-slate-500">مقدار استاندارد</p>
                            <p class="mt-1 font-semibold">{{ $process['quantity'] }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">نرخ واحد (دلار)</p>
                            <p class="mt-1 font-semibold">{{ $usd($process['rate']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">هزینه پایه (دلار)</p>
                            <p class="mt-1 font-semibold">{{ $usd($process['base_cost']) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500">ضریب نهایی</p>
                            <p class="mt-1 font-semibold">{{ number_format($process['coefficient'], 4) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="rounded-lg bg-white p-5 text-slate-500">فرآیندی برای این قطعه ثبت نشده است.</p>
        @endforelse
    </section>

    <div class="hidden border-t border-slate-300 pt-4 text-xs text-slate-600 print:block">
        <p>منبع نرخ ارز: بانک مرکزی جمهوری اسلامی ایران | نرخ استفاده‌شده: <span
                id="print-exchange-rate">{{ $exchangeRate ? $irr($exchangeRate) : 'ثبت نشده' }}</span> ریال</p>
        <p class="mt-1">قیمت تمام‌شده دلاری: {{ $usd($result['totalCost']) }} دلار</p>
        <p class="mt-1">قیمت ریالی: <span id="print-total-irr">—</span></p>
    </div>
@endsection

@section('script')
    <script>
        (() => {
            const rateInput = document.getElementById('exchange_rate');
            const hiddenRate = document.getElementById('snapshot-exchange-rate');
            const totalUsd = Number(@json($result['totalCost']));
            const totalIrr = document.getElementById('total-cost-irr');
            const printRate = document.getElementById('print-exchange-rate');
            const sourceInput = document.getElementById('exchange-rate-source');
            const originalRate = @json($exchangeRate);
            const officialSource = @json($exchangeRateSource);
            const printTotal = document.getElementById('print-total-irr');
            const formatter = new Intl.NumberFormat('fa-IR', {
                maximumFractionDigits: 0
            });

            function update() {
                const rate = Number(rateInput.value);
                hiddenRate.value = rateInput.value;
                if (sourceInput) {
                    if (originalRate === null) sourceInput.value = 'ورود دستی توسط کاربر';
                    else if (Number(rateInput.value) !== Number(originalRate)) sourceInput.value =
                        'ویرایش دستی نرخ دریافت‌شده از بانک مرکزی';
                    else sourceInput.value = officialSource || '';
                }
                if (Number.isFinite(rate) && rate > 0) {
                    const amount = totalUsd * rate;
                    totalIrr.textContent = formatter.format(Math.round(amount)) + ' ریال';
                    printRate.textContent = formatter.format(rate);
                    printTotal.textContent = formatter.format(Math.round(amount)) + ' ریال';
                } else {
                    totalIrr.textContent = 'نرخ معتبر وارد کنید';
                    printRate.textContent = 'ثبت نشده';
                    printTotal.textContent = '—';
                }
            }
            rateInput.addEventListener('input', update);
            document.getElementById('snapshot-form').addEventListener('submit', (event) => {
                if (!(Number(rateInput.value) > 0)) {
                    event.preventDefault();
                    rateInput.focus();
                    alert('برای ذخیره گزارش، نرخ دلار معتبر وارد کنید.');
                    return;
                }
                hiddenRate.value = rateInput.value;
            });
            update();
        })();
    </script>
    <style>
        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            html,
            body {
                background: #fff !important;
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
            table,
            tr {
                break-inside: avoid;
            }

            th,
            td {
                padding: 6px !important;
            }

            .shadow-sm {
                box-shadow: none !important;
            }

            .rounded-xl {
                border-radius: 0 !important;
            }

            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
@endsection
