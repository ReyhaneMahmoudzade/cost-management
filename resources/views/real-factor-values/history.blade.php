@extends('layouts.table-layout')
@section('title', 'تاریخچه گزارش‌ها')
@section('header') @include('partials.header') @endsection
@section('h1', 'تاریخچه گزارش‌های محاسبات')
@section('btn2')
    <a href="{{ route('real-factor-values.index') }}"
        class="no-print rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700">
        بازگشت به قطعات</a>
@endsection
@section('table')
    <form method="GET" class="no-print mb-5 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4">
        <div class="min-w-64"><label for="part_id" class="mb-1 block text-sm text-slate-600">فیلتر بر اساس قطعه</label><select
                id="part_id" name="part_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                <option value="">همه قطعات</option>
                @foreach ($parts as $partOption)
                    <option value="{{ $partOption->id }}" @selected(request('part_id') == $partOption->id)>{{ $partOption->code }} -
                        {{ $partOption->name }}</option>
                @endforeach
            </select></div>
        <button class="rounded-lg bg-slate-800 px-5 py-2 text-white">اعمال فیلتر</button>
        <a href="{{ route('cost-estimation-snapshots.index') }}"
            class="rounded-lg border border-slate-300 px-5 py-2 text-slate-700">پاک کردن</a>
    </form>
    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full text-right text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-4 py-3">تاریخ ذخیره</th>
                    <th class="px-4 py-3">کد قطعه</th>
                    <th class="px-4 py-3">نام قطعه</th>
                    <th class="px-4 py-3">قیمت دلاری</th>
                    <th class="px-4 py-3">نرخ دلار (ریال)</th>
                    <th class="px-4 py-3">قیمت ریالی</th>
                    <th class="px-4 py-3">عملیات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($snapshots as $snapshot)
                    <tr>
                        <td class="px-4 py-3">{{ $snapshot->created_at->format('Y/m/d H:i') }}</td>
                        <td class="px-4 py-3">{{ $snapshot->part_code }}</td>
                        <td class="px-4 py-3">{{ $snapshot->part_name }}</td>
                        <td class="px-4 py-3">{{ number_format($snapshot->total_cost_usd, 4) }} $</td>
                        <td class="px-4 py-3">{{ number_format($snapshot->exchange_rate) }}</td>
                        <td class="px-4 py-3">{{ number_format($snapshot->total_cost_irr) }}</td>
                        <td class="px-4 py-3"><a class="font-semibold text-orange-700 hover:underline"
                                href="{{ route('cost-estimation-snapshots.show', $snapshot) }}">مشاهده گزارش</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-500">هنوز گزارشی ذخیره نشده است.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-5 no-print">{{ $snapshots->links() }}</div>
@endsection
