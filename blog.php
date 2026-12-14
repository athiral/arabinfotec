<?php
require_once __DIR__ . '/includes/blog-data.php';

// Redirect legacy ?post= URLs cleanly to blog-details.php
if (!empty($_GET['post'])) {
    $target = 'blog-details?post=' . urlencode(trim((string)$_GET['post']));
    if (!empty($_GET['preview'])) {
        $target .= '&preview=1';
    }
    header('Location: ' . $target, true, 301);
    exit;
}

$page_title = 'Blog & Insights | Arabinfotec';
$page_description = 'Practical articles and insights from Arabinfotec on website design, e-commerce, custom software, operations and digital marketing.';
$body_data_page = 'blog';
$extra_head = '<link href="blog.css?v=1.3" rel="stylesheet"/>';

require_once __DIR__ . '/includes/header.php';

$per_page = 25;
$total_posts = count($blog_posts);
$total_pages = max(1, (int)ceil($total_posts / $per_page));
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) {
    $current_page = 1;
}
if ($current_page > $total_pages) {
    $current_page = $total_pages;
}

$offset = ($current_page - 1) * $per_page;
$paged_posts = array_slice($blog_posts, $offset, $per_page);

$featured_post = null;
if ($current_page === 1) {
    foreach ($paged_posts as $post) {
        if (!empty($post['featured'])) {
            $featured_post = $post;
            break;
        }
    }
}
?>
            <section class="editorial-hero wrap">
                <p class="eyebrow">INSIGHTS &amp; PERSPECTIVES</p>
                <h1>Ideas built from<br /><em>real-world work.</em></h1>
                <p>
                    Practical notes on website design, e-commerce, business software, operations and digital marketing
                    from our team in Dubai.
                </p>
            </section>

            <?php if ($featured_post !== null): ?>
            <section class="blog-featured-wrap wrap" aria-label="Featured article">
                <a
                    class="blog-featured-card"
                    id="blog-featured-card"
                    href="blog-details?post=<?php echo urlencode($featured_post['slug']); ?>"
                >
                    <div class="blog-featured-media">
                        <img
                            src="<?php echo htmlspecialchars($featured_post['image'], ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo htmlspecialchars($featured_post['image_alt'], ENT_QUOTES, 'UTF-8'); ?>"
                            width="1200"
                            height="750"
                        />
                    </div>
                    <div class="blog-featured-body">
                        <div class="blog-meta-row">
                            <span class="blog-badge">FEATURED &middot; <?php echo htmlspecialchars($featured_post['category_label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <span class="blog-dot" aria-hidden="true"></span>
                            <span class="blog-meta-text"><?php echo htmlspecialchars($featured_post['date'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <h2><?php echo htmlspecialchars($featured_post['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                        <p><?php echo htmlspecialchars($featured_post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <span class="blog-read-link">Read featured article <span aria-hidden="true">&nearrow;</span></span>
                    </div>
                </a>
            </section>
            <?php endif; ?>

            <section class="blog-list-section wrap">
                <p id="blog-count" class="result-count" role="status">
                    <?php
                    if ($total_pages > 1) {
                        $start_num = $offset + 1;
                        $end_num = min($offset + count($paged_posts), $total_posts);
                        echo 'Showing ' . $start_num . '&ndash;' . $end_num . ' of ' . $total_posts . ' articles';
                    } else {
                        echo $total_posts . ($total_posts === 1 ? ' article' : ' articles');
                    }
                    ?>
                </p>

                <div class="blog-grid" id="blog-grid">
                    <?php foreach ($paged_posts as $post):
                        if ($featured_post !== null && $post['slug'] === $featured_post['slug']) {
                            continue;
                        }
                    ?>
                        <a
                            class="blog-card"
                            href="blog-details?post=<?php echo urlencode($post['slug']); ?>"
                        >
                            <div class="blog-card-image">
                                <img
                                    src="<?php echo htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="<?php echo htmlspecialchars($post['image_alt'], ENT_QUOTES, 'UTF-8'); ?>"
                                    loading="lazy"
                                    width="1200"
                                    height="750"
                                />
                            </div>
                            <div class="blog-meta-row">
                                <span class="blog-badge"><?php echo htmlspecialchars($post['category_label'], ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <h3><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p class="blog-card-excerpt"><?php echo htmlspecialchars($post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <div class="blog-card-footer">
                                <span class="blog-meta-text"><?php echo htmlspecialchars($post['date'], ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="blog-read-link">Read article <span aria-hidden="true">&nearrow;</span></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php if ($total_pages > 1): ?>
                <nav class="blog-pagination" aria-label="Blog pagination">
                    <?php if ($current_page > 1): ?>
                        <a class="blog-page-btn" href="blog<?php echo ($current_page - 1) > 1 ? '?page=' . ($current_page - 1) : ''; ?>">&laquo; Previous</a>
                    <?php else: ?>
                        <span class="blog-page-btn is-disabled" aria-disabled="true">&laquo; Previous</span>
                    <?php endif; ?>

                    <div class="blog-page-numbers">
                        <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                            <?php if ($p === $current_page): ?>
                                <span class="blog-page-num is-active" aria-current="page"><?php echo $p; ?></span>
                            <?php else: ?>
                                <a class="blog-page-num" href="blog<?php echo $p > 1 ? '?page=' . $p : ''; ?>"><?php echo $p; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>

                    <?php if ($current_page < $total_pages): ?>
                        <a class="blog-page-btn" href="blog?page=<?php echo $current_page + 1; ?>">Next &raquo;</a>
                    <?php else: ?>
                        <span class="blog-page-btn is-disabled" aria-disabled="true">Next &raquo;</span>
                    <?php endif; ?>
                </nav>
                <?php endif; ?>
            </section>

            <section class="cta-band">
                <div class="wrap">
                    <p class="eyebrow">LET&rsquo;S BUILD SOMETHING</p>
                    <h2>Have a project in <em>mind?</em></h2>
                    <a class="button" href="contact?service=Let%E2%80%99s%20explore%20together">
                        Tell us about your project <span aria-hidden="true">&nearrow;</span>
                    </a>
                </div>
            </section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
