<?php
// ================= CONFIGURACIÓN DE PRECIOS =================
$combos = [
    ['piezas' => 6,  'acomp' => 3, 'panes' => 3, 'ens_fam' => 0, 'pichel' => 1, 'precio' => 16.35],
    ['piezas' => 8,  'acomp' => 4, 'panes' => 4, 'ens_fam' => 0, 'pichel' => 1, 'precio' => 19.55],
    ['piezas' => 10, 'acomp' => 5, 'panes' => 5, 'ens_fam' => 0, 'pichel' => 2, 'precio' => 22.75],
    ['piezas' => 12, 'acomp' => 6, 'panes' => 6, 'ens_fam' => 5, 'pichel' => 2, 'precio' => 25.95]
];

$extras = [
    'ensalada' => 1.95,
    'papa'     => 2.05,
    'pan'      => 0.40
];

// ================= POSTRES DISPONIBLES =================
$postres = [
    'keikitos' => ['nombre' => 'Keikitos', 'precio' => 1.95],
    'flan' => ['nombre' => 'Flan', 'precio' => 2.25],
    'encanelado' => ['nombre' => 'Encanelado', 'precio' => 2.25],
    'pastel_chocolate' => ['nombre' => 'Pastel de Chocolate', 'precio' => 4.00],
    'cheesecake_fresa' => ['nombre' => 'Cheesecake de Fresa', 'precio' => 4.25],
    'tres_leches' => ['nombre' => '3 Leches Familiar', 'precio' => 6.40],
    'tres_leches_individual' => ['nombre' => '3 Leches Individual', 'precio' => 3.40]
];
?>