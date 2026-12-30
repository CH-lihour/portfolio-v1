<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($title ?? 'Portfolio') ?>
    </title>

    <link rel="stylesheet" href="/build/app.css">

    <script type="module" src="/build/app.js"></script>
</head>

<body class="bg-slate-950 text-white">

    <?php require __DIR__ . '/../components/navbar.php'; ?>

    <main class="min-h-screen">
        <?= $content ?>
    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>

</body>
</html>