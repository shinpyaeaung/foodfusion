<section class="panel">
    <h1>Culinary Resources</h1>
    <p>Download guides, recipe cards, and tutorials to sharpen your technique.</p>
    <ul class="downloads">
        <?php foreach ($resources['culinary'] as $resource): ?>
            <li>
                <span><?= htmlspecialchars($resource['title']); ?></span>
                <a href="<?= base_url('assets/downloads/' . $resource['file']); ?>" download>Download</a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
