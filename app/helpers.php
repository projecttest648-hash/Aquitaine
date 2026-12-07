<?php

if (! function_exists('format_peso')) {
    function format_peso(?int $cents): string
    {
        if ($cents === null) {
            return '—';
        }

        return '₱' . number_format($cents / 100, 2);
    }
}
