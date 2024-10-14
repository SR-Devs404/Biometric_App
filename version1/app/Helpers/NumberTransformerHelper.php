<?php

namespace App\Helpers;

class IndianNumberTransformer
{
    public function toWords($number)
    {
        return $this->convertToIndianFormat($number);
    }

    private function convertToIndianFormat($number)
    {
        if ($number >= 10000000) {
            return $this->convertToWords(floor($number / 10000000)) . ' crore ' . $this->convertToIndianFormat($number % 10000000);
        } elseif ($number >= 100000) {
            return $this->convertToWords(floor($number / 100000)) . ' lakh ' . $this->convertToIndianFormat($number % 100000);
        } elseif ($number >= 1000) {
            return $this->convertToWords(floor($number / 1000)) . ' thousand ' . $this->convertToIndianFormat($number % 1000);
        } elseif ($number >= 100) {
            return $this->convertToWords(floor($number / 100)) . ' hundred ' . $this->convertToIndianFormat($number % 100);
        } else {
            return $this->convertToWords($number); // Handle smaller numbers
        }
    }

    private function convertToWords($number)
    {
        $words = [
            0 => 'zero', 1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five',
            6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten',
            11 => 'eleven', 12 => 'twelve', 13 => 'thirteen', 14 => 'fourteen', 15 => 'fifteen',
            16 => 'sixteen', 17 => 'seventeen', 18 => 'eighteen', 19 => 'nineteen', 20 => 'twenty',
            30 => 'thirty', 40 => 'forty', 50 => 'fifty', 60 => 'sixty', 70 => 'seventy',
            80 => 'eighty', 90 => 'ninety'
        ];

        if ($number < 21) {
            return $words[$number];
        } elseif ($number < 100) {
            $tens = floor($number / 10) * 10;
            $units = $number % 10;
            return $words[$tens] . ($units ? ' ' . $words[$units] : '');
        } else {
            return '';
        }
    }

}

class NumberFormatter
{
    public static function formatIndian($number)
    {
        // Convert to string and handle if the number is zero
        $number = (string) $number;
        if ($number == '0') {
            return '0'; // Return '0' directly
        }

        $decimal = ''; // Initialize decimal part if present

        // Check if there are decimal points
        if (strpos($number, '.') !== false) {
            list($number, $decimal) = explode('.', $number);
            $decimal = '.' . $decimal; // Keep the decimal point with the fractional part
        }

        // If the number is less than 1000, return the number as is without formatting
        if (strlen($number) <= 3) {
            return $number . $decimal; // Return the number directly if it's below 1000
        }

        $lastThree = substr($number, -3);  // Get the last 3 digits
        $rest = substr($number, 0, -3);    // Get the rest of the number

        // Add commas for every 2 digits before the last 3 digits
        if (strlen($rest) > 0) {
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        }

        return $rest . ',' . $lastThree . $decimal;  // Combine both parts
    }
}