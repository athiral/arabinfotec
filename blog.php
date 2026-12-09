<?php
require_once __DIR__ . '/includes/blog-data.php';

$requested_slug = isset($_GET['post']) ? trim((string)$_GET['post']) : '';
$active_post = null;

if ($requested_slug !== '') {
    foreach ($blog_posts as $post) {
        if ($post['slug'] === $requested_slug) {
            $active_post = $post;
            break;
        }
    }
}

if ($active_post !== null) {
    $page_title = $active_post['title'] . ' | Arabinfotec Blog';
    $page_description = $active_post['excerpt'];
} else {
    $page_title = 'Blog & Insights | Arabinfotec';
    $page_description = 'Practical articles and insights from Arabinfotec on website design, e-commerce, custom software, operations and digital marketing.';
}

$body_data_page = 'blog';
$extra_head = '<link href="blog.css?v=1.0" rel="stylesheet"/>';

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($active_post !== null): ?>
<?php
    $related_posts = [];
    foreach ($blog_posts as $candidate) {
        if ($candidate['slug'] !== $active_post['slug']) {
            $related_posts[] = $candidate;
        }
    }
    usort($related_posts, function ($a, $b) use ($active_post) {
        $a_same = ($a['category'] === $active_post['category']) ? 0 : 1;
        $b_same = ($b['category'] === $active_post['category']) ? 0 : 1;
        return $a_same <=> $b_same;
    });
    $related_posts = array_slice($related_posts, 0, 3);
