<?php
// روابط الانضمام وشاشة العرض القديمة كانت تشير إلى index.php، فنحوّلها إلى صفحة لعبة الحروف
if (isset($_GET['room']) || isset($_GET['display'])) {
    header('Location: letters.php?' . http_build_query($_GET), true, 302);
    exit;
}

// قائمة الألعاب: لإضافة لعبة جديدة أضف عنصراً هنا
$games = [
    [
        'title' => 'لعبة الحروف',
        'description' => 'مسابقة جماعية بين فريقين؛ أجيبوا عن الأسئلة واربطوا حروف اللوحة لبناء مساركم أولاً.',
        'icon' => 'أ',
        'url' => 'letters.php',
    ],
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الألعاب</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); min-height: 100vh; margin: 0; padding: 20px; text-align: center; }
        .admin-link { position: absolute; top: 20px; left: 20px; background: #2c3e50; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 8px; font-weight: bold; }
        h1 { font-weight: 900; color: #2c3e50; font-size: 42px; margin: 70px 0 8px; }
        .subtitle { color: #64748b; font-size: 20px; margin-bottom: 36px; }
        .games { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 300px)); gap: 22px; justify-content: center; max-width: 960px; margin: 0 auto; }
        .game-card { display: block; background: #fff; border-radius: 18px; padding: 28px 22px; text-decoration: none; color: #2c3e50; box-shadow: 0 8px 24px rgba(0,0,0,.1); transition: transform .2s, box-shadow .2s; }
        .game-card:hover, .game-card:focus-visible { transform: translateY(-4px); box-shadow: 0 14px 30px rgba(0,0,0,.16); }
        .game-icon { width: 84px; height: 84px; margin: 0 auto 14px; border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 48px; font-weight: 900; color: #fff; background: linear-gradient(145deg, #ff6b6b, #2e86de); }
        .game-card h2 { margin: 0 0 8px; font-size: 26px; }
        .game-card p { margin: 0 0 16px; color: #475569; line-height: 1.6; }
        .play { display: inline-block; padding: 10px 28px; border-radius: 50px; background: linear-gradient(145deg, #1dd1a1, #10ac84); color: #fff; font-weight: 900; }
        .hall-link { color: #2c3e50; font-weight: bold; }
        @media (max-width: 520px) { h1 { font-size: 32px; margin-top: 80px; } }
    </style>
</head>
<body>
    <a href="admin.php" class="admin-link">🔒 دخول المشرف</a>
    <h1>🎮 الألعاب</h1>
    <p class="subtitle">اختر اللعبة التي تريد أن تلعبها</p>
    <main class="games">
        <?php foreach ($games as $game): ?>
            <a class="game-card" href="<?= htmlspecialchars($game['url'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="game-icon" aria-hidden="true"><?= htmlspecialchars($game['icon'], ENT_QUOTES, 'UTF-8') ?></div>
                <h2><?= htmlspecialchars($game['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p><?= htmlspecialchars($game['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <span class="play">العب الآن</span>
            </a>
        <?php endforeach; ?>
    </main>
    <p style="margin-top:32px;"><a class="hall-link" href="hall.php">🏆 لوحة الشرف وسجل المباريات</a></p>
</body>
</html>
