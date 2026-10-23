<?php

namespace App\Services;

use App\Models\AssetCodeRequest;

class AssetCodeGenerator
{
    /**
     * Generate unique code_ga with format: CATEGORY-YEAR-MONTH-SEQUENCE
     * Example: LAPTOP-2026-10-0001
     */
    public function generate(string $category): string
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        
        // Normalize category (remove spaces, uppercase)
        $categoryPrefix = strtoupper(str_replace(' ', '', substr($category, 0, 8)));
        
        // Get next sequence for this category-year-month
        $sequence = AssetCodeRequest::where('code_ga', 'LIKE', "$categoryPrefix-$year-$month%")
            ->count() + 1;
        
        $sequenceFormatted = str_pad($sequence, 4, '0', STR_PAD_LEFT);
        
        return "{$categoryPrefix}-{$year}-{$month}-{$sequenceFormatted}";
    }

    /**
     * Validate if code is unique and not already used
     */
    public function isUnique(string $code): bool
    {
        return !AssetCodeRequest::where('code_ga', $code)->exists();
    }

    /**
     * Generate and ensure uniqueness
     */
    public function generateUnique(string $category): string
    {
        $maxAttempts = 10;
        $attempt = 0;

        while ($attempt < $maxAttempts) {
            $code = $this->generate($category);
            
            if ($this->isUnique($code)) {
                return $code;
            }
            
            $attempt++;
        }

        throw new \Exception("Failed to generate unique code after {$maxAttempts} attempts");
    }
}
