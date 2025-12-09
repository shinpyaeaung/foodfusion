<section class="panel">
    <div class="header-row">
        <h1>Community Cookbook</h1>
        <p>Share your signature dish and inspire the FoodFusion family.</p>
    </div>
    <form method="post" class="stacked">
        <input type="hidden" name="action" value="cookbook-create">
        <label>Your Name
            <input type="text" name="author_name" required>
        </label>
        <label>Recipe Title
            <input type="text" name="title" required>
        </label>
        <label>Story & Method
            <textarea name="content" rows="4" required></textarea>
        </label>
        <button type="submit">Share Recipe</button>
    </form>
    <div class="grid two">
        <?php foreach ($cookbookPosts as $post): ?>
            <article class="card">
                <h3><?= htmlspecialchars($post['title']); ?></h3>
                <p class="muted">by <?= htmlspecialchars($post['author_name']); ?> on <?= htmlspecialchars(date('M j, Y', strtotime($post['created_at']))); ?></p>
                <p><?= nl2br(htmlspecialchars($post['content'])); ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>
