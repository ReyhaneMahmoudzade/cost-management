<?php

namespace App\Http\Controllers;

use App\Models\CostEstimationSnapshot;
use App\Models\Part;
use App\Models\RealFactorValue;
use App\Services\CostEstimationService;
use App\Services\ExchangeRateService;
use App\Services\TableDataService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class RealFactorValueController extends Controller
{
    public function index()
    {
        $columns = TableDataService::realFactorColumn();
        $rows = Part::orderBy('id', 'desc')->get();
        $actions = TableDataService::realFactorAction();
        $routes = TableDataService::realFactorRoute();

        return view('real-factor-values.index', compact('columns', 'rows', 'actions', 'routes'));
    }

    public function create()
    {
        $parts = Part::all();
        return view('real-factor-values.create', compact('parts'));
    }

    public function store(Request $request)
    {
        foreach ($request->coefficients as $partProcessId => $factors) {
            foreach ($factors as $processFactorId => $value) {
                RealFactorValue::updateOrCreate(
                    ['part_process_id' => $partProcessId, 'process_factor_id' => $processFactorId],
                    ['coefficient_value' => $value]
                );
            }
        }

        return redirect()->route('real-factor-values.index')->with('success', 'قطعه با موفقیت ثبت شد.');
    }

    public function show(string $id, CostEstimationService $service, ExchangeRateService $exchangeRateService)
    {
        $part = $this->loadPart($id);
        $result = $service->calculate($part);
        $latestSnapshot = CostEstimationSnapshot::where('part_id', $part->id)->latest('created_at')->first();

        $exchangeRate = null;
        $exchangeRateFetchedAt = null;
        $exchangeRatePublishedDate = null;
        $exchangeRateSource = null;
        $exchangeRateError = null;

        try {
            $rateData = $exchangeRateService->fetchOfficialUsdRate();
            $exchangeRate = $rateData['rate'];
            $exchangeRateFetchedAt = $rateData['fetched_at'];
            $exchangeRatePublishedDate = $rateData['published_date'];
            $exchangeRateSource = $rateData['source'];
        } catch (Throwable $exception) {
            report($exception);
            $exchangeRateError = 'دریافت نرخ رسمی دلار از بانک مرکزی ممکن نشد. نرخ را به‌صورت دستی وارد کنید.';
        }

        return view('real-factor-values.show', compact(
            'result', 'part', 'latestSnapshot', 'exchangeRate',
            'exchangeRateFetchedAt', 'exchangeRatePublishedDate',
            'exchangeRateSource', 'exchangeRateError'
        ));
    }

    private function loadPart(string $id): Part
    {
        return Part::with([
            'partMaterials.material.activeRate',
            'partProcesses.process.activeRate',
            'partProcesses.realFactorValues.processFactor.factor',
        ])->findOrFail($id);
    }
}
