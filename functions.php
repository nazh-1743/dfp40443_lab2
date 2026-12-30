<?php

/** Tukar nombor kepada format Ringgit */
function formatRinggit(float $amount): string
{
    return 'RM ' . number_format($amount, 2);
}

/** Senarai bengkel (data contoh) */
function getWorkshops(): array
{
    return [
        ['code' => 'BKL01', 'title' => 'Asas Git & GitHub', 'hours' => 3, 'fee' => 30.00],
        ['code' => 'BKL02', 'title' => 'PHP untuk Pemula', 'hours' => 6, 'fee' => 60.00],
        ['code' => 'BKL03', 'title' => 'Bootstrap Responsif', 'hours' => 5, 'fee' => 50.00],
    ];
}

// Fungsi untuk mengira jumlah yuran
function totalFee(array $workshops): float
{
    $total = 0;

    foreach ($workshops as $workshop) {
        $total += $workshop['fee'];
    }

    return $total;
}