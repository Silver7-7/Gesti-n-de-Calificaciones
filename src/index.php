<?php
/**
 * TAREA GRUPAL: SISTEMA DE GESTIÓN DE CALIFICACIONES
 */

// ==========================================
// CAPA DE LÓGICA (BACKEND) - DESARROLLADA POR: BRYAN
// ==========================================

// Módulo 4: Control de flujo y validación crítica (Manejo de formulario vacío)
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($_POST['estudiantes'])) {
    die("<div class='bg-red-600 text-white p-4 text-center font-bold'>ERROR: No se recibieron datos.</div>");
}

// Función con return para evaluar aprobación (Módulo 4)
function verificarAprobado($promedio) {
    return $promedio >= 71; 
}

$resultados = [];
$totales = ['aprobados' => 0, 'reprobados' => 0];
$mejor_nota = -1; $peor_nota = 101;
$estudiante_top = ""; $estudiante_low = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST['estudiantes'] as $estudiante) {
        // Validación de existencia de llaves para evitar Warnings
        $nombre = isset($estudiante['nombre']) ? trim($estudiante['nombre']) : "";
        $n1 = isset($estudiante['n1']) ? $estudiante['n1'] : "";
        $n2 = isset($estudiante['n2']) ? $estudiante['n2'] : "";
        $n3 = isset($estudiante['n3']) ? $estudiante['n3'] : "";

        // Uso de continue para omitir filas vacías o datos no numéricos (Módulo 4)
        if (empty($nombre) || !is_numeric($n1) || !is_numeric($n2) || !is_numeric($n3)) {
            continue;
        }

        // Validación de rangos (0-100)
        if ($n1 < 0 || $n1 > 100 || $n2 < 0 || $n2 > 100 || $n3 < 0 || $n3 > 100) {
            continue;
        }

        $promedio = ($n1 + $n2 + $n3) / 3;

        // Módulo 2: Estructuras condicionales (if / elseif / else) para escala
        if ($promedio >= 91) $escala = "Sobresaliente";
        elseif ($promedio >= 71) $escala = "Bueno";
        elseif ($promedio >= 61) $escala = "Regular";
        else $escala = "Reprobado";

        // Módulo 2: Sentencia switch para asignar letra
        switch (true) {
            case ($promedio >= 91): $letra = "A"; break;
            case ($promedio >= 81): $letra = "B"; break;
            case ($promedio >= 71): $letra = "C"; break;
            case ($promedio >= 61): $letra = "D"; break;
            default: $letra = "F"; break;
        }

        $aprobado = verificarAprobado($promedio);
        
        // Lógica del Módulo 5 Estadísticas Procesadas
        if ($aprobado) $totales['aprobados']++; else $totales['reprobados']++;
        
        if ($promedio > $mejor_nota) { $mejor_nota = $promedio; $estudiante_top = $nombre; }
        if ($promedio < $peor_nota) { $peor_nota = $promedio; $estudiante_low = $nombre; }

        $resultados[] = [
            'nombre' => $nombre, 'n1' => $n1, 'n2' => $n2, 'n3' => $n3,
            'promedio' => $promedio, 'escala' => $escala, 'letra' => $letra,
            'aprobado' => $aprobado
        ];

        // Módulo 4: Uso de break para detener búsqueda en nota perfecta
        if ($promedio == 100) break;
    }
}
?>


<!--  

// ==========================================
// CAPA DE DISEÑO (FRONTEND) - DESARROLLADA POR: FABIÁN
// ==========================================  

