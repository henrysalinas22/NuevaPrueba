<?php
session_start();

// Incluir configuración y funciones
require_once 'config.php';
require_once 'funciones.php';

// Inicializar variables
$resultado = null;
$personas = 0;
$piezasPorPersona = 2;
$incluirPan = true;
$incluirEnsalada = true;
$postresSeleccionados = [];

// Procesar formulario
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
    if ($piezasPorPersona > 6) $piezasPorPersona = 6;
    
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
            $resultado_con_ensalada = calcularMejorCombinacion($personas, $piezasPorPersona, $incluirPan, true);
        }
        
        // Calcular SIN ensalada
        $resultado_sin_ensalada = calcularMejorCombinacion($personas, $piezasPorPersona, $incluirPan, false);
        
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
            $instrucciones = calcularInstrucciones($resultado['combos'], $necesidades_inst, $resultado['extras'], $resultado['tipo'] == 'con_ensalada', $postresSeleccionados);
        }
    }
}

// Guardar en sesión para persistencia
$_SESSION['resultado'] = $resultado;
$_SESSION['personas'] = $personas;
$_SESSION['piezasPorPersona'] = $piezasPorPersona;
$_SESSION['incluirPan'] = $incluirPan;
$_SESSION['incluirEnsalada'] = $incluirEnsalada;
$_SESSION['postresSeleccionados'] = $postresSeleccionados;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Combos Familiares</title>
    <link rel="stylesheet" href="estilos.css">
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
                                    min="1" max="100" value="<?= htmlspecialchars($personas) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="piezas_por_persona">Piezas por persona:</label>
                                <input type="number" id="piezas_por_persona" name="piezas_por_persona" 
                                    min="1" max="6" value="<?= htmlspecialchars($piezasPorPersona) ?>" required>
                            </div>
                        </div>
                        <div class="card postres">
                            <h3>🍰 Postres Opcionales</h3>
                            <p style="color: #666; margin-bottom: 15px;">Selecciona la cantidad de cada postre (0 para no incluir)</p>
                            
                            <div class="postres-grid">
                                <?php foreach ($postres as $key => $postre): ?>
                                <div class="postre-item">
                                    <div class="postre-nombre"><?= htmlspecialchars($postre['nombre']) ?></div>
                                    <div class="postre-precio">$<?= number_format($postre['precio'], 2) ?></div>
                                    <div class="postre-cantidad">
                                        <label for="postre_<?= $key ?>">Cantidad:</label>
                                        <input type="number" 
                                            id="postre_<?= $key ?>" 
                                            name="postres[<?= $key ?>]" 
                                            min="0" 
                                            max="200" 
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
                    
                    <h3>Postres:</h3>
                    <ul style="list-style: none; padding: 10px;">
                        <?php foreach ($postres as $postre): ?>
                        <li style="padding: 5px 0;">• <?= htmlspecialchars($postre['nombre']) ?>: $<?= number_format($postre['precio'], 2) ?></li>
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
                    <h2>Resultado para <?= htmlspecialchars($personas) ?> personas</h2>
                    
                    <div class="piezas-info">
                        <p><strong>Configuración:</strong> <?= htmlspecialchars($piezasPorPersona) ?> piezas por persona = 
                        <strong><?= htmlspecialchars($personas * $piezasPorPersona) ?> piezas totales</strong></p>
                    </div>
                    
                    <div class="opcion-seleccionada">
                        <h3>Opción seleccionada: 
                           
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
                                    <?= htmlspecialchars($postre['cantidad']) ?> × <?= htmlspecialchars($postre['nombre']) ?>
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
                                <td><?= htmlspecialchars($conf['nombre']) ?></td>
                                <td><?= htmlspecialchars($conf['cantidad']) ?></td>
                                <td><?= htmlspecialchars($conf['acomp_por_combo']) ?></td>
                                <td><?= htmlspecialchars($conf['pedir_como_papas']) ?></td>
                                <td><?= htmlspecialchars($conf['pedir_como_ensaladas']) ?></td>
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
                                <div class="postre-nombre"><?= htmlspecialchars($postre['nombre']) ?></div>
                                <div class="postre-precio">$<?= number_format($postre['precio'], 2) ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                </div>
                <?php endif; ?>
            </div>
        </div>
        <footer style="text-align: center; padding: 20px; background: #f1f2f6; color: #636e72;">
            <p>Copyright © Henry Salinas 2026 </p>
        </footer>
    </div>
</body>
</html>