<?php
require_once __DIR__ . '/includes/blog-data.php';

$requested_slug = isset($_GET['post'])
    ? trim((string)$_GET['post'])
    : (isset($_GET['slug']) ? trim((string)$_GET['slug']) : '');

$active_post = null;

if ($requested_slug !== '') {
    $search_pool = $blog_posts;
    if (!empty($_GET['preview'])) {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }
        if (!empty($_SESSION['ait_admin_logged_in'])) {
            $search_pool = $all_blog_posts;
        }
    }
    foreach ($search_pool as $post) {
        if ($post['slug'] === $requested_slug) {
            $active_post = $post;
            break;
        }
    }
}

if ($active_post === null) {
    if (!empty($blog_posts)) {
        $active_post = $blog_posts[0];
    } else {
        header('Location: blog');
        exit;
    }
}

$page_title = !empty($active_post['meta_title'])
    ? $active_post['meta_title']
    : ($active_post['title'] . ' | Arabinfotec Blog');
$page_description = !empty($active_post['meta_description'])
    ? $active_post['meta_description']
    : $active_post['excerpt'];
$body_data_page = 'blog';
$extra_head = '<link href="blog.css?v=1.3" rel="stylesheet"/>';

require_once __DIR__ . '/includes/header.php';

$latest_posts = [];
foreach ($blog_posts as $candidate) {
    if ($candidate['slug'] !== $active_post['slug']) {
        $latest_posts[] = $candidate;
    }
}
$latest_posts = array_slice($latest_posts, 0, 4);
$thumb_classes = ['thumb-one', 'thumb-two', 'thumb-three', 'thumb-four'];
?>

<div class="blog-details-wrap">
  <section class="page-hero-b" id="blog">
    <div class="container page-hero-inner">
      <div class="crumbs">
        <a href="./">Home</a>
        <span aria-hidden="true">&rsaquo;</span>
        <a href="blog">Blog</a>
        <span aria-hidden="true">&rsaquo;</span>
        <span><?php echo htmlspecialchars($active_post['category_label'], ENT_QUOTES, 'UTF-8'); ?></span>
      </div>
      <div class="mt-5">
        <span class="hero-kicker"><?php echo htmlspecialchars($active_post['category_label'], ENT_QUOTES, 'UTF-8'); ?></span>
        <h1><?php echo htmlspecialchars($active_post['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php if (!empty($active_post['excerpt'])): ?>
          <p class="hero-sub"><?php echo htmlspecialchars($active_post['excerpt'], ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <div class="post-meta">
          <span><span class="icon" aria-hidden="true">&#9638;</span> <?php echo htmlspecialchars($active_post['date'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      </div>
    </div>
  </section>

  <div class="main-wrap">
    <div class="container">
      <div class="row g-lg-5">
        <div class="col-lg-8">
          <article class="article-card">
            <div class="cover-art">
              <img
                src="<?php echo htmlspecialchars($active_post['image'], ENT_QUOTES, 'UTF-8'); ?>"
                alt="<?php echo htmlspecialchars($active_post['image_alt'], ENT_QUOTES, 'UTF-8'); ?>"
              />
            </div>

            <div class="article-body">
              <?php if (trim((string)($active_post['content'] ?? '')) !== ''): ?>
                <?php echo $active_post['content']; ?>
              <?php else: ?>
                <?php foreach ($active_post['sections'] as $section): ?>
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
                <?php endforeach; ?>
              <?php endif; ?>

              <div class="inline-cta">
                <div class="d-flex justify-content-between align-items-center gap-3">
                  <div>
                    <h3>Have a digital project in mind?</h3>
                    <p>Let&rsquo;s explore what the right digital approach could look like for your business.</p>
                  </div>
                  <a href="contact">Let&rsquo;s connect <span class="inline-cta-arrow" aria-hidden="true">&#8599;</span></a>
                </div>
              </div>
            </div>
          </article>
        </div>

        <aside class="col-lg-4">
          <div class="sidebar">
            <?php if (!empty($latest_posts)): ?>
            <section class="side-box">
              <div class="side-heading"><h3>Latest insights</h3><span></span></div>

              <?php foreach ($latest_posts as $idx => $item):
                $thumbClass = $thumb_classes[$idx % count($thumb_classes)];
              ?>
                <div class="blog-item">
                  <a class="blog-thumb <?php echo $thumbClass; ?>" href="blog-details?post=<?php echo urlencode($item['slug']); ?>">
                    <img
                      src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>"
                      alt="<?php echo htmlspecialchars($item['image_alt'], ENT_QUOTES, 'UTF-8'); ?>"
                      loading="lazy"
                    />
                  </a>
                  <div>
                    <div class="blog-date"><?php echo htmlspecialchars($item['date'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <a href="blog-details?post=<?php echo urlencode($item['slug']); ?>">
                      <h4><?php echo htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8'); ?></h4>
                    </a>
                  </div>
                </div>
              <?php endforeach; ?>

              <a class="view-all" href="blog">Explore all articles <span class="icon" aria-hidden="true">&#8599;</span></a>
            </section>
            <?php endif; ?>

            <section class="side-box">
              <div class="side-heading"><h3>About Arabinfotec</h3><span></span></div>
              <p class="small text-secondary mb-3 side-about-text">A digital and IT partner bringing design, development and digital marketing together to help businesses connect experiences and operations.</p>
              <div class="d-flex flex-wrap gap-2"><span class="tag">UAE</span><span class="tag">India</span><span class="tag">USA</span></div>
              <a class="view-all" href="./">Discover Arabinfotec <span class="icon" aria-hidden="true">&#8599;</span></a>
            </section>

            <section class="side-box">
              <div class="side-heading"><h3>Let&rsquo;s talk</h3><span></span></div>
              <p class="small text-secondary mb-3">Have a question or a project to discuss? Our team would be happy to hear from you.</p>
              <a class="d-flex align-items-center gap-2 fw-bold small mb-2" href="mailto:hello@arabinfotec.com"><span class="icon" aria-hidden="true">&#9993;</span> hello@arabinfotec.com</a>
              <a class="d-flex align-items-center gap-2 fw-bold small" href="https://wa.me/971543697999" target="_blank" rel="noopener"><span class="icon" aria-hidden="true">&#9673;</span> +971 54 369 7999</a>
            </section>
          </div>
        </aside>
      </div>
    </div>
  </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
