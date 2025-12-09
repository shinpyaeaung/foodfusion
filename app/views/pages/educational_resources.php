<section class="panel">
    <h1>Educational Resources</h1>
    <p>Learn how to cook sustainably with downloadable guides and infographics.</p>
    <ul class="downloads">
        <?php foreach ($resources['educational'] as $resource): ?>
            <li>
                <span><?= htmlspecialchars($resource['title']); ?></span>
                <a href="<?= base_url('assets/downloads/' . $resource['file']); ?>" download>Download</a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
