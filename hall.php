<?php
require_once __DIR__ . '/database.php';

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$matches = [];
$leaders = [];
$error = '';
try {
    $conn = letters_game_db_connection();
    $matches = $conn->query('SELECT room_code, title, winner, red_score, blue_score, players_json, finished_at FROM game_history ORDER BY finished_at DESC, id DESC LIMIT 500')->fetch_all(MYSQLI_ASSOC);
    foreach ($matches as $match) {
        foreach ((array)json_decode($match['players_json'], true) as $player) {
            $name = trim((string)($player['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $key = mb_strtolower($name, 'UTF-8');
            if (!isset($leaders[$key])) {
                $leaders[$key] = ['name' => $name, 'correct' => 0, 'matches' => 0, 'wins' => 0];
            }
            $leaders[$key]['correct'] += (int)($player['correct'] ?? 0);
            $leaders[$key]['matches']++;
            if (($player['team'] ?? null) === $match['winner']) {
                $leaders[$key]['wins']++;
            }
        }
    }
    usort($leaders, function ($a, $b) {
        return [$b['correct'], $b['wins'], $a['matches']] <=> [$a['correct'], $a['wins'], $b['matches']];
    });
    $leaders = array_slice($leaders, 0, 20);
} catch (Throwable $e) {
    error_log('Letters hall of fame error: ' . $e->getMessage());
    $error = 'تعذر تحميل السجل حالياً.';
}

function best_of($playersJson)
{
    $players = (array)json_decode($playersJson, true);
    $top = 0;
    foreach ($players as $player) {
        $top = max($top, (int)($player['correct'] ?? 0));
    }
    if ($top === 0) {
        return '—';
    }
    $names = [];
    foreach ($players as $player) {
        if ((int)($player['correct'] ?? 0) === $top) {
            $names[] = $player['name'];
        }
    }
    return implode(' و ', $names) . ' (' . $top . ')';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة الشرف</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); min-height: 100vh; margin: 0; padding: 20px; color: #2c3e50; }
        main { max-width: 900px; margin: 0 auto; }
        h1 { text-align: center; font-weight: 900; margin: 40px 0 8px; }
        h2 { margin: 32px 0 12px; }
        .card { background: #fff; border-radius: 16px; padding: 16px; box-shadow: 0 8px 24px rgba(0,0,0,.08); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; text-align: right; border-bottom: 1px solid #eef1f4; white-space: nowrap; }
        th { color: #64748b; font-size: 14px; }
        .red { color: #b91c1c; font-weight: bold; }
        .blue { color: #1d4ed8; font-weight: bold; }
        .back { display: inline-block; margin-top: 24px; padding: 10px 24px; border-radius: 50px; background: #2c3e50; color: #fff; text-decoration: none; font-weight: bold; }
        .empty { text-align: center; color: #64748b; padding: 20px; }
    </style>
</head>
<body>
<main>
    <h1>🏆 لوحة الشرف</h1>
    <?php if ($error): ?><p class="empty"><?= h($error) ?></p><?php endif; ?>

    <h2>أفضل اللاعبين</h2>
    <div class="card">
        <?php if ($leaders): ?>
            <table>
                <thead><tr><th>#</th><th>اللاعب</th><th>الإجابات الصحيحة</th><th>المباريات</th><th>مرات الفوز</th></tr></thead>
                <tbody>
                <?php foreach ($leaders as $index => $leader): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= h($leader['name']) ?></td>
                        <td><?= (int)$leader['correct'] ?></td>
                        <td><?= (int)$leader['matches'] ?></td>
                        <td><?= (int)$leader['wins'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty">لا توجد مباريات منتهية بعد.</p>
        <?php endif; ?>
    </div>

    <h2>آخر المباريات</h2>
    <div class="card">
        <?php if ($matches): ?>
            <table>
                <thead><tr><th>التاريخ</th><th>المسابقة</th><th>الفائز</th><th>النتيجة (أحمر - أزرق)</th><th>أفضل لاعب</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($matches, 0, 20) as $match): ?>
                    <tr>
                        <td><?= h($match['finished_at']) ?></td>
                        <td><?= h($match['title']) ?></td>
                        <td class="<?= $match['winner'] === 'red' ? 'red' : 'blue' ?>"><?= $match['winner'] === 'red' ? 'الأحمر' : 'الأزرق' ?></td>
                        <td><?= (int)$match['red_score'] ?> - <?= (int)$match['blue_score'] ?></td>
                        <td><?= h(best_of($match['players_json'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty">لا توجد مباريات منتهية بعد.</p>
        <?php endif; ?>
    </div>
    <p style="text-align:center;"><a class="back" href="index.php">العودة إلى الألعاب</a></p>
</main>
</body>
</html>
