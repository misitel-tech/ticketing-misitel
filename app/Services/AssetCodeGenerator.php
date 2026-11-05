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
       $prefix = "GA-NB-{$year}-";

       $sequence = AssetCodeRequest::where('code_ga', 'LIKE', "{$prefix}%")
       ->count() + 80;

       return "{$prefix}{$sequence}";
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
