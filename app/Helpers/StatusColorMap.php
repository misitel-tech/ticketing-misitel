<?php

namespace App\Helpers;

/**
 * Helper class untuk status badge colors
 * Digunakan untuk mengatasi Tailwind CSS dynamic class limitation
 */
class StatusColorMap
{
    /**
     * Get color map untuk status badges
     * 
     * @return array
     */
    public static function get(): array
    {
        return [
            'gray' => ['bg' => '#f3f4f6', 'text' => '#374151'],
            'orange' => ['bg' => '#fed7aa', 'text' => '#92400e'],
            'blue' => ['bg' => '#bfdbfe', 'text' => '#1e3a8a'],
            'purple' => ['bg' => '#d8b4fe', 'text' => '#5b21b6'],
            'green' => ['bg' => '#86efac', 'text' => '#166534'],
            'red' => ['bg' => '#fecaca', 'text' => '#7f1d1d'],
        ];
    }
}
