<?php

function alapanyag_alapertelmezett_tapertek(string $nev): array
{
    $n = mb_strtolower(trim($nev), 'UTF-8');

    $adatbazis = [
        'csirkemell'     => ['kaloria' => 110, 'feherje' => 23.0, 'szenhidrat' => 0.0],
        'csirke'         => ['kaloria' => 145, 'feherje' => 20.0, 'szenhidrat' => 0.0],
        'pulykamell'     => ['kaloria' => 108, 'feherje' => 24.0, 'szenhidrat' => 0.0],
        'marhahús'       => ['kaloria' => 170, 'feherje' => 21.0, 'szenhidrat' => 0.0],
        'sertéshús'      => ['kaloria' => 185, 'feherje' => 19.5, 'szenhidrat' => 0.0],
        'lazac'          => ['kaloria' => 208, 'feherje' => 20.0, 'szenhidrat' => 0.0],
        'tonhal'         => ['kaloria' => 130, 'feherje' => 26.0, 'szenhidrat' => 0.0],
        'tojás'          => ['kaloria' => 143, 'feherje' => 12.6, 'szenhidrat' => 0.7],
        'tej'            => ['kaloria' => 50,  'feherje' => 3.3,  'szenhidrat' => 4.8],
        'kókusztej'      => ['kaloria' => 160, 'feherje' => 1.5,  'szenhidrat' => 2.5],
        'mandulatej'     => ['kaloria' => 22,  'feherje' => 0.8,  'szenhidrat' => 0.5],
        'joghurt'        => ['kaloria' => 62,  'feherje' => 4.2,  'szenhidrat' => 5.0],
        'görög joghurt'  => ['kaloria' => 95,  'feherje' => 7.5,  'szenhidrat' => 4.0],
        'túró'           => ['kaloria' => 98,  'feherje' => 14.0, 'szenhidrat' => 3.5],
        'sajt'           => ['kaloria' => 350, 'feherje' => 25.0, 'szenhidrat' => 1.0],
        'vaj'            => ['kaloria' => 720, 'feherje' => 0.8,  'szenhidrat' => 0.6],
        'rizs'           => ['kaloria' => 355, 'feherje' => 7.0,  'szenhidrat' => 78.0],
        'basmati rizs'   => ['kaloria' => 350, 'feherje' => 7.5,  'szenhidrat' => 77.0],
        'zabpehely'      => ['kaloria' => 372, 'feherje' => 13.5, 'szenhidrat' => 58.7],
        'tészta'         => ['kaloria' => 360, 'feherje' => 12.0, 'szenhidrat' => 72.0],
        'liszt'          => ['kaloria' => 345, 'feherje' => 10.5, 'szenhidrat' => 71.0],
        'rizsliszt'      => ['kaloria' => 355, 'feherje' => 6.5,  'szenhidrat' => 79.0],
        'kenyér'         => ['kaloria' => 250, 'feherje' => 8.0,  'szenhidrat' => 49.0],
        'tortilla'       => ['kaloria' => 300, 'feherje' => 8.0,  'szenhidrat' => 50.0],
        'spenót'         => ['kaloria' => 23,  'feherje' => 2.9,  'szenhidrat' => 3.6],
        'parajlevél'     => ['kaloria' => 23,  'feherje' => 2.9,  'szenhidrat' => 3.6],
        'paradicsom'     => ['kaloria' => 18,  'feherje' => 0.9,  'szenhidrat' => 3.9],
        'uborka'         => ['kaloria' => 15,  'feherje' => 0.7,  'szenhidrat' => 3.6],
        'paprika'        => ['kaloria' => 27,  'feherje' => 1.0,  'szenhidrat' => 5.3],
        'vöröshagyma'    => ['kaloria' => 40,  'feherje' => 1.1,  'szenhidrat' => 9.3],
        'fokhagyma'      => ['kaloria' => 149, 'feherje' => 6.4,  'szenhidrat' => 33.0],
        'burgonya'       => ['kaloria' => 77,  'feherje' => 2.0,  'szenhidrat' => 17.5],
        'édesburgonya'   => ['kaloria' => 86,  'feherje' => 1.6,  'szenhidrat' => 20.1],
        'avokádó'        => ['kaloria' => 160, 'feherje' => 2.0,  'szenhidrat' => 8.5],
        'banán'          => ['kaloria' => 89,  'feherje' => 1.1,  'szenhidrat' => 22.8],
        'alma'           => ['kaloria' => 52,  'feherje' => 0.3,  'szenhidrat' => 13.8],
        'kiwi'           => ['kaloria' => 61,  'feherje' => 1.1,  'szenhidrat' => 14.7],
        'chiamag'        => ['kaloria' => 486, 'feherje' => 16.5, 'szenhidrat' => 42.1],
        'dió'            => ['kaloria' => 654, 'feherje' => 15.2, 'szenhidrat' => 13.7],
        'mandula'        => ['kaloria' => 579, 'feherje' => 21.2, 'szenhidrat' => 21.6],
        'olívaolaj'      => ['kaloria' => 884, 'feherje' => 0.0,  'szenhidrat' => 0.0],
        'napraforgóolaj' => ['kaloria' => 884, 'feherje' => 0.0,  'szenhidrat' => 0.0],
        'kókuszolaj'     => ['kaloria' => 892, 'feherje' => 0.0,  'szenhidrat' => 0.0],
        'méz'            => ['kaloria' => 304, 'feherje' => 0.3,  'szenhidrat' => 82.4],
        'cukor'          => ['kaloria' => 387, 'feherje' => 0.0,  'szenhidrat' => 99.8],
        'só'             => ['kaloria' => 0,   'feherje' => 0.0,  'szenhidrat' => 0.0],
        'bors'           => ['kaloria' => 251, 'feherje' => 10.4, 'szenhidrat' => 64.0],
        'pirospaprika'   => ['kaloria' => 282, 'feherje' => 14.1, 'szenhidrat' => 54.0],
        'víz'            => ['kaloria' => 0,   'feherje' => 0.0,  'szenhidrat' => 0.0],
    ];

    if (isset($adatbazis[$n])) {
        return $adatbazis[$n];
    }

    foreach ($adatbazis as $kulcs => $ertek) {
        if ($kulcs !== '' && (mb_strpos($n, $kulcs) !== false || mb_strpos($kulcs, $n) !== false)) {
            return $ertek;
        }
    }

    return ['kaloria' => 100, 'feherje' => 3.0, 'szenhidrat' => 12.0];
}

