<?php
// Incluir configuración
require_once 'config.php';

// Función principal de cálculo
function calcularMejorCombinacion($personas, $piezasPorPersona, $incluirPan, $incluirEnsalada) {
    global $combos, $extras;
    
    // Necesidades totales
    $necesidades = [
        'piezas' => $personas * $piezasPorPersona,
        'papas' => $personas,
        'ensaladas' => $incluirEnsalada ? $personas : 0,
        'panes' => $incluirPan ? $personas : 0
    ];
    
    // Inicializar mejor combinación
    $mejor = [
        'costo' => PHP_FLOAT_MAX,
        'combos' => [0, 0, 0, 0], // [6, 8, 10, 12]
        'extras' => ['papas' => 0, 'ensaladas' => 0, 'panes' => 0],
        'totales' => ['piezas' => 0, 'acomp' => 0, 'ens_fam' => 0, 'panes' => 0],
        'incluye_ensalada' => $incluirEnsalada
    ];
    
    // Límites de búsqueda (optimizado)
    $limiteC12 = ceil($necesidades['piezas'] / 12) + 2;
    $limiteC10 = ceil($necesidades['piezas'] / 10) + 2;
    $limiteC8 = $limiteC12 * 2;
    $limiteC6 = $limiteC12 * 3;
    
    // Búsqueda de combinaciones
    for ($c12 = 0; $c12 <= $limiteC12; $c12++) {
        for ($c10 = 0; $c10 <= $limiteC10; $c10++) {
            for ($c8 = 0; $c8 <= $limiteC8; $c8++) {
                for ($c6 = 0; $c6 <= $limiteC6; $c6++) {
                    // Calcular totales de esta combinación
                    $piezas = $c6*$combos[0]['piezas'] + $c8*$combos[1]['piezas'] + 
                            $c10*$combos[2]['piezas'] + $c12*$combos[3]['piezas'];
                    
                    if ($piezas < $necesidades['piezas']) continue;
                    
                    $acomp = $c6*$combos[0]['acomp'] + $c8*$combos[1]['acomp'] + 
                            $c10*$combos[2]['acomp'] + $c12*$combos[3]['acomp'];
                    
                    $ensFam = $c12 * $combos[3]['ens_fam'];
                    $panesCombo = $c6*$combos[0]['panes'] + $c8*$combos[1]['panes'] + 
                                $c10*$combos[2]['panes'] + $c12*$combos[3]['panes'];
                    
                    // Calcular extras necesarios
                    if ($incluirEnsalada) {
                        // CON ensalada: necesitamos papas + ensaladas
                        $extrasPapas = max(0, $necesidades['papas'] - $acomp);
                        
                        // Ensaladas que podemos obtener de acompañamientos sobrantes
                        $acompDispoParaEns = max(0, $acomp - $necesidades['papas']);
                        $ensaladasDeAcomp = min($acompDispoParaEns, $necesidades['ensaladas'] - $ensFam);
                        $extrasEnsaladas = max(0, $necesidades['ensaladas'] - $ensFam - $ensaladasDeAcomp);
                        
                        // Ajuste: si faltan ensaladas pero sobran papas
                        if ($extrasEnsaladas > 0 && $extrasPapas > 0) {
                            $conversion = min($extrasPapas, $extrasEnsaladas);
                            if ($extras['ensalada'] < $extras['papa']) {
                                $extrasPapas -= $conversion;
                                $extrasEnsaladas -= $conversion;
                            }
                        }
                    } else {
                        // SIN ensalada: solo necesitamos papas
                        $extrasPapas = max(0, $necesidades['papas'] - $acomp);
                        $extrasEnsaladas = 0;
                    }
                    
                    $extrasPanes = max(0, $necesidades['panes'] - $panesCombo);
                    
                    // Calcular costo
                    $costo = $c6*$combos[0]['precio'] + $c8*$combos[1]['precio'] + 
                            $c10*$combos[2]['precio'] + $c12*$combos[3]['precio'];
                    $costo += $extrasPapas * $extras['papa'];
                    $costo += $extrasEnsaladas * $extras['ensalada'];
                    $costo += $extrasPanes * $extras['pan'];
                    
                    // Verificar si es la mejor combinación
                    if ($costo < $mejor['costo']) {
                        $mejor['costo'] = $costo;
                        $mejor['combos'] = [$c6, $c8, $c10, $c12];
                        $mejor['extras'] = [
                            'papas' => $extrasPapas,
                            'ensaladas' => $extrasEnsaladas,
                            'panes' => $extrasPanes
                        ];
                        $mejor['totales'] = [
                            'piezas' => $piezas,
                            'acomp' => $acomp,
                            'ens_fam' => $ensFam,
                            'panes' => $panesCombo,
                            'pichel' => $c6*$combos[0]['pichel'] + $c8*$combos[1]['pichel'] + 
                                    $c10*$combos[2]['pichel'] + $c12*$combos[3]['pichel']
                        ];
                    }
                }
            }
        }
    }
    
    return $mejor['costo'] < PHP_FLOAT_MAX ? $mejor : null;
}

// Función para generar instrucciones detalladas
function calcularInstrucciones($combosSeleccionados, $necesidades, $extras, $incluirEnsalada, $postresSeleccionados = []) {
    global $combos;
    
    $inst = [
        'config_combos' => [],
        'resumen' => ''
    ];
    
    $totalPapasAsignadas = 0;
    $ensFam = $combosSeleccionados[3] * $combos[3]['ens_fam'];
    
    // Para cada tipo de combo
    $nombres = ['Combo 6', 'Combo 8', 'Combo 10', 'Combo 12'];
    for ($i = 0; $i < 4; $i++) {
        if ($combosSeleccionados[$i] > 0) {
            $cant = $combosSeleccionados[$i];
            $acompPorCombo = $combos[$i]['acomp'];
            
            if ($incluirEnsalada) {
                // CON ensalada: distribuir papas primero
                $papasPorCombo = min($acompPorCombo, 
                    max(0, ceil(($necesidades['papas'] - $totalPapasAsignadas) / max(1, $cant))));
                
                $ensaladasPorCombo = $acompPorCombo - $papasPorCombo;
            } else {
                // SIN ensalada: todos los acompañamientos como papas
                $papasPorCombo = $acompPorCombo;
                $ensaladasPorCombo = 0;
            }
            
            $inst['config_combos'][] = [
                'nombre' => $nombres[$i],
                'cantidad' => $cant,
                'acomp_por_combo' => $acompPorCombo,
                'pedir_como_papas' => $papasPorCombo,
                'pedir_como_ensaladas' => $ensaladasPorCombo
            ];
            
            $totalPapasAsignadas += $papasPorCombo * $cant;
        }
    }
    
    // Resumen
    $ensalada_texto = $incluirEnsalada ? "CON ensalada" : "SIN ensalada";
    $inst['resumen'] = "Opción {$ensalada_texto}\n";
    $inst['resumen'] .= "1. Ordenar los combos indicados\n";
    $inst['resumen'] .= "2. En cada combo, pedir acompañamientos como:\n";
    foreach ($inst['config_combos'] as $conf) {
        $inst['resumen'] .= "   - {$conf['nombre']} ({$conf['cantidad']} combos): ";
        $inst['resumen'] .= "{$conf['pedir_como_papas']} papas, {$conf['pedir_como_ensaladas']} ensaladas por combo\n";
    }
    if ($incluirEnsalada) {
        $inst['resumen'] .= "3. Ensaladas familiares incluidas: {$ensFam} (equivale a {$ensFam} ensaladas pequeñas)\n";
    }
    
    $extras_count = 0;
    if ($extras['papas'] > 0 || $extras['ensaladas'] > 0 || $extras['panes'] > 0) {
        $inst['resumen'] .= "4. Agregar extras comprados aparte:\n";
        if ($extras['papas'] > 0) {
            $inst['resumen'] .= "   - {$extras['papas']} papas\n";
            $extras_count++;
        }
        if ($extras['ensaladas'] > 0) {
            $inst['resumen'] .= "   - {$extras['ensaladas']} ensaladas pequeñas\n";
            $extras_count++;
        }
        if ($extras['panes'] > 0) {
            $inst['resumen'] .= "   - {$extras['panes']} panes\n";
            $extras_count++;
        }
    }
    
    if ($extras_count == 0) {
        $inst['resumen'] .= "4. No se necesitan extras adicionales.\n";
    }
    
    // Agregar postres si hay
    if (!empty($postresSeleccionados)) {
        $inst['resumen'] .= "\n5. POSTRES SELECCIONADOS:\n";
        foreach ($postresSeleccionados as $postre) {
            $inst['resumen'] .= "   - {$postre['nombre']}: {$postre['cantidad']} unidad(es)\n";
        }
    }
    
    return $inst;
}
?>