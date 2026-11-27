<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class ExchangeRateService
{
    private const SOURCE_URL = 'https://www.cbi.ir/ExRates/rates_en.aspx';

    /**
     * دریافت نرخ رسمی دلار از جدول منتشرشده بانک مرکزی.
     * مقدار صفحه بانک مرکزی بر حسب ریال برای یک دلار است.
     */
    public function fetchOfficialUsdRate(): array
    {
        $response = Http::timeout(12)
            ->retry(1, 300)
            ->withHeaders(['User-Agent' => 'CostManagement/1.0'])
            ->get(self::SOURCE_URL);

        if (! $response->successful()) {
            throw new RuntimeException('دریافت اطلاعات از وب‌سایت بانک مرکزی ناموفق بود.');
        }

        $html = $response->body();
        $plainText = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plainText = preg_replace('/\s+/u', ' ', $plainText);

        if (! preg_match('/\bUSD\s+US\s*Dollar\s+([0-9,]+(?:\.\d+)?)/i', $plainText, $rateMatch)) {
            throw new RuntimeException('نرخ دلار در جدول بانک مرکزی پیدا نشد.');
        }

        $rate = (float) str_replace(',', '', $rateMatch[1]);

        if ($rate <= 0) {
            throw new RuntimeException('نرخ دریافتی معتبر نیست.');
        }

        $publishedDate = null;
        if (preg_match('/Exchange\s+Rates\s+(\d{2}\/\d{2}\/\d{4})/i', $plainText, $dateMatch)) {
            $date = \DateTime::createFromFormat('d/m/Y', $dateMatch[1]);
            $publishedDate = $date ? $date->format('Y-m-d') : null;
        }

        return [
            'rate' => $rate,
            'source' => self::SOURCE_URL,
            'fetched_at' => now(),
            'published_date' => $publishedDate,
        ];
    }
}
