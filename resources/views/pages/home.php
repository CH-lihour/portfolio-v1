<section class="mx-auto max-w-6xl px-6 py-24">

    <p class="text-primary">
        Hello, I'm
    </p>

    <h1 class="mt-4 text-6xl font-bold">
        <?= htmlspecialchars($site['name']) ?>
    </h1>

    <h2 class="mt-4 text-2xl text-slate-400">
        <?= htmlspecialchars($site['role']) ?>
    </h2>

    <p class="mt-6 max-w-xl text-slate-400">
        <?= htmlspecialchars($site['intro']) ?>
    </p>

    <a href="/about"
       class="mt-8 inline-block rounded-lg bg-primary px-6 py-3">
        About Me
    </a>

</section>