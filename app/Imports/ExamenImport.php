<?php

namespace App\Imports;

use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ExamenImport
{
    public function importarDesdeExcel(string $path)
    {
        try {
            $spreadsheet = IOFactory::load($path);
        } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
            throw new \Exception('No se pudo leer el archivo Excel. Puede estar dañado');
        }
        //estructura del json
        $encuesta = [
            'titulo' => '',
            'descripcion' => '',
            'areas' => [],
            'preguntas' => [],
            'interpretaciones' => []
        ];
        $nombresPorDefecto = ['Hoja1', 'Sheet1', 'Sheet2', 'Sheet3'];
        foreach ($spreadsheet->getSheetNames() as $sheetName) {
            $sheet = $spreadsheet->getSheetByName($sheetName);
            $data = $sheet->toArray(null, true, true, true);
            // Sanear todas las celdas
            foreach ($data as &$row) {
                foreach ($row as &$cell) {
                    $cell = $this->limpiarCelda($cell);
                }
            }
            // Validar encabezados fila 1 antes de procesar cualquier fila
            if ($spreadsheet->getIndex($sheet) === 0) {
                $this->validarEncabezados($data[1] ?? []);
                // Validar que fila 2, columna A (titulo) no esté vacía
                if (empty(trim($data[2]['A'] ?? ''))) {
                    throw new \Exception("La fila 2, columna A (Titulo) es obligatoria y está vacía.");
                }
                $encuesta['titulo'] = trim($data[2]['A']);
                $encuesta['descripcion'] = $data[2]['B'] ?? '';
            }
            // Si el nombre no es uno por defecto, se considera un área
            $esNombrePersonalizado = !in_array($sheetName, $nombresPorDefecto);
            $areaId = null;
            if ($esNombrePersonalizado) {
                $areaId = count($encuesta['areas']);
                $encuesta['areas'][$areaId] = ['descripcion' => $sheetName];
            }
            // Procesar preguntas e interpretaciones
            $this->procesarPreguntas($data, $encuesta, $areaId);
            $this->procesarInterpretaciones($data, $encuesta, $areaId);
        }
        return $encuesta;
    }
    protected function validarEncabezados(array $fila)
    {
        $encabezadosEsperados = [
            'A' => 'titulo',
            'B' => 'descripcion',
            'C' => 'numero_pregunta',
            'D' => 'tipo_de_pregunta',
            'E' => 'texto_de_la_pregunta',
            'F' => '1_punto',
            'G' => '2_puntos',
            'H' => '3_puntos',
            'I' => '4_puntos',
            'J' => '5_puntos',
            'K' => 'respuestas_sin_valor',
            'L' => 'respuesta_vinculada',
            'M' => 'interpretacion',
            'N' => 'rangos',
        ];
        foreach ($encabezadosEsperados as $col => $textoEsperado) {
            $valor = strtolower(trim($fila[$col] ?? ''));
            if ($valor !== strtolower($textoEsperado)) {
                throw new \Exception("Encabezado incorrecto en columna {$col}: se esperaba '{$textoEsperado}', se encontró '{$fila[$col]}'");
            }
        }
    }
    protected function validarFila(array $row, int $numeroFila)
    {
        // 1. Validar numero_pregunta (columna C)
        $numero = $row['C'] ?? null;
        if (empty($numero)) {
            throw new \Exception("Fila {$numeroFila}: La columna 'numero_pregunta' (C) está vacía.");
        }
        // Debe ser un número o número con punto decimal, ej: 1, 2.1, 10.2 etc.
        if (!preg_match('/^\d+(\.\d+)?$/', $numero)) {
            throw new \Exception("Fila {$numeroFila}: El valor en 'numero_pregunta' (C) debe ser un número o número decimal (ej: 1, 1.1, 2.2). Encontrado: '{$numero}'.");
        }
        // 2. Validar tipo_de_pregunta (columna D)
        $tipo = strtolower(trim($row['D'] ?? ''));
        $tiposValidos = ['orientadores', 'cerrada', 'abierta', 'condicional'];
        if (!in_array($tipo, $tiposValidos)) {
            throw new \Exception("Fila {$numeroFila}: El 'tipo_de_pregunta' (D) debe ser uno de: " . implode(', ', $tiposValidos) . ". Encontrado: '{$tipo}'.");
        }
        // 3. Validar respuestas_sin_valor (columna K)
        $respuestasSinValor = strtolower(trim($row['K'] ?? ''));
        if (!empty($respuestasSinValor) && $respuestasSinValor !== 'sin valor') {
            throw new \Exception("Fila {$numeroFila}: La columna 'respuestas_sin_valor' (K) debe estar vacía o contener exactamente 'sin valor'. Encontrado: '{$respuestasSinValor}'.");
        }
        // 4. Validar respuesta_vinculada (columna L) según si es pregunta adicional
        $respuestaVinculada = trim($row['L'] ?? '');
        $esPreguntaAdicional = strpos($numero, '.') !== false;
        if ($esPreguntaAdicional && empty($respuestaVinculada)) {
            throw new \Exception("Fila {$numeroFila}: 'respuesta_vinculada' (L) es obligatorio para preguntas adicionales (numero_pregunta con punto).");
        }
        if (!$esPreguntaAdicional && !empty($respuestaVinculada)) {
            throw new \Exception("Fila {$numeroFila}: 'respuesta_vinculada' (L) debe estar vacía si 'numero_pregunta' no es una pregunta adicional.");
        }
    }
    protected function limpiarCelda($valor)
    {
        if (is_string($valor)) {
            // Prevenir fórmulas (como =cmd, =HYPERLINK, etc)
            if (preg_match('/^=/', $valor)) {
                return '';
            }
            // Eliminar HTML, etiquetas, etc.
            $valor = strip_tags($valor);
            $valor = htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        return $valor;
    }
    protected function procesarPreguntas(array $data, array &$encuesta, ?int $areaId)
    {
        foreach ($data as $filaNum => $row) {
            if ($filaNum === 1) continue;
            $numero = $row['C'] ?? null;
            $tipo = $row['D'] ?? null;
            $texto = $row['E'] ?? null;
            // Saltar filas que no son preguntas
            if (!$numero || !$tipo || !$texto) {
                continue;
            }
            $this->validarFila($row, $filaNum);
            $pregunta = [
                'numero' => $numero,
                'texto' => $texto,
                'tipo' => strtolower($tipo),
                'area_id' => $areaId,
            ];
            // Manejar preguntas adicionales
            if (Str::contains($numero, '.')) {
                $pregunta['es_adicional'] = true;
                $pregunta['respuesta_relacionada'] = $row['L'] ?? null; // Cambiado a columna L
            }
            // Procesar respuestas si existen
            if (!empty($row['F'])) {
                if (!isset($row['K']) || strtolower(trim($row['K'])) !== 'sin valor') {
                    $respuestas = [];
                    foreach (range('F', 'J') as $col) {
                        if (!isset($row[$col]) || empty($row[$col])) break;
                        $respuestas[] = [
                            'texto' => $row[$col],
                            'valor' => $this->getValorRespuesta($col) // F=1, G=2, H=3,I=4,J=5.
                        ];
                    }
                    $pregunta['respuestas'] = $respuestas;
                } else {
                    $respuestas = [];
                    foreach (range('F', 'J') as $col) {
                        if (!isset($row[$col]) || empty($row[$col])) break;
                        $respuestas[] = [
                            'texto' => $row[$col],
                            'valor' => 0 // Sin valor.
                        ];
                    }
                    $pregunta['respuestas'] = $respuestas;
                }
            }
            $encuesta['preguntas'][] = $pregunta;
        }
    }
    protected function procesarInterpretaciones(array $data, array &$encuesta, ?int $areaId)
    {
        foreach ($data as $row) {
            if (isset($row['M']) && isset($row['N'])) {
                $rango = $this->parsearRango($row['N']);
                if ($rango) {
                    $encuesta['interpretaciones'][] = [
                        'texto' => trim($row['M']),
                        'minimo' => $rango['minimo'],
                        'maximo' => $rango['maximo'],
                        'area_id' => $areaId,
                    ];
                }
            }
        }
    }
    protected function getValorRespuesta(string $col): int
    {
        // Convierte letra de columna a valor numérico (F=1, G=2, etc.)
        return ord(strtoupper($col)) - ord('F') + 1;
    }
    protected function parsearRango(string $rangoStr): ?array
    {
        // Limpiar y parsear el string de rango (ej: "0-10" o ">= 11")
        $rangoStr = trim($rangoStr);
        // Formato con guión (0-10)
        if (strpos($rangoStr, '-') !== false) {
            $partes = explode('-', $rangoStr);
            if (count($partes) === 2) {
                return [
                    'minimo' => (int) filter_var($partes[0], FILTER_SANITIZE_NUMBER_INT),
                    'maximo' => (int) filter_var($partes[1], FILTER_SANITIZE_NUMBER_INT)
                ];
            }
        }
        // Formato con mayor/menor que (>= 11)
        elseif (preg_match('/^(>=|<=|>|<)\s*(\d+)$/', $rangoStr, $matches)) {
            $valor = (int)$matches[2];
            switch ($matches[1]) {
                case '>=':
                    return ['minimo' => $valor, 'maximo' => PHP_INT_MAX];
                case '<=':
                    return ['minimo' => 0, 'maximo' => $valor];
                case '>':
                    return ['minimo' => $valor + 1, 'maximo' => PHP_INT_MAX];
                case '<':
                    return ['minimo' => 0, 'maximo' => $valor - 1];
            }
        }
        return null;
    }
}
