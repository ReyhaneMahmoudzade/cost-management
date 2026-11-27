<?php

namespace App\Http\Controllers;

use App\Models\CostEstimationSnapshot;
use App\Models\Part;
use App\Services\CostEstimationSnapshotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;
use Throwable;

class CostEstimationSnapshotController extends Controller
{
    public function index(Request $request)
    {
        $query = CostEstimationSnapshot::with('part')->latest('created_at');

        if ($request->filled('part_id')) {
            $query->where('part_id', $request->integer('part_id'));
        }

        $snapshots = $query->paginate(20)->withQueryString();
        $parts = Part::orderBy('code')->get(['id', 'code', 'name']);

        return view('real-factor-values.history', compact('snapshots', 'parts'));
    }

    public function store(Request $request, string $part, CostEstimationSnapshotService $snapshotService)
    {
        $validated = $request->validate([
            'exchange_rate' => ['required', 'numeric', 'gt:0', 'max:999999999999999'],
            'exchange_rate_source' => ['nullable', 'string', 'max:500'],
            'exchange_rate_fetched_at' => ['nullable', 'date'],
            'exchange_rate_published_at' => ['nullable', 'date'],
            'snapshot_payload' => ['required', 'string'],
        ]);

        $partModel = Part::findOrFail($part);

        try {
            $result = json_decode(Crypt::decryptString($validated['snapshot_payload']), true, 512, JSON_THROW_ON_ERROR);
        } catch (Throwable $exception) {
            throw ValidationException::withMessages(['snapshot_payload' => 'اطلاعات محاسبات معتبر نیست؛ صفحه را تازه‌سازی و دوباره تلاش کنید.']);
        }

        if (($result['part']['id'] ?? null) != $partModel->id) {
            throw ValidationException::withMessages(['snapshot_payload' => 'گزارش ارسالی متعلق به این قطعه نیست.']);
        }

        $snapshot = $snapshotService->store(
            $partModel,
            $result,
            (float) $validated['exchange_rate'],
            [
                'source' => $validated['exchange_rate_source'] ?? null,
                'fetched_at' => $validated['exchange_rate_fetched_at'] ?? null,
                'published_date' => $validated['exchange_rate_published_at'] ?? null,
            ]
        );

        return redirect()->route('cost-estimation-snapshots.show', $snapshot)
            ->with('success', 'گزارش با موفقیت ذخیره شد.');
    }

    public function show(CostEstimationSnapshot $costEstimationSnapshot)
    {
        return view('real-factor-values.snapshot', ['snapshot' => $costEstimationSnapshot]);
    }
}
