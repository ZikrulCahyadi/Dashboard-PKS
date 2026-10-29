<?php

namespace App\Helpers;

class UIHelper
{
    /**
     * Get achievement color rules
     * Returns an array with tailwind classes and hex codes for JS
     */
    public static function getAchievementColors($value)
    {
        if ($value === null || $value === '') {
            return [
                'bg' => 'bg-[#F3F4F6]', // gray-100
                'border' => 'border-[#D1D5DB]', // gray-300
                'text' => 'text-[#4B5563]', // gray-600
                'gauge' => '#D1D5DB',
                'hex_bg' => '#F3F4F6',
                'hex_text' => '#4B5563'
            ];
        }

        if ($value >= 100) {
            return [
                'bg' => 'bg-[#DCFCE7]', // green-100
                'border' => 'border-[#86EFAC]', // green-300
                'text' => 'text-[#166534]', // green-800
                'gauge' => '#16A34A', // green-600
                'hex_bg' => '#DCFCE7',
                'hex_text' => '#166534'
            ];
        }

        // value < 100
        return [
            'bg' => 'bg-[#FEF3C7]', // amber-100
            'border' => 'border-[#FCD34D]', // amber-300
            'text' => 'text-[#92400E]', // amber-800
            'gauge' => '#F59E0B', // amber-500
            'hex_bg' => '#FEF3C7',
            'hex_text' => '#92400E'
        ];
    }
}