?>
            <article>
                <header class="blog-article-hero wrap">
                    <a class="blog-back-link" href="blog">
                        <span aria-hidden="true">&larr;</span> Back to all articles
                    </a>
                    <div class="blog-meta-row">
                        <span class="blog-badge"><?php echo htmlspecialchars($active_post['category_label'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="blog-dot" aria-hidden="true"></span>
                        <span class="blog-meta-text"><?php echo htmlspecialchars($active_post['date'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="blog-dot" aria-hidden="true"></span>
                        <span class="blog-meta-text"><?php echo htmlspecialchars($active_post['read_time'], ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="blog-dot" aria-hidden="true"></span>
                        <span class="blog-meta-text"><?php echo htmlspecialchars($active_post['author'], ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                    <h1><?php echo htmlspecialchars($active_post['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
                    <p class="blog-article-lead"><?php echo htmlspecialchars($active_post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                </header>

                <div class="blog-article-cover wrap">
                    <img
                        src="<?php echo htmlspecialchars($active_post['image'], ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?php echo htmlspecialchars($active_post['image_alt'], ENT_QUOTES, 'UTF-8'); ?>"
                        width="1200"
                        height="750"
                    />
                </div>

                <div class="blog-article-content wrap">
                    <?php foreach ($active_post['sections'] as $section): ?>
                        <section>
                            <h2><?php echo htmlspecialchars($section['heading'], ENT_QUOTES, 'UTF-8'); ?></h2>
                            <?php if (!empty($section['paragraphs'])): ?>
                                <?php foreach ($section['paragraphs'] as $paragraph): ?>
                                    <p><?php echo htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8'); ?></p>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            <?php if (!empty($section['bullets'])): ?>
                                <ul>
                                    <?php foreach ($section['bullets'] as $bullet): ?>
                                        <li><?php echo htmlspecialchars($bullet, ENT_QUOTES, 'UTF-8'); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </section>
                    <?php endforeach; ?>
                </div>
            </article>

            <?php if (!empty($related_posts)): ?>
            <section class="blog-related">
                <div class="wrap">
                    <div class="blog-related-head">
                        <div>
                            <p class="eyebrow">CONTINUE READING</p>
                            <h2>More from <em>Arabinfotec.</em></h2>
                        </div>
                        <a class="text-link" href="blog">View all articles <span aria-hidden="true">&nearrow;</span></a>
                    </div>
                    <div class="blog-grid">
                        <?php foreach ($related_posts as $related): ?>
                            <a class="blog-card" href="blog?post=<?php echo urlencode($related['slug']); ?>">
                                <div class="blog-card-image">
                                    <img
                                        src="<?php echo htmlspecialchars($related['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                        alt="<?php echo htmlspecialchars($related['image_alt'], ENT_QUOTES, 'UTF-8'); ?>"
                                        loading="lazy"
                                        width="1200"
                                        height="750"
                                    />
                                </div>
                                <div class="blog-meta-row">
                                    <span class="blog-badge"><?php echo htmlspecialchars($related['category_label'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="blog-dot" aria-hidden="true"></span>
                                    <span class="blog-meta-text"><?php echo htmlspecialchars($related['read_time'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </div>
                                <h3><?php echo htmlspecialchars($related['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="blog-card-excerpt"><?php echo htmlspecialchars($related['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                                <div class="blog-card-footer">
                                    <span class="blog-meta-text"><?php echo htmlspecialchars($related['date'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <span class="blog-read-link">Read article <span aria-hidden="true">&nearrow;</span></span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <?php endif; ?>

            <section class="cta-band">
                <div class="wrap">
                    <p class="eyebrow">LET&rsquo;S BUILD SOMETHING</p>
                    <h2>Have a project in <em>mind?</em></h2>
                    <a class="button" href="contact?service=Let%E2%80%99s%20explore%20together">
                        Tell us about your project <span aria-hidden="true">&nearrow;</span>
                    </a>
                </div>
            </section>

<?php else: ?>
<?php
    $featured_post = null;
    foreach ($blog_posts as $post) {
        if (!empty($post['featured'])) {
            $featured_post = $post;
            break;
        }
    }
    $total_posts = count($blog_posts);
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
                    href="blog?post=<?php echo urlencode($featured_post['slug']); ?>"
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
                            <span class="blog-dot" aria-hidden="true"></span>
                            <span class="blog-meta-text"><?php echo htmlspecialchars($featured_post['read_time'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <h2><?php echo htmlspecialchars($featured_post['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                        <p><?php echo htmlspecialchars($featured_post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <span class="blog-read-link">Read featured article <span aria-hidden="true">&nearrow;</span></span>
                    </div>
                </a>
            </section>
            <?php endif; ?>

            <section class="blog-list-section wrap">
                <div class="blog-toolbar">
                    <div class="filters" role="group" aria-label="Filter articles by category">
                        <button type="button" class="active" data-blog-filter="all" aria-pressed="true">All articles</button>
                        <?php foreach ($blog_categories as $cat_key => $cat_name): ?>
                            <button type="button" data-blog-filter="<?php echo htmlspecialchars($cat_key, ENT_QUOTES, 'UTF-8'); ?>" aria-pressed="false">
                                <?php echo htmlspecialchars($cat_name, ENT_QUOTES, 'UTF-8'); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="blog-search">
                        <label class="sr-only" for="blog-search">Search articles</label>
                        <input id="blog-search" type="search" placeholder="Search articles..." autocomplete="off" />
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                </div>

                <p id="blog-count" class="result-count" role="status"><?php echo $total_posts; ?> articles</p>

                <div class="blog-grid" id="blog-grid">
                    <?php foreach ($blog_posts as $post):
                        $is_featured = !empty($post['featured']);
                        $search_blob = strtolower($post['title'] . ' ' . $post['excerpt'] . ' ' . $post['category_label'] . ' ' . $post['author']);
                    ?>
                        <a
                            class="blog-card"
                            data-blog-category="<?php echo htmlspecialchars($post['category'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-blog-featured="<?php echo $is_featured ? 'true' : 'false'; ?>"
                            data-blog-search="<?php echo htmlspecialchars($search_blob, ENT_QUOTES, 'UTF-8'); ?>"
                            href="blog?post=<?php echo urlencode($post['slug']); ?>"
                            <?php echo $is_featured ? 'hidden' : ''; ?>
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
                                <span class="blog-dot" aria-hidden="true"></span>
                                <span class="blog-meta-text"><?php echo htmlspecialchars($post['read_time'], ENT_QUOTES, 'UTF-8'); ?></span>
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

                <div class="blog-empty" id="blog-empty" hidden>
                    <h3>No matching articles found</h3>
                    <p>Try a different keyword or reset the category filter to view all articles.</p>
                    <button type="button" class="button" id="blog-reset-btn">
                        Show all articles <span aria-hidden="true">&nearrow;</span>
                    </button>
                </div>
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
<?php endif; ?>

<?php
if ($active_post === null) {
    $extra_scripts = <<<'HTML'
<script>
(function () {
  var filterBtns = document.querySelectorAll('[data-blog-filter]');
  var cards = document.querySelectorAll('.blog-card[data-blog-category]');
  var featuredCard = document.getElementById('blog-featured-card');
  var searchInput = document.getElementById('blog-search');
  var countEl = document.getElementById('blog-count');
  var emptyEl = document.getElementById('blog-empty');
  var resetBtn = document.getElementById('blog-reset-btn');

  if (!cards.length) return;

  var activeFilter = 'all';
  var searchTerm = '';

  function updateBlogList() {
    var defaultView = activeFilter === 'all' && searchTerm === '';
    if (featuredCard) {
      featuredCard.hidden = !defaultView;
    }

    var visibleInGrid = 0;
    cards.forEach(function (card) {
      var cat = card.getAttribute('data-blog-category') || '';
      var isFeatured = card.getAttribute('data-blog-featured') === 'true';
      var haystack = card.getAttribute('data-blog-search') || '';

      var matchesCat = activeFilter === 'all' || cat === activeFilter;
      var matchesSearch = searchTerm === '' || haystack.indexOf(searchTerm) !== -1;

      var shouldShow = defaultView ? !isFeatured : (matchesCat && matchesSearch);
      card.hidden = !shouldShow;
      if (shouldShow) visibleInGrid++;
    });

    var totalVisible = visibleInGrid + (defaultView && featuredCard ? 1 : 0);

    if (countEl) {
      countEl.textContent = totalVisible + (totalVisible === 1 ? ' article' : ' articles');
    }
    if (emptyEl) {
      emptyEl.hidden = totalVisible > 0;
    }
  }

  filterBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      activeFilter = btn.getAttribute('data-blog-filter') || 'all';
      filterBtns.forEach(function (other) {
        var active = other === btn;
        other.classList.toggle('active', active);
        other.setAttribute('aria-pressed', String(active));
      });
      updateBlogList();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', function () {
      searchTerm = searchInput.value.trim().toLowerCase();
      updateBlogList();
    });
  }

  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      activeFilter = 'all';
      searchTerm = '';
      if (searchInput) searchInput.value = '';
      filterBtns.forEach(function (btn) {
        var isAll = btn.getAttribute('data-blog-filter') === 'all';
        btn.classList.toggle('active', isAll);
        btn.setAttribute('aria-pressed', String(isAll));
      });
      updateBlogList();
    });
  }
})();
</script>
HTML;
}

require_once __DIR__ . '/includes/footer.php';
?>
