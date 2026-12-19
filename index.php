<?php
// Jogo do Galo sem sessoes: o estado do tabuleiro vai no URL (?b=---------)
// '-' = casa vazia, 'X' = jogador, 'O' = computador

$wins = [
    [0, 1, 2], [3, 4, 5], [6, 7, 8],
    [0, 3, 6], [1, 4, 7], [2, 5, 8],
    [0, 4, 8], [2, 4, 6],
];

function winner($c, $wins) {
    foreach ($wins as $l) {
        if ($c[$l[0]] !== '-' && $c[$l[0]] === $c[$l[1]] && $c[$l[1]] === $c[$l[2]]) {
            return $c[$l[0]];
        }
    }
    return '';
}

function empties($c) {
    $e = [];
    foreach ($c as $i => $v) {
        if ($v === '-') {
            $e[] = $i;
        }
    }
    return $e;
}

// Jogada que faz $mark ganhar de imediato (ou null)
function findMove($c, $mark, $wins) {
    foreach (empties($c) as $i) {
        $t = $c;
        $t[$i] = $mark;
        if (winner($t, $wins) === $mark) {
            return $i;
        }
    }
    return null;
}

$b = isset($_GET['b']) ? $_GET['b'] : '---------';
if (!preg_match('/^[-XO]{9}$/', $b)) {
    $b = '---------';
}
$cells = str_split($b);

// Se o jogador acabou de jogar (mais X do que O) e o jogo nao acabou, joga o computador
$nx = count(array_keys($cells, 'X'));
$no = count(array_keys($cells, 'O'));
if (winner($cells, $wins) === '' && count(empties($cells)) > 0 && $nx > $no) {
    $m = findMove($cells, 'O', $wins);        // 1. ganhar
    if ($m === null) {
        $m = findMove($cells, 'X', $wins);    // 2. bloquear
    }
    if ($m === null) {
        $e = empties($cells);                  // 3. jogada aleatoria
        $m = $e[array_rand($e)];
    }
    $cells[$m] = 'O';
}

$w = winner($cells, $wins);
$full = count(empties($cells)) === 0;
$over = ($w !== '' || $full);

if ($w === 'X') {
    $msg = 'Ganhaste! Parabéns!';
} elseif ($w === 'O') {
    $msg = 'O computador ganhou.';
} elseif ($full) {
    $msg = 'Empate.';
} else {
    $msg = 'A tua vez (jogas com X). Clica numa casa vazia.';
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Jogo do Galo</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 40px; }
        table { margin: 20px auto; border-collapse: collapse; }
        td { width: 90px; height: 90px; border: 3px solid #333; padding: 0; }
        td a, td span {
            display: flex; align-items: center; justify-content: center;
            width: 100%; height: 90px; font-size: 48px; text-decoration: none;
        }
        td a:hover { background: #eef; cursor: pointer; }
        .x { color: #c0392b; }
        .o { color: #2471a3; }
        .btn {
            display: inline-block; font-size: 16px; padding: 8px 16px;
            border: 1px solid #333; border-radius: 4px; color: #000; text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Jogo do Galo</h1>
    <p><strong><?php echo $msg; ?></strong></p>

    <table>
        <?php for ($r = 0; $r < 3; $r++): ?>
        <tr>
            <?php for ($c = 0; $c < 3; $c++): $i = $r * 3 + $c; ?>
            <td>
                <?php if ($cells[$i] === '-' && !$over):
                    $next = $cells;
                    $next[$i] = 'X';
                    $link = '?b=' . implode('', $next);
                ?>
                    <a href="<?php echo $link; ?>">&nbsp;</a>
                <?php else: ?>
                    <span class="<?php echo strtolower($cells[$i]); ?>"><?php echo $cells[$i] === '-' ? '&nbsp;' : $cells[$i]; ?></span>
                <?php endif; ?>
            </td>
            <?php endfor; ?>
        </tr>
        <?php endfor; ?>
    </table>

    <a class="btn" href="?b=---------">Novo jogo</a>
</body>
</html>