function hozzavalo_tapertek_szamitas(?float $mennyiseg, string $egyseg, array $alap100): array
{
    $e = mb_strtolower(trim($egyseg), 'UTF-8');

    if ($e === 'csipet') {
        $szorzo = ($mennyiseg !== null && $mennyiseg > 0) ? ($mennyiseg * 0.005) : 0.005;
        return [
            'kaloria'    => round($alap100['kaloria'] * $szorzo, 1),
            'feherje'    => round($alap100['feherje'] * $szorzo, 1),
            'szenhidrat' => round($alap100['szenhidrat'] * $szorzo, 1),
        ];
    }

    $m = ($mennyiseg !== null && $mennyiseg > 0) ? $mennyiseg : 1.0;

    $egysegGramm = match ($e) {
        'g', 'ml'    => 1.0,
        'dkg'        => 10.0,
        'dl'         => 100.0,
        'kg', 'l'    => 1000.0,
        'db'         => 80.0,
        'ek'         => 15.0,
        'tk'         => 5.0,
        'kk'         => 4.0,
        'mk'         => 2.0,
        default      => 50.0,
    };

    $osszesGramm = $m * $egysegGramm;
    $szorzo = $osszesGramm / 100.0;

    return [
        'kaloria'    => round($alap100['kaloria'] * $szorzo, 1),
        'feherje'    => round($alap100['feherje'] * $szorzo, 1),
        'szenhidrat' => round($alap100['szenhidrat'] * $szorzo, 1),
    ];
}