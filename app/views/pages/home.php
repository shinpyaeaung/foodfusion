<section class="hero">
    <div>
        <h1>Cook boldly. Share generously. Learn together.</h1>
        <p>FoodFusion is where home cooks gather to swap recipes, level up their skills, and celebrate the stories behind every dish.</p>
        <button data-open-modal="join-modal" class="primary">Join Us</button>
    </div>
    <div class="card">
        <h3>Upcoming Events</h3>
        <div class="carousel" id="events-carousel">
            <?php foreach ($events as $event): ?>
                <article class="slide">
                    <h4><?= htmlspecialchars($event['title']); ?></h4>
                    <p><?= htmlspecialchars($event['date']); ?> • <?= htmlspecialchars($event['location']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="grid two">
    <div class="panel">
        <h2>Featured Recipes</h2>
        <ul class="recipes">
            <?php foreach ($featuredRecipes as $recipe): ?>
                <li>
                    <h3><?= htmlspecialchars($recipe['title']); ?></h3>
                    <p><?= htmlspecialchars($recipe['description']); ?></p>
                    <span class="tag"><?= htmlspecialchars($recipe['cuisine']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="panel">
        <h2>News Feed</h2>
        <ul class="news">
            <?php foreach ($newsFeed as $news): ?>
                <li>
                    <h3><?= htmlspecialchars($news['title']); ?></h3>
                    <p><?= htmlspecialchars($news['snippet']); ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<section class="panel">
    <h2>Returning member? Log in</h2>
    <form method="post" class="stacked">
        <input type="hidden" name="action" value="login">
        <label>Email
            <input type="email" name="email" required>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <button type="submit">Login</button>
    </form>
</section>
