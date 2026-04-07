<?php
// ── Lógica de la calculadora ──────────────────────────────────────────────────

$result = '';
$error  = '';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['clear_history'])) {
        $_SESSION['history'] = [];

    } else {
        $num1      = isset($_POST['num1'])      ? trim($_POST['num1'])      : '';
        $num2      = isset($_POST['num2'])      ? trim($_POST['num2'])      : '';
        $operation = isset($_POST['operation']) ? trim($_POST['operation']) : '';
        $decimals  = isset($_POST['decimals'])  ? (int) $_POST['decimals'] : 2;

        if (!is_numeric($num1)) {
            $error = 'El primer número no es válido.';
        } elseif ($operation !== 'round' && !is_numeric($num2)) {
            $error = 'Ingresa un segundo número válido.';
        } else {
            $n1 = (float) $num1;
            $n2 = (float) $num2;

            switch ($operation) {
                case 'add':
                    $result = $n1 + $n2;
                    $symbol = '+';
                    break;
                case 'subtract':
                    $result = $n1 - $n2;
                    $symbol = '−';
                    break;
                case 'multiply':
                    $result = $n1 * $n2;
                    $symbol = '×';
                    break;
                default:
                    $error = 'Operación no reconocida.';
            }

            if ($error === '' && $result !== '') {
                if (!isset($_SESSION['history'])) $_SESSION['history'] = [];

                $entry = "{$num1} {$symbol} {$num2} = {$result}";
    
                array_unshift($_SESSION['history'], $entry);
                $_SESSION['history'] = array_slice($_SESSION['history'], 0, 5);
            }
        }
    }
}

$history  = $_SESSION['history'] ?? [];
$lastNum1 = $_POST['num1']     ?? '';
$lastNum2 = $_POST['num2']     ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP</title>
    <link rel="stylesheet" href="ProblemaN6.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@300;400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body>

<div class="app">

    <div class="display">
        <div class="history-log">
            <?php foreach ($history as $entry): ?>
                <div class="history-item"><?= htmlspecialchars($entry) ?></div>
            <?php endforeach; ?>
        </div>
        <div class="display-result">
            <?php if ($error): ?>
                <span class="err"><?= htmlspecialchars($error) ?></span>
            <?php elseif ($result !== ''): ?>
                <span class="res"><?= htmlspecialchars($result) ?></span>
            <?php else: ?>
                <span class="placeholder">0</span>
            <?php endif; ?>
        </div>
    </div>

 
    <form method="POST" action="" id="calcForm">
        <input type="hidden" name="operation" id="operation" value="">

        <div class="main-panel">

            <!-- Columna izquierda: inputs -->
            <div class="inputs-col">

                <div class="input-group">
                    <label class="input-label" for="num1">Número 1</label>
                    <input
                        type="number"
                        name="num1"
                        id="num1"
                        class="num-input"
                        placeholder="0"
                        value="<?= htmlspecialchars($lastNum1) ?>"
                        step="any"
                        autocomplete="off"
                    >
                </div>

                <div class="input-group">
                    <label class="input-label" for="num2">Número 2</label>
                    <input
                        type="number"
                        name="num2"
                        id="num2"
                        class="num-input"
                        placeholder="0"
                        value="<?= htmlspecialchars($lastNum2) ?>"
                        step="any"
                        autocomplete="off"
                    >
                </div>

                <?php if ($history): ?>
                <button type="submit" name="clear_history" value="1" class="btn-clear-hist">
                    AC
                </button>
                <?php endif; ?>

            </div>

            <!-- Columna derecha: botones de operación -->
            <div class="ops-col">
                <button type="submit" class="btn btn-op-green"       onclick="setOp('add')">+</button>
                <button type="submit" class="btn btn-op-green"  onclick="setOp('subtract')">−</button>
                <button type="submit" class="btn btn-op-green"  onclick="setOp('multiply')">×</button>
                <button type="submit" class="btn btn-equals"    onclick="setOp('round')">≈</button>
            </div>

        </div>

    </form>

</div><!-- .app -->

<script>
    function setOp(op) {
        document.getElementById('operation').value = op;
    }

    function toggleDecimals() {
        const panel = document.getElementById('decimalsPanel');
        panel.classList.toggle('visible');
        if (panel.classList.contains('visible')) {
            setOp('round');
        } else {
            document.getElementById('operation').value = '';
        }
    }

    function setDecimals(d, el) {
        document.getElementById('decimals').value = d;
        document.querySelectorAll('.btn-dec').forEach(b => b.classList.remove('active'));
        el.classList.add('active');
    }
</script>

</body>
</html>