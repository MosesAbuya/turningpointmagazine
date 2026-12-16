<?php 
$count = 0;
foreach ($featured_articles as $article): 
    $count++;
    $bg_img = (defined('BASE_URL') ? BASE_URL : '/turningpoint/') . "admin/" . htmlspecialchars($article['top_image']);
    $article_url = (defined('BASE_URL') ? BASE_URL : '/turningpoint/') . "article/" . generate_slug($article['title']) . "?id=" . $article['id'];
    
    // Make the first item larger
    if ($count === 1) {
        $grid_class = 'tp-masonry-large';
        $grid_style = 'grid-column: span 2; grid-row: span 2;';
    } else {
        $grid_class = 'tp-masonry-small';
        $grid_style = '';
    }
?>
<a href="<?= $article_url ?>" class="tp-masonry-item <?= $grid_class ?>" style="<?= $grid_style ?> display: block; position: relative; border-radius: 22px; overflow: hidden; text-decoration: none; border: 1px solid rgba(255,255,255,0.45); box-shadow: 0 14px 32px rgba(27,59,111,0.1);">
    <div class="tp-masonry-bg" style="position: absolute; top:0; left:0; width:100%; height:100%; background-image: url('<?= $bg_img ?>'); background-size: cover; background-position: center; transition: transform 0.45s ease;"></div>
    <div class="tp-masonry-overlay" style="position: absolute; top:0; left:0; width:100%; height:100%; background: linear-gradient(to top, rgba(18,40,76,0.9) 0%, rgba(18,40,76,0.28) 52%, rgba(18,40,76,0) 100%); transition: background 0.3s ease;"></div>
    <span aria-hidden="true" style="position: absolute; top: 14px; right: 14px; width: 34px; height: 34px; border-radius: 50%; background: rgba(250,246,239,0.92); color: #1B3B6F; display: grid; place-items: center; font-size: 0.72rem; box-shadow: 0 6px 14px rgba(18,40,76,0.2);">
        <i class="fas fa-arrow-up" style="transform: rotate(45deg);"></i>
    </span>
    
    <div class="tp-masonry-content" style="position: absolute; bottom: 0; left: 0; width: 100%; padding: 20px; box-sizing: border-box;">
        <span class="tp-masonry-badge" style="display: inline-block; background-color: #E5A93B; color: #1B3B6F; padding: 4px 12px; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; border-radius: 999px; margin-bottom: 10px; letter-spacing: 0.8px;">
            <?= htmlspecialchars($article['edition_name']) ?>
        </span>
        <h3 class="tp-masonry-title" style="color: #FAF6EF; margin: 0 0 5px 0; font-family: 'Playfair Display', serif; <?= ($count === 1) ? 'font-size: 2rem;' : 'font-size: 1.3rem;' ?> line-height: 1.2; text-shadow: 0 2px 8px rgba(0,0,0,0.45);">
            <?= htmlspecialchars($article['title']) ?>
        </h3>
        <?php if (!empty($article['writer'])): ?>
        <p class="tp-masonry-writer" style="color: rgba(250,246,239,0.82); margin: 0; font-size: 0.85rem; font-family: 'Plus Jakarta Sans', sans-serif;">
            By <?= htmlspecialchars($article['writer']) ?>
        </p>
        <?php endif; ?>
    </div>
</a>
<?php endforeach; ?>