-->


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>UTP - Desarrollo de Software VII</title>
    <link href="../css/output.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

    <div class="max-w-5xl mx-auto my-10 bg-white shadow-2xl rounded-2xl overflow-hidden">
        
        <header class="bg-blue-700 p-6 text-white text-center">
            <h1 class="text-2xl font-black tracking-tight uppercase">Gestión de Calificaciones</h1>
            <p class="text-blue-100 text-sm">Universidad Tecnológica de Panamá</p>
        </header>

        <main class="p-8">
            <form method="POST" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php for($j=1; $j<=10; $j++): ?>
                    <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <span class="text-xs font-bold text-gray-400"><?php echo $j; ?></span>
                        <input type="text" name="estudiantes[<?php echo $j; ?>][nombre]" placeholder="Nombre" class="w-full text-sm border-none bg-transparent focus:ring-0">
                        <input type="number" name="estudiantes[<?php echo $j; ?>][n1]" placeholder="N1" class="w-10 text-xs border-b">
                        <input type="number" name="estudiantes[<?php echo $j; ?>][n2]" placeholder="N2" class="w-10 text-xs border-b">
                        <input type="number" name="estudiantes[<?php echo $j; ?>][n3]" placeholder="N3" class="w-10 text-xs border-b">
                    </div>
                    <?php endfor; ?>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-xl hover:shadow-lg transition-all active:scale-95">Procesar Reporte Académico</button>
            </form>

            <?php if (!empty($resultados)): ?>
                <section class="mt-12 space-y-8">
                    
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="p-4 bg-green-50 border-t-4 border-green-500 rounded shadow-sm text-center">
                            <p class="text-[10px] text-green-600 font-bold uppercase">Aprobados</p>
                            <p class="text-xl font-black"><?php echo $totales['aprobados']; ?></p>
                        </div>
                        <div class="p-4 bg-red-50 border-t-4 border-red-500 rounded shadow-sm text-center">
                            <p class="text-[10px] text-red-600 font-bold uppercase">Reprobados</p>
                            <p class="text-xl font-black"><?php echo $totales['reprobados']; ?></p>
                        </div>
                        <div class="p-4 bg-blue-50 border-t-4 border-blue-500 rounded shadow-sm text-center">
                            <p class="text-[10px] text-blue-600 font-bold uppercase">Nota Más Alta</p>
                            <p class="text-xs font-bold truncate px-1"><?php echo $estudiante_top; ?></p>
                        </div>
                        <div class="p-4 bg-yellow-50 border-t-4 border-yellow-500 rounded shadow-sm text-center">
                            <p class="text-[10px] text-yellow-600 font-bold uppercase">Nota Más Baja</p>
                            <p class="text-xs font-bold truncate px-1"><?php echo $estudiante_low; ?></p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-800 text-white uppercase font-bold text-[10px]">
                                <tr>
                                    <th class="p-4">Nombre</th>
                                    <th class="p-4 text-center">Notas</th>
                                    <th class="p-4 text-center">Promedio</th>
                                    <th class="p-4 text-center">Letra</th>
                                    <th class="p-4 text-center">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach($resultados as $r): ?>
                                <tr>
                                    <td class="p-4 font-semibold text-gray-800"><?php echo $r['nombre']; ?></td>
                                    <td class="p-4 text-center text-gray-500"><?php echo "{$r['n1']} | {$r['n2']} | {$r['n3']}"; ?></td>
                                    <td class="p-4 text-center font-bold text-blue-600"><?php echo number_format($r['promedio'], 1); ?>%</td>
                                    <td class="p-4 text-center font-black text-lg"><?php echo $r['letra']; ?></td>
                                    <td class="p-4 text-center">
                                        <span class="px-2 py-1 rounded text-[10px] font-bold <?php echo $r['aprobado'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                            <?php echo $r['aprobado'] ? 'APROBADO' : 'REPROBADO'; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="p-6 bg-slate-900 rounded-2xl text-white">
                            <h3 class="text-xs uppercase opacity-60 font-bold">Promedio General del Grupo</h3>
                            <?php 
                                $s=0; $i=0;
                                while($i < count($resultados)) { $s += $resultados[$i]['promedio']; $i++; }
                                $final = count($resultados) > 0 ? $s / count($resultados) : 0;
                            ?>
                            <div class="text-4xl font-black mt-2"><?php echo number_format($final, 1); ?>%</div>
                        </div>

                        <div class="p-6 bg-red-50 border border-red-100 rounded-2xl">
                            <h3 class="text-xs uppercase text-red-400 font-bold italic">Seguimiento de Reprobados</h3>
                            <ul class="mt-2 text-red-700 font-medium">
                                <?php $z=0; do {
                                    if(isset($resultados[$z]) && !$resultados[$z]['aprobado']) echo "<li>⚠ " . $resultados[$z]['nombre'] . "</li>";
                                    $z++;
                                } while ($z < count($resultados)); ?>
                            </ul>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>