<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class BaseRecommendationService
{
    protected function cosineSimilarity($vector1, $vector2)
    {
        $dotProduct = 0.0;
        $magnitude1 = 0.0;
        $magnitude2 = 0.0;

        $allKeys = array_unique(array_merge(array_keys($vector1), array_keys($vector2)));

        foreach ($allKeys as $key) {
            $val1 = $vector1[$key] ?? 0.0;
            $val2 = $vector2[$key] ?? 0.0;

            $dotProduct += $val1 * $val2;
            $magnitude1 += $val1 * $val1;
            $magnitude2 += $val2 * $val2;
        }

        $magnitude1 = sqrt($magnitude1);
        $magnitude2 = sqrt($magnitude2);

        if ($magnitude1 == 0 || $magnitude2 == 0) {
            return 0.0;
        }

        return $dotProduct / ($magnitude1 * $magnitude2);
    }

    protected function euclideanDistance($vector1, $vector2)
    {
        $sum = 0.0;
        $allKeys = array_unique(array_merge(array_keys($vector1), array_keys($vector2)));

        foreach ($allKeys as $key) {
            $val1 = $vector1[$key] ?? 0.0;
            $val2 = $vector2[$key] ?? 0.0;
            $sum += pow($val1 - $val2, 2);
        }

        return 1 / (1 + sqrt($sum));
    }

    protected function normalizeFeatures($features, $maxValues = [])
    {
        $normalized = [];
        foreach ($features as $key => $value) {
            $max = $maxValues[$key] ?? 100.0;
            $normalized[$key] = min(1.0, max(0.0, (float) $value / $max));
        }
        return $normalized;
    }
}