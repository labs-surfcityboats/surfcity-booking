<?php
$version  = 'v2';
$accent   = '#00b4a0';
$headline = 'Book your day on the water, now with slip reservations';
$env      = ($_SERVER['ENVIRONMENT_NAME'] ?? getenv('ENVIRONMENT_NAME')) ?: 'Production';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Surf City Boats Booking (<?= $version ?>)</title>
  <style>
    body { margin: 0; font-family: system-ui, sans-serif; background: #0d2233; color: #fff; }
    header { background: <?= $accent ?>; padding: 18px 32px; font-weight: 700; font-size: 20px; }
    main { max-width: 720px; margin: 64px auto; padding: 0 24px; text-align: center; }
    h1 { font-size: 40px; margin-bottom: 12px; }
    p { color: #cfe3f1; font-size: 18px; }
    .badge { display: inline-block; margin: 6px; padding: 8px 18px; border-radius: 999px;
             background: <?= $accent ?>; font-weight: 700; }
    button { margin-top: 28px; padding: 14px 32px; font-size: 18px; border: 0; border-radius: 8px;
             background: <?= $accent ?>; color: #fff; }
  </style>
</head>
<body>
  <header>Surf City Boats</header>
  <main>
    <h1><?= $headline ?></h1>
    <p>Reserve a boat, pick your dock, and get on the water.</p>
    <div>
      <span class="badge">Version: <?= $version ?></span>
      <span class="badge">Environment: <?= htmlspecialchars($env) ?></span>
    </div>
    <button type="button">Check availability</button>
  </main>
</body>
</html>
