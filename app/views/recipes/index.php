<section class="panel">
    <h1>Recipe Collection</h1>
    <div class="grid three">
        <?php foreach ($recipes as $recipe): ?>
            <article class="card">
                <h3><?= htmlspecialchars($recipe['title']); ?></h3>
                <p><?= htmlspecialchars($recipe['description']); ?></p>
                <div class="meta">
                    <span class="tag">Cuisine: <?= htmlspecialchars($recipe['cuisine']); ?></span>
                    <span class="tag">Difficulty: <?= htmlspecialchars($recipe['difficulty']); ?></span>
                    <span class="tag">Diet: <?= htmlspecialchars($recipe['diet']); ?></span>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
