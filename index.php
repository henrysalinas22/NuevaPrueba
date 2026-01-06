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
    'tres_leches' => ['nombre' => '3 Leches Familiar', 'precio' => 6.40]
];

// ================= LÓGICA DE CÁLCULO =================
$resultado = null;
$personas = 0;
$piezasPorPersona = 2; // Valor por defecto
$incluirPan = true;
$incluirEnsalada = true;
$postresSeleccionados = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $personas = intval($_POST['personas']);
    $piezasPorPersona = intval($_POST['piezas_por_persona']);
    $incluirPan = ($_POST['pan'] ?? 'no') === 'si';
    $incluirEnsalada = ($_POST['ensalada'] ?? 'si') === 'si';
    
    // Procesar postres seleccionados
    if (isset($_POST['postres']) && is_array($_POST['postres'])) {
        foreach ($_POST['postres'] as $postreKey => $cantidad) {
            $cantidad = intval($cantidad);
            if ($cantidad > 0 && isset($postres[$postreKey])) {
                $postresSeleccionados[$postreKey] = [
                    'nombre' => $postres[$postreKey]['nombre'],
                    'precio_unitario' => $postres[$postreKey]['precio'],
                    'cantidad' => $cantidad,
                    'subtotal' => $postres[$postreKey]['precio'] * $cantidad
                ];
            }
        }
    }
    
    // Validaciones
    if ($piezasPorPersona < 1) $piezasPorPersona = 1;
    if ($piezasPorPersona > 6) $piezasPorPersona = 6; // Límite razonable
    
    if ($personas > 0) {
        // Necesidades totales
        $necesidades = [
            'piezas' => $personas * $piezasPorPersona,
            'papas' => $personas,
            'ensaladas' => $incluirEnsalada ? $personas : 0,
            'panes' => $incluirPan ? $personas : 0
        ];
        
        // Calcular CON ensalada
        $resultado_con_ensalada = null;
        if ($incluirEnsalada) {
            $resultado_con_ensalada = calcularMejorCombinacion($personas, $piezasPorPersona, $incluirPan, true, $combos, $extras);
        }
        
        // Calcular SIN ensalada
        $resultado_sin_ensalada = calcularMejorCombinacion($personas, $piezasPorPersona, $incluirPan, false, $combos, $extras);
        
        // Determinar cuál es mejor
        if ($incluirEnsalada && $resultado_con_ensalada) {
            $resultado = $resultado_con_ensalada;
            $resultado['tipo'] = 'con_ensalada';
            
            // Comparar si es mejor con o sin ensalada
            if ($resultado_sin_ensalada && $resultado_sin_ensalada['costo'] < $resultado['costo']) {
                $resultado = $resultado_sin_ensalada;
                $resultado['tipo'] = 'sin_ensalada';
            }
        } else {
            $resultado = $resultado_sin_ensalada;
            $resultado['tipo'] = 'sin_ensalada';
        }
        
        // Agregar postres al costo total
        $costoPostres = 0;
        foreach ($postresSeleccionados as $postre) {
            $costoPostres += $postre['subtotal'];
        }
        
        if ($resultado) {
            $resultado['costo_total'] = $resultado['costo'] + $costoPostres;
            $resultado['postres'] = $postresSeleccionados;
            $resultado['costo_postres'] = $costoPostres;
            
            // Instrucciones
            $necesidades_inst = [
                'papas' => $personas,
                'ensaladas' => $resultado['tipo'] == 'con_ensalada' ? $personas : 0,
                'panes' => $incluirPan ? $personas : 0
            ];
            $instrucciones = calcularInstrucciones($resultado['combos'], $necesidades_inst, $resultado['extras'], $combos, $resultado['tipo'] == 'con_ensalada', $postresSeleccionados);
        }
    }
}

// Función principal de cálculo
function calcularMejorCombinacion($personas, $piezasPorPersona, $incluirPan, $incluirEnsalada, $combos, $extras) {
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
function calcularInstrucciones($combosSeleccionados, $necesidades, $extras, $combosData, $incluirEnsalada, $postresSeleccionados = []) {
    $inst = [
        'config_combos' => [],
        'resumen' => ''
    ];
    
    $totalPapasAsignadas = 0;
    $ensFam = $combosSeleccionados[3] * $combosData[3]['ens_fam'];
    
    // Para cada tipo de combo
    $nombres = ['Combo 6', 'Combo 8', 'Combo 10', 'Combo 12'];
    for ($i = 0; $i < 4; $i++) {
        if ($combosSeleccionados[$i] > 0) {
            $cant = $combosSeleccionados[$i];
            $acompPorCombo = $combosData[$i]['acomp'];
            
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

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Combos Familiares</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        header {
            background: linear-gradient(90deg, #FF6B6B 0%, #FF8E53 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        h1 { font-size: 2.5em; margin-bottom: 10px; }
        .subtitle { font-size: 1.2em; opacity: 0.9; }
        .content {
            display: flex;
            flex-wrap: wrap;
            padding: 30px;
            gap: 30px;
        }
        .form-section, .results-section {
            flex: 1;
            min-width: 300px;
        }
        .card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 5px solid #4ECDC4;
        }
        .card.ensalada-si { border-left-color: #4ECDC4; }
        .card.ensalada-no { border-left-color: #FF6B6B; }
        .card.postres { border-left-color: #FF9800; }
        h2 { color: #2d3436; margin-bottom: 20px; font-size: 1.8em; }
        h3 { color: #636e72; margin: 15px 0 10px; font-size: 1.3em; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #2d3436; }
        input[type="number"], select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        input[type="number"]:focus, select:focus {
            border-color: #4ECDC4;
            outline: none;
        }
        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }
        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .small-inputs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .postres-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }
        .postre-item {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            transition: all 0.3s;
        }
        .postre-item:hover {
            border-color: #4ECDC4;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .postre-nombre {
            font-weight: 600;
            margin-bottom: 5px;
            color: #2d3436;
        }
        .postre-precio {
            color: #FF6B6B;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .postre-cantidad {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .postre-cantidad input {
            width: 70px;
            padding: 8px;
            text-align: center;
        }
        button {
            background: linear-gradient(90deg, #4ECDC4 0%, #44A08D 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 18px;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            width: 100%;
            font-weight: 600;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 205, 196, 0.4);
        }
        .resultado {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-top: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-top: 5px solid #FF6B6B;
        }
        .costo-total {
            font-size: 2.5em;
            color: #FF6B6B;
            font-weight: 700;
            text-align: center;
            margin: 20px 0;
        }
        .costo-desglose {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin: 15px 0;
        }
        .opcion-seleccionada {
            background: #e8f5e9;
            padding: 10px 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #4CAF50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #f1f2f6;
            font-weight: 600;
        }
        .instrucciones {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            white-space: pre-line;
            line-height: 1.6;
        }
        .combo-badge {
            display: inline-block;
            background: #4ECDC4;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            margin: 5px;
        }
        .extra-badge {
            display: inline-block;
            background: #FFEAA7;
            color: #2d3436;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            margin: 5px;
        }
        .postre-badge {
            display: inline-block;
            background: #FF9800;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            margin: 5px;
        }
        .info-box {
            background: #e8f5e9;
            border-left: 5px solid #4CAF50;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .piezas-info {
            background: #fff3e0;
            border-left: 5px solid #FF9800;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        .postres-info {
            background: #e3f2fd;
            border-left: 5px solid #2196F3;
            padding: 15px;
            margin: 15px 0;
            border-radius: 5px;
        }
        @media (max-width: 768px) {
            .content { flex-direction: column; }
            .small-inputs, .postres-grid { grid-template-columns: 1fr; }
            h1 { font-size: 2em; }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>🍗🍰 Calculadora de Combos Familiares</h1>
            <p class="subtitle">Incluye postres opcionales en tu pedido</p>
        </header>
        
        <div class="content">
            <div class="form-section">
                <div class="card">
                    <h2>Configuración del Pedido</h2>
                    <form method="POST" action="">
                        <div class="small-inputs">
                            <div class="form-group">
                                <label for="personas">Personas:</label>
                                <input type="number" id="personas" name="personas" 
                                       min="1" max="100" value="<?= $personas ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="piezas_por_persona">Piezas por persona:</label>
                                <input type="number" id="piezas_por_persona" name="piezas_por_persona" 
                                       min="1" max="6" value="<?= $piezasPorPersona ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>¿Incluir ensalada?</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="ensalada" value="si" 
                                           <?= $incluirEnsalada ? 'checked' : '' ?>> Sí
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="ensalada" value="no"
                                           <?= !$incluirEnsalada ? 'checked' : '' ?>> No
                                </label>
                            </div>
                            <small style="color: #666; display: block; margin-top: 5px;">
                                El sistema calculará automáticamente si es más barato con o sin ensalada
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label>¿Incluir pan en el pedido?</label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="pan" value="si" 
                                           <?= $incluirPan ? 'checked' : '' ?>> Sí
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="pan" value="no"
                                           <?= !$incluirPan ? 'checked' : '' ?>> No
                                </label>
                            </div>
                        </div>
                        
                        <div class="card postres">
                            <h3>🍰 Postres Opcionales</h3>
                            <p style="color: #666; margin-bottom: 15px;">Selecciona la cantidad de cada postre (0 para no incluir)</p>
                            
                            <div class="postres-grid">
                                <?php foreach ($postres as $key => $postre): ?>
                                <div class="postre-item">
                                    <div class="postre-nombre"><?= $postre['nombre'] ?></div>
                                    <div class="postre-precio">$<?= number_format($postre['precio'], 2) ?></div>
                                    <div class="postre-cantidad">
                                        <label for="postre_<?= $key ?>">Cantidad:</label>
                                        <input type="number" 
                                               id="postre_<?= $key ?>" 
                                               name="postres[<?= $key ?>]" 
                                               min="0" 
                                               max="20" 
                                               value="<?= isset($postresSeleccionados[$key]) ? $postresSeleccionados[$key]['cantidad'] : 0 ?>">
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <button type="submit">Calcular Mejor Combinación</button>
                    </form>
                </div>
                
                <div class="card">
                    <h2>Precios Actuales</h2>
                    <h3>Combos Disponibles:</h3>
                    <table>
                        <tr><th>Combo</th><th>Piezas</th><th>Acomp.</th><th>Panes</th><th>Ens. Fam.</th><th>Precio</th></tr>
                        <?php foreach ($combos as $index => $combo): ?>
                        <tr>
                            <td><?= $combo['piezas'] ?> piezas</td>
                            <td><?= $combo['piezas'] ?></td>
                            <td><?= $combo['acomp'] ?></td>
                            <td><?= $combo['panes'] ?></td>
                            <td><?= $combo['ens_fam'] > 0 ? $combo['ens_fam'].' pequeñas' : '0' ?></td>
                            <td>$<?= number_format($combo['precio'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                    
                    <div class="info-box">
                        <strong>Nota:</strong> Cada acompañamiento puede ser: papas, ensalada de repollo, puré de papa o ensalada fresca.
                        El Combo 12 incluye adicionalmente 1 ensalada familiar (equivale a 5 ensaladas pequeñas).
                    </div>
                    
                    <h3>Postres:</h3>
                    <ul style="list-style: none; padding: 10px;">
                        <?php foreach ($postres as $postre): ?>
                        <li style="padding: 5px 0;">• <?= $postre['nombre'] ?>: $<?= number_format($postre['precio'], 2) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <h3>Extras:</h3>
                    <ul style="list-style: none; padding: 10px;">
                        <?php foreach ($extras as $item => $precio): ?>
                        <li style="padding: 5px 0;">• <?= ucfirst($item) ?>: $<?= number_format($precio, 2) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
            
            <div class="results-section">
                <?php if ($resultado && $personas > 0): ?>
                <div class="resultado">
                    <h2>Resultado para <?= $personas ?> personas</h2>
                    
                    <div class="piezas-info">
                        <p><strong>Configuración:</strong> <?= $piezasPorPersona ?> piezas por persona = 
                        <strong><?= $personas * $piezasPorPersona ?> piezas totales</strong></p>
                    </div>
                    
                    <div class="opcion-seleccionada">
                        <h3>Opción seleccionada: 
                            <?= $resultado['tipo'] == 'con_ensalada' ? 'CON ENSALADA' : 'SIN ENSALADA' ?>
                        </h3>
                        <p>El sistema determinó que esta es la opción más económica.</p>
                    </div>
                    
                    <div class="costo-total">
                        $<?= number_format($resultado['costo_total'], 2) ?>
                    </div>
                    
                    <!-- Desglose de costos -->
                    <div class="costo-desglose">
                        <h3>Desglose del costo:</h3>
                        <table>
                            <tr>
                                <td><strong>Combos y extras:</strong></td>
                                <td>$<?= number_format($resultado['costo'], 2) ?></td>
                            </tr>
                            <?php if ($resultado['costo_postres'] > 0): ?>
                            <tr>
                                <td><strong>Postres:</strong></td>
                                <td>$<?= number_format($resultado['costo_postres'], 2) ?></td>
                            </tr>
                            <?php endif; ?>
                            <tr style="border-top: 2px solid #ddd; font-weight: 600;">
                                <td><strong>TOTAL:</strong></td>
                                <td>$<?= number_format($resultado['costo_total'], 2) ?></td>
                            </tr>
                        </table>
                    </div>
                    
                    <h3>Combos a ordenar:</h3>
                    <div style="margin: 15px 0;">
                        <?php 
                        $nombres = ['6 piezas', '8 piezas', '10 piezas', '12 piezas'];
                        for ($i = 0; $i < 4; $i++): 
                            if ($resultado['combos'][$i] > 0): ?>
                                <span class="combo-badge">
                                    <?= $resultado['combos'][$i] ?> × <?= $nombres[$i] ?>
                                </span>
                            <?php endif;
                        endfor; ?>
                    </div>
                    
                    <h3>Extras necesarios:</h3>
                    <div style="margin: 15px 0;">
                        <?php if ($resultado['extras']['papas'] > 0): ?>
                            <span class="extra-badge">
                                <?= $resultado['extras']['papas'] ?> papas extra
                            </span>
                        <?php endif; ?>
                        <?php if ($resultado['extras']['ensaladas'] > 0): ?>
                            <span class="extra-badge">
                                <?= $resultado['extras']['ensaladas'] ?> ensaladas extra
                            </span>
                        <?php endif; ?>
                        <?php if ($resultado['extras']['panes'] > 0): ?>
                            <span class="extra-badge">
                                <?= $resultado['extras']['panes'] ?> panes extra
                            </span>
                        <?php endif; ?>
                        <?php if (array_sum($resultado['extras']) == 0): ?>
                            <p>No se necesitan extras adicionales</p>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($resultado['postres'])): ?>
                    <div class="postres-info">
                        <h3>Postres seleccionados:</h3>
                        <div style="margin: 15px 0;">
                            <?php foreach ($resultado['postres'] as $postre): ?>
                                <span class="postre-badge">
                                    <?= $postre['cantidad'] ?> × <?= $postre['nombre'] ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                        <p><strong>Total postres:</strong> $<?= number_format($resultado['costo_postres'], 2) ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <h3>Totales incluidos:</h3>
                    <table>
                        <tr><th>Item</th><th>Cantidad</th><th>Notas</th></tr>
                        <tr>
                            <td>Piezas de pollo</td>
                            <td><?= $resultado['totales']['piezas'] ?></td>
                            <td>
                                <?php if ($resultado['totales']['piezas'] > ($personas * $piezasPorPersona)): ?>
                                <span style="color: #4CAF50;">(+<?= $resultado['totales']['piezas'] - ($personas * $piezasPorPersona) ?> extras)</span>
                                <?php else: ?>
                                Exactas
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td>Acompañamientos</td>
                            <td><?= $resultado['totales']['acomp'] ?></td>
                            <td>Se pueden pedir como papas <?= $resultado['tipo'] == 'con_ensalada' ? 'o ensaladas' : '' ?></td>
                        </tr>
                        <?php if ($resultado['tipo'] == 'con_ensalada'): ?>
                        <tr>
                            <td>Ensaladas familiares</td>
                            <td><?= $resultado['totales']['ens_fam'] ?></td>
                            <td>(<?= $resultado['totales']['ens_fam']/5 ?> ensaladas familiares)</td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td>Panes</td>
                            <td><?= $resultado['totales']['panes'] ?></td>
                            <td>
                                <?php if ($resultado['totales']['panes'] >= ($incluirPan ? $personas : 0)): ?>
                                <span style="color: #4CAF50;">Suficientes</span>
                                <?php else: ?>
                                <span style="color: #FF6B6B;">Faltan <?= ($incluirPan ? $personas : 0) - $resultado['totales']['panes'] ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td>Picheles de bebida</td>
                            <td><?= $resultado['totales']['pichel'] ?></td>
                            <td>Aprox. <?= $resultado['totales']['pichel'] > 0 ? ceil($personas / $resultado['totales']['pichel']) : 0 ?> personas por pichel</td>
                        </tr>
                        <?php if (!empty($resultado['postres'])): ?>
                        <tr>
                            <td>Postres</td>
                            <td><?= array_sum(array_column($resultado['postres'], 'cantidad')) ?></td>
                            <td>Opcionales - ver detalle arriba</td>
                        </tr>
                        <?php endif; ?>
                    </table>
                    
                    <?php if (isset($instrucciones)): ?>
                    <h3>Instrucciones para el pedido:</h3>
                    <div class="instrucciones">
                        <?= nl2br(htmlspecialchars($instrucciones['resumen'])) ?>
                        
                        <p><strong>Detalle por combo:</strong></p>
                        <table>
                            <tr><th>Combo</th><th>Cant.</th><th>Acomp. total</th><th>Pedir como papas</th><th>Pedir como ensaladas</th></tr>
                            <?php foreach ($instrucciones['config_combos'] as $conf): ?>
                            <tr>
                                <td><?= $conf['nombre'] ?></td>
                                <td><?= $conf['cantidad'] ?></td>
                                <td><?= $conf['acomp_por_combo'] ?></td>
                                <td><?= $conf['pedir_como_papas'] ?></td>
                                <td><?= $conf['pedir_como_ensaladas'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                        
                        <p style="margin-top: 15px; font-weight: 600; color: #FF6B6B;">
                            ⚡ <strong>Recuerda:</strong> Especifica cómo quieres cada acompañamiento al hacer el pedido.
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <div class="resultado">
                    <h2>Error</h2>
                    <p>Por favor ingresa un número válido de personas (mayor a 0).</p>
                </div>
                <?php else: ?>
                <div class="resultado">
                    <h2>Instrucciones</h2>
                    <p>Configura tu pedido personalizado:</p>
                    
                    <div class="card ensalada-si" style="margin: 15px 0;">
                        <h3>📋 Configuración flexible:</h3>
                        <ul style="padding: 0 20px;">
                            <li><strong>Personas:</strong> Número total de comensales</li>
                            <li><strong>Piezas por persona:</strong> De 1 a 6 piezas (ajusta según el apetito)</li>
                            <li><strong>Ensalada:</strong> Elige si incluir o no ensalada</li>
                            <li><strong>Pan:</strong> Opcional para cada persona</li>
                            <li><strong>Postres:</strong> Selecciona la cantidad de cada postre (opcional)</li>
                        </ul>
                    </div>
                    
                    <div class="postres-info">
                        <h3>🍰 Postres disponibles:</h3>
                        <div class="postres-grid">
                            <?php foreach ($postres as $postre): ?>
                            <div class="postre-item">
                                <div class="postre-nombre"><?= $postre['nombre'] ?></div>
                                <div class="postre-precio">$<?= number_format($postre['precio'], 2) ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="info-box">
                        <strong>💡 Ejemplos de uso:</strong><br>
                        • <strong>Celebración:</strong> Añade postres para festejar<br>
                        • <strong>Cumpleaños:</strong> Pastel de chocolate o 3 leches familiar<br>
                        • <strong>Postre ligero:</strong> Keikitos individuales<br>
                        • <strong>Variedad:</strong> Combina diferentes postres para todos los gustos
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <footer style="text-align: center; padding: 20px; background: #f1f2f6; color: #636e72;">
            <p>Sistema de optimización de combos familiares | 
                Incluye postres opcionales: Keikitos, Flan, Encanelado, Pastel de Chocolate, Cheesecake de Fresa, 3 Leches Familiar</p>
        </footer>
    </div>
</body>
</html>
