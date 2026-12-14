<?php
require_once __DIR__ . '/auth.php';
ait_admin_require_login();

require_once __DIR__ . '/../includes/blog-data.php';

$adminBase = ait_admin_base_path();
$siteBase = ait_site_base_path();
$csrfToken = ait_admin_csrf_token();

$posts = ait_get_all_blog_posts();

$flashMessage = $_SESSION['ait_admin_flash'] ?? '';
$flashType = $_SESSION['ait_admin_flash_type'] ?? 'success';
unset($_SESSION['ait_admin_flash'], $_SESSION['ait_admin_flash_type']);

/**
 * Handle POST actions: save (create/update) or delete.
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedCsrf = (string)($_POST['csrf_token'] ?? '');
    if (!ait_admin_verify_csrf($submittedCsrf)) {
        $_SESSION['ait_admin_flash'] = 'Security token mismatch. Please try again.';
        $_SESSION['ait_admin_flash_type'] = 'error';
        header('Location: ' . $adminBase . '/blogs');
        exit;
    }

    $postAction = (string)($_POST['form_action'] ?? '');

    if ($postAction === 'delete') {
        $targetSlug = trim((string)($_POST['slug'] ?? ''));
        if ($targetSlug !== '' && ait_delete_blog_post($targetSlug)) {
            $_SESSION['ait_admin_flash'] = 'Blog post deleted successfully.';
            $_SESSION['ait_admin_flash_type'] = 'success';
        } else {
            $_SESSION['ait_admin_flash'] = 'Could not delete blog post.';
            $_SESSION['ait_admin_flash_type'] = 'error';
        }
        header('Location: ' . $adminBase . '/blogs');
        exit;
    }

    if ($postAction === 'save') {
        $originalSlug    = trim((string)($_POST['original_slug'] ?? ''));
        $title           = trim((string)($_POST['title'] ?? ''));
        $slugInput       = trim((string)($_POST['slug'] ?? ''));
        $excerpt         = trim((string)($_POST['excerpt'] ?? ''));
        $content         = trim((string)($_POST['content'] ?? ''));
        $metaTitle       = trim((string)($_POST['meta_title'] ?? ''));
        $metaDescription = trim((string)($_POST['meta_description'] ?? ''));
        $status          = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';
        $dateInput       = trim((string)($_POST['date'] ?? ''));
        $author          = trim((string)($_POST['author'] ?? 'Admin'));
        $imagePath       = trim((string)($_POST['image'] ?? 'assets/hero.webp'));
        $imageRemoved    = !empty($_POST['image_removed']);

        // Preserve existing category/featured/image_alt if editing
        $existingPost = null;
        if ($originalSlug !== '') {
            foreach ($posts as $p) {
                if ($p['slug'] === $originalSlug) {
                    $existingPost = $p;
                    break;
                }
            }
        }

        $category = $existingPost ? $existingPost['category'] : 'web-design';
        if (!isset($blog_categories[$category])) {
            $category = 'web-design';
        }
        $featured = $existingPost ? !empty($existingPost['featured']) : false;

        if ($title === '') {
            $_SESSION['ait_admin_flash'] = 'Title is required.';
            $_SESSION['ait_admin_flash_type'] = 'error';
            $backUrl = $originalSlug !== ''
                ? $adminBase . '/blogs?action=edit&slug=' . urlencode($originalSlug)
                : $adminBase . '/blogs?action=new';
            header('Location: ' . $backUrl);
            exit;
        }

        $slug = ait_slugify($slugInput !== '' ? $slugInput : $title);

        // Ensure slug uniqueness against all posts (including soft-deleted rows in DB)
        $existingSlugs = array_map(fn($p) => $p['slug'], array_filter($posts, fn($p) => $p['slug'] !== $originalSlug));
        $baseSlug = $slug;
        $suffix = 2;
        while (in_array($slug, $existingSlugs, true) || ait_slug_exists($slug, $originalSlug)) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        if ($imageRemoved) {
            $imagePath = 'assets/hero.webp';
        }

        // Handle optional cover image upload
        if (!empty($_FILES['image_file']['name']) && isset($_FILES['image_file']['error']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['image_file']['tmp_name'];
            $origName = (string)$_FILES['image_file']['name'];
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            if (in_array($ext, $allowedExts, true)) {
                $uploadDir = __DIR__ . '/../assets/blog';
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0755, true);
                }
                $newFileName = $slug . '-' . time() . '.' . $ext;
                $destPath = $uploadDir . '/' . $newFileName;
                if (@move_uploaded_file($tmpName, $destPath)) {
                    $imagePath = 'assets/blog/' . $newFileName;
                }
            }
        }

        if ($imagePath === '') {
            $imagePath = 'assets/hero.webp';
        }

        // Format date cleanly (e.g. 2026-11-26 -> November 26, 2026)
        $formattedDate = date('F d, Y');
        if ($dateInput !== '') {
            $ts = strtotime($dateInput);
            $formattedDate = $ts !== false ? date('F d, Y', $ts) : $dateInput;
        }

        // Estimate read time from Main Content
        $wordCount = str_word_count(strip_tags($content));
        $readMinutes = max(1, (int)ceil($wordCount / 200));
        $readTime = $readMinutes . ' min read';

        $newRecord = [
            'slug'             => $slug,
            'title'            => $title,
            'category'         => $category,
            'category_label'   => strtoupper($blog_categories[$category]),
            'date'             => $formattedDate,
            'read_time'        => $readTime,
            'author'           => $author !== '' ? $author : 'Admin',
            'image'            => $imagePath,
            'image_alt'        => $title,
            'excerpt'          => $excerpt,
            'content'          => $content,
            'meta_title'       => $metaTitle,
            'meta_description' => $metaDescription,
            'featured'         => $featured,
            'status'           => $status,
            'sections'         => $existingPost['sections'] ?? [],
        ];

        $isUpdating = ($originalSlug !== '' && $existingPost !== null);

        if (ait_upsert_blog_post($newRecord, $originalSlug)) {
            $_SESSION['ait_admin_flash'] = $isUpdating ? 'Blog post updated successfully.' : 'New blog post published successfully.';
            $_SESSION['ait_admin_flash_type'] = 'success';
        } else {
            $_SESSION['ait_admin_flash'] = 'Failed to save blog post to database.';
            $_SESSION['ait_admin_flash_type'] = 'error';
        }

        header('Location: ' . $adminBase . '/blogs');
        exit;
    }
}

$action = (string)($_GET['action'] ?? 'list');
$editPost = null;

if ($action === 'edit') {
    $editSlug = trim((string)($_GET['slug'] ?? ''));
    foreach ($posts as $p) {
        if ($p['slug'] === $editSlug) {
            $editPost = $p;
            break;
        }
    }
    if ($editPost === null) {
        $action = 'list';
    }
}

$totalPosts     = count($posts);
$publishedCount = count(array_filter($posts, fn($p) => ($p['status'] ?? 'published') === 'published'));
$draftCount     = $totalPosts - $publishedCount;

$adminPerPage = 25;
$adminTotalPages = max(1, (int)ceil($totalPosts / $adminPerPage));
$adminPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($adminPage < 1) {
    $adminPage = 1;
}
if ($adminPage > $adminTotalPages) {
    $adminPage = $adminTotalPages;
}
$adminOffset = ($adminPage - 1) * $adminPerPage;
$pagedAdminPosts = array_slice($posts, $adminOffset, $adminPerPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <meta name="robots" content="noindex, nofollow"/>
  <title><?php echo $action === 'new' ? 'Add New Post' : ($action === 'edit' ? 'Edit Post' : 'Manage Blog Posts'); ?> | Arabinfotec Admin</title>
  <link rel="icon" type="image/svg+xml" href="<?php echo htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8'); ?>favicon.svg"/>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8'); ?>fonts.css"/>
  <link rel="stylesheet" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/admin.css?v=1.7"/>
  <?php if ($action === 'new' || $action === 'edit'): ?>
    <link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet"/>
  <?php endif; ?>
</head>
<body class="admin-body">
  <div class="admin-shell">
    <!-- Left Sidebar -->
    <aside class="admin-sidebar">
      <div class="admin-sidebar-brand">
        <a href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs">
          <img src="<?php echo htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8'); ?>assets/logo.png" alt="Arabinfotec"/>
        </a>
      </div>

      <a class="admin-nav-link is-active" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
          <line x1="16" y1="13" x2="8" y2="13"/>
          <line x1="16" y1="17" x2="8" y2="17"/>
        </svg>
        <span>Manage Blogs</span>
      </a>

      <a class="admin-nav-link" href="<?php echo htmlspecialchars($siteBase, ENT_QUOTES, 'UTF-8'); ?>blog" target="_blank" rel="noopener">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
          <polyline points="15 3 21 3 21 9"/>
          <line x1="10" y1="14" x2="21" y2="3"/>
        </svg>
        <span>View Website</span>
      </a>

      <a class="admin-nav-link is-outlined" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/logout">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        <span>Logout</span>
      </a>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
      <?php if ($flashMessage !== ''): ?>
        <div class="admin-flash <?php echo $flashType === 'error' ? 'is-error' : 'is-success'; ?>" role="status">
          <span><?php echo htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      <?php endif; ?>

      <?php if ($action === 'new' || $action === 'edit'):
        $isEdit = ($action === 'edit' && $editPost !== null);
        $formPost = $isEdit ? $editPost : [
            'slug'             => '',
            'title'            => '',
            'category'         => 'web-design',
            'status'           => 'published',
            'date'             => date('F d, Y'),
            'author'           => 'Admin',
            'image'            => 'assets/hero.webp',
            'excerpt'          => '',
            'content'          => '',
            'meta_title'       => '',
            'meta_description' => '',
            'sections'         => [],
        ];

        $editorContent = trim((string)($formPost['content'] ?? ''));
        if ($editorContent === '' && !empty($formPost['sections'])) {
            $editorContent = ait_sections_to_html($formPost['sections']);
        }

        $dateTs = strtotime((string)($formPost['date'] ?? ''));
        $dateInputValue = $dateTs !== false ? date('Y-m-d', $dateTs) : date('Y-m-d');

        $previewSrc = $formPost['image'];
        if (!preg_match('#^https?://#i', $previewSrc)) {
            $previewSrc = $siteBase . ltrim($previewSrc, '/');
        }
      ?>
        <!-- Inner Dashboard: Add / Edit Form (3-Card Layout) -->
        <div class="admin-header-card">
          <div class="admin-header-left">
            <div class="admin-header-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9"/>
                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
              </svg>
            </div>
            <div>
              <h1><?php echo $isEdit ? 'Edit Blog Post' : 'Add New Blog Post'; ?></h1>
              <p><?php echo $isEdit ? 'Update and modify your existing publication.' : 'Create and publish a new blog publication.'; ?></p>
            </div>
          </div>
          <a class="admin-btn-primary" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs">&larr; Back to Blogs</a>
        </div>

        <form id="blog-editor-form" method="POST" action="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>"/>
          <input type="hidden" name="form_action" value="save"/>
          <input type="hidden" name="original_slug" value="<?php echo htmlspecialchars($formPost['slug'], ENT_QUOTES, 'UTF-8'); ?>"/>
          <input type="hidden" name="image" id="post-image" value="<?php echo htmlspecialchars($formPost['image'], ENT_QUOTES, 'UTF-8'); ?>"/>
          <input type="hidden" name="image_removed" id="post-image-removed" value="0"/>

          <div class="admin-editor-layout">
            <!-- Card 1: Post Details -->
            <div class="admin-editor-card">
              <div class="admin-step-head">
                <span class="admin-step-badge">1</span>
                <div>
                  <h2>Post Details</h2>
                  <p><?php echo $isEdit ? 'Update the basic information about your blog post.' : 'Enter the basic information about your blog post.'; ?></p>
                </div>
              </div>

              <div class="admin-form-stack">
                <div class="admin-form-group">
                  <label for="post-title">Title <span class="req">*</span></label>
                  <input type="text" id="post-title" name="title" value="<?php echo htmlspecialchars($formPost['title'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Enter blog post title" required/>
                  <span class="admin-field-error" id="error-post-title"></span>
                </div>

                <div class="admin-form-group">
                  <label for="post-slug">URL Slug <span class="req">*</span></label>
                  <input type="text" id="post-slug" name="slug" value="<?php echo htmlspecialchars($formPost['slug'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="auto-generated-from-title" required/>
                  <span class="admin-field-hint">&#9432; Must be unique and URL-friendly (auto-generated from title).</span>
                  <span class="admin-field-error" id="error-post-slug"></span>
                </div>

                <div class="admin-form-group">
                  <label for="post-excerpt">Excerpt (Short Description)</label>
                  <textarea id="post-excerpt" name="excerpt" rows="3" placeholder="Brief summary shown on the blog listing..."><?php echo htmlspecialchars($formPost['excerpt'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="admin-form-group">
                  <label>Main Content <span class="req">*</span></label>
                  <div class="admin-quill-wrap">
                    <div id="quill-editor"><?php echo $editorContent; ?></div>
                  </div>
                  <textarea name="content" id="post-content" style="display:none;"><?php echo htmlspecialchars($editorContent, ENT_QUOTES, 'UTF-8'); ?></textarea>
                  <span class="admin-field-error" id="error-post-content"></span>
                </div>
              </div>
            </div>

            <!-- Right Column: Card 2 (SEO Settings) + Card 3 (Publishing Settings) -->
            <div class="admin-editor-sidebar">
              <!-- Card 2: SEO Settings -->
              <div class="admin-editor-card">
                <div class="admin-step-head">
                  <span class="admin-step-badge">2</span>
                  <div>
                    <h2>SEO Settings</h2>
                    <p>Optimize how your post appears in search engines.</p>
                  </div>
                </div>

                <div class="admin-form-stack">
                  <div class="admin-form-group">
                    <label for="post-meta-title">Meta Title</label>
                    <input type="text" id="post-meta-title" name="meta_title" value="<?php echo htmlspecialchars($formPost['meta_title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="SEO page title"/>
                    <span class="admin-field-hint">&#9432; Leave blank to use the main post title.</span>
                  </div>

                  <div class="admin-form-group">
                    <label for="post-meta-description">Meta Description</label>
                    <textarea id="post-meta-description" name="meta_description" rows="3" placeholder="SEO meta description..."><?php echo htmlspecialchars($formPost['meta_description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <span class="admin-field-hint">&#9432; Leave blank to use the excerpt.</span>
                  </div>
                </div>
              </div>

              <!-- Card 3: Publishing Settings -->
              <div class="admin-editor-card">
                <div class="admin-step-head">
                  <span class="admin-step-badge">3</span>
                  <div>
                    <h2>Publishing Settings</h2>
                    <p>Manage the visibility and related options.</p>
                  </div>
                </div>

                <div class="admin-form-stack">
                  <div class="admin-form-group">
                    <label for="post-status">Status</label>
                    <select id="post-status" name="status">
                      <option value="published"<?php echo (($formPost['status'] ?? 'published') === 'published') ? ' selected' : ''; ?>>Published</option>
                      <option value="draft"<?php echo (($formPost['status'] ?? 'published') === 'draft') ? ' selected' : ''; ?>>Draft</option>
                    </select>
                  </div>

                  <div class="admin-form-group">
                    <label for="post-date">Publish Date</label>
                    <input type="date" id="post-date" name="date" value="<?php echo htmlspecialchars($dateInputValue, ENT_QUOTES, 'UTF-8'); ?>"/>
                    <span class="admin-field-hint">&#9432; Set a date for scheduling blog</span>
                  </div>

                  <div class="admin-form-group">
                    <label for="post-author">Author</label>
                    <div class="admin-author-input">
                      <span class="admin-author-icon" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                          <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
                        </svg>
                      </span>
                      <input type="text" id="post-author" name="author" value="<?php echo htmlspecialchars($formPost['author'], ENT_QUOTES, 'UTF-8'); ?>" placeholder="Admin"/>
                    </div>
                  </div>

                  <div class="admin-form-group">
                    <label>Featured Image</label>
                    <div class="admin-featured-img-box" id="featured-img-box">
                      <img id="cover-preview" src="<?php echo htmlspecialchars($previewSrc, ENT_QUOTES, 'UTF-8'); ?>" alt="Featured image preview"/>
                      <button type="button" class="admin-featured-img-remove" id="remove-cover-btn" title="Remove image" aria-label="Remove image">&times;</button>
                    </div>
                    <input type="file" id="post-image-file" name="image_file" accept="image/png,image/jpeg,image/webp,image/gif" class="admin-file-input"/>
                    <span class="admin-field-hint">&#9432; Leave blank to keep the current image.</span>
                  </div>
                </div>

                <div class="admin-form-footer">
                  <a class="admin-btn-secondary" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs">Cancel</a>
                  <button type="submit" class="admin-btn-primary">
                    <span><?php echo $isEdit ? 'Update Post' : 'Publish Post'; ?></span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </form>

      <?php else: ?>
        <!-- Main Dashboard: Manage Blog Posts -->
        <div class="admin-header-card">
          <div class="admin-header-left">
            <div class="admin-header-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
              </svg>
            </div>
            <div>
              <h1>Manage Blog Posts</h1>
              <p>Create, edit, and manage all your blog publications seamlessly.</p>
            </div>
          </div>
          <a class="admin-btn-primary" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs?action=new">
            <span>+ Add New Post</span>
          </a>
        </div>

        <!-- Stats Cards -->
        <div class="admin-stats-grid">
          <div class="admin-stat-card is-total">
            <div class="admin-stat-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
              </svg>
            </div>
            <div>
              <div class="admin-stat-label">Total Posts</div>
              <div class="admin-stat-value"><?php echo $totalPosts; ?></div>
            </div>
          </div>

          <div class="admin-stat-card is-published">
            <div class="admin-stat-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
              </svg>
            </div>
            <div>
              <div class="admin-stat-label">Published</div>
              <div class="admin-stat-value"><?php echo $publishedCount; ?></div>
            </div>
          </div>

          <div class="admin-stat-card is-drafts">
            <div class="admin-stat-icon">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
              </svg>
            </div>
            <div>
              <div class="admin-stat-label">Drafts</div>
              <div class="admin-stat-value"><?php echo $draftCount; ?></div>
            </div>
          </div>
        </div>

        <!-- Posts Table -->
        <div class="admin-table-card">
          <div class="admin-table-wrap">
            <table class="admin-table">
              <thead>
                <tr>
                  <th style="width:84px;">Image</th>
                  <th>Title</th>
                  <th style="width:130px;">Status</th>
                  <th style="width:160px;">Date</th>
                  <th style="width:140px; text-align:right;">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($posts)): ?>
                  <tr>
                    <td colspan="5" style="text-align:center; padding:42px 20px; color:#64748b;">
                      No blog posts yet. Click <strong>+ Add New Post</strong> to create your first article.
                    </td>
                  </tr>
                <?php else: ?>
                  <?php foreach ($pagedAdminPosts as $post):
                    $imgSrc = $post['image'];
                    if (!preg_match('#^https?://#i', $imgSrc)) {
                        $imgSrc = $siteBase . ltrim($imgSrc, '/');
                    }
                    $isPublished = ($post['status'] ?? 'published') === 'published';
                    $viewHref = $siteBase . 'blog-details?post=' . urlencode($post['slug']) . ($isPublished ? '' : '&preview=1');
                  ?>
                    <tr>
                      <td>
                        <img class="admin-thumb" src="<?php echo htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($post['image_alt'], ENT_QUOTES, 'UTF-8'); ?>"/>
                      </td>
                      <td>
                        <div class="admin-post-title"><?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?></div>
                        <div class="admin-post-slug"><?php echo htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8'); ?></div>
                      </td>
                      <td>
                        <span class="admin-status-pill <?php echo $isPublished ? 'is-published' : 'is-draft'; ?>">
                          <?php echo $isPublished ? 'Published' : 'Draft'; ?>
                        </span>
                      </td>
                      <td class="admin-date-cell"><?php echo htmlspecialchars($post['date'], ENT_QUOTES, 'UTF-8'); ?></td>
                      <td>
                        <div class="admin-actions">
                          <a class="admin-icon-btn is-view" href="<?php echo htmlspecialchars($viewHref, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener" title="View Post" aria-label="View Post">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                              <circle cx="12" cy="12" r="3"/>
                            </svg>
                          </a>
                          <a class="admin-icon-btn is-edit" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs?action=edit&slug=<?php echo urlencode($post['slug']); ?>" title="Edit Post" aria-label="Edit Post">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                              <path d="M12 20h9"/>
                              <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                            </svg>
                          </a>
                          <button
                            type="button"
                            class="admin-icon-btn is-delete js-open-delete-modal"
                            data-slug="<?php echo htmlspecialchars($post['slug'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-title="<?php echo htmlspecialchars($post['title'], ENT_QUOTES, 'UTF-8'); ?>"
                            title="Delete Post"
                            aria-label="Delete Post"
                          >
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                              <polyline points="3 6 5 6 21 6"/>
                              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            </svg>
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
          <?php if ($adminTotalPages > 1): ?>
          <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding:16px 20px; border-top:1px solid var(--admin-border); background:#faf8f6;">
            <span style="font-size:13px; color:var(--admin-muted);">
              Showing <?php echo $adminOffset + 1; ?>&ndash;<?php echo min($adminOffset + count($pagedAdminPosts), $totalPosts); ?> of <?php echo $totalPosts; ?> posts
            </span>
            <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
              <?php if ($adminPage > 1): ?>
                <a class="admin-btn-secondary" style="padding:6px 12px; font-size:12.5px;" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs?page=<?php echo $adminPage - 1; ?>">&laquo; Prev</a>
              <?php endif; ?>
              <?php for ($p = 1; $p <= $adminTotalPages; $p++): ?>
                <a
                  class="<?php echo $p === $adminPage ? 'admin-btn-primary' : 'admin-btn-secondary'; ?>"
                  style="padding:6px 12px; font-size:12.5px;"
                  href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs?page=<?php echo $p; ?>"
                ><?php echo $p; ?></a>
              <?php endfor; ?>
              <?php if ($adminPage < $adminTotalPages): ?>
                <a class="admin-btn-secondary" style="padding:6px 12px; font-size:12.5px;" href="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs?page=<?php echo $adminPage + 1; ?>">Next &raquo;</a>
              <?php endif; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="admin-modal-overlay" id="delete-confirm-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
          <div class="admin-modal-backdrop" id="delete-modal-backdrop"></div>
          <div class="admin-modal-card">
            <div class="admin-modal-icon" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                <line x1="10" y1="11" x2="10" y2="17"/>
                <line x1="14" y1="11" x2="14" y2="17"/>
              </svg>
            </div>
            <h2 id="delete-modal-title">Delete Blog Post</h2>
            <p id="delete-modal-message">Are you sure you want to delete this blog post?</p>
            <form method="POST" action="<?php echo htmlspecialchars($adminBase, ENT_QUOTES, 'UTF-8'); ?>/blogs" class="admin-modal-actions">
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>"/>
              <input type="hidden" name="form_action" value="delete"/>
              <input type="hidden" name="slug" id="delete-modal-slug" value=""/>
              <button type="button" class="admin-btn-secondary" id="delete-modal-cancel">Cancel</button>
              <button type="submit" class="admin-btn-danger">Yes, Delete</button>
            </form>
          </div>
        </div>
      <?php endif; ?>
    </main>
  </div>

  <?php if ($action === 'list'): ?>
  <script>
  (function () {
    var modal = document.getElementById('delete-confirm-modal');
    var backdrop = document.getElementById('delete-modal-backdrop');
    var cancelBtn = document.getElementById('delete-modal-cancel');
    var slugInput = document.getElementById('delete-modal-slug');
    var msgEl = document.getElementById('delete-modal-message');

    if (!modal || !slugInput) return;

    function openDeleteModal(slug, title) {
      slugInput.value = slug;
      if (msgEl) {
        msgEl.textContent = 'Are you sure you want to delete "' + title + '"?';
      }
      modal.classList.add('is-active');
      modal.setAttribute('aria-hidden', 'false');
      if (cancelBtn) cancelBtn.focus();
    }

    function closeDeleteModal() {
      modal.classList.remove('is-active');
      modal.setAttribute('aria-hidden', 'true');
      slugInput.value = '';
    }

    document.querySelectorAll('.js-open-delete-modal').forEach(function (btn) {
      btn.addEventListener('click', function () {
        openDeleteModal(
          btn.getAttribute('data-slug') || '',
          btn.getAttribute('data-title') || 'this blog post'
        );
      });
    });

    if (cancelBtn) cancelBtn.addEventListener('click', closeDeleteModal);
    if (backdrop) backdrop.addEventListener('click', closeDeleteModal);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && modal.classList.contains('is-active')) {
        closeDeleteModal();
      }
    });
  })();
  </script>
  <?php endif; ?>

  <?php if ($action === 'new' || $action === 'edit'): ?>
  <script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
  <script>
  (function () {
    var titleInput = document.getElementById('post-title');
    var slugInput = document.getElementById('post-slug');
    var isNew = <?php echo $action === 'new' ? 'true' : 'false'; ?>;
    var slugEdited = !isNew;

    if (slugInput) {
      slugInput.addEventListener('input', function () {
        slugEdited = slugInput.value.trim() !== '';
      });
    }

    if (titleInput && slugInput) {
      titleInput.addEventListener('input', function () {
        if (!slugEdited) {
          slugInput.value = titleInput.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
        }
      });
    }

    // Initialize Quill Rich Text Editor
    var quill = null;
    var editorEl = document.getElementById('quill-editor');
    var contentTextarea = document.getElementById('post-content');
    if (editorEl && typeof Quill !== 'undefined') {
      quill = new Quill('#quill-editor', {
        theme: 'snow',
        placeholder: 'Write your full blog article here...',
        modules: {
          toolbar: [
            [{ header: [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            ['blockquote', 'code-block'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            [{ align: [] }],
            ['link', 'image'],
            ['clean']
          ]
        }
      });
    }

    var formEl = document.getElementById('blog-editor-form');
    var errorTitle = document.getElementById('error-post-title');
    var errorSlug = document.getElementById('error-post-slug');
    var errorContent = document.getElementById('error-post-content');

    function setGroupError(el, errSpan, msg) {
      if (!el) return;
      var group = el.closest('.admin-form-group');
      if (group) group.classList.add('has-error');
      if (errSpan) errSpan.textContent = msg;
    }

    function clearGroupError(el, errSpan) {
      if (!el) return;
      var group = el.closest('.admin-form-group');
      if (group) group.classList.remove('has-error');
      if (errSpan) errSpan.textContent = '';
    }

    if (titleInput) {
      titleInput.addEventListener('input', function () {
        clearGroupError(titleInput, errorTitle);
        if (slugInput && slugInput.value.trim() !== '') {
          clearGroupError(slugInput, errorSlug);
        }
      });
    }
    if (slugInput) {
      slugInput.addEventListener('input', function () {
        clearGroupError(slugInput, errorSlug);
      });
    }
    if (quill && editorEl) {
      quill.on('text-change', function () {
        if (quill.getText().trim() !== '') {
          clearGroupError(editorEl, errorContent);
        }
      });
    }

    if (formEl) {
      formEl.addEventListener('submit', function (e) {
        if (quill && contentTextarea) {
          contentTextarea.value = quill.root.innerHTML;
        }

        clearGroupError(titleInput, errorTitle);
        clearGroupError(slugInput, errorSlug);
        clearGroupError(editorEl, errorContent);

        var isValid = true;
        var firstFocus = null;

        if (!titleInput || titleInput.value.trim() === '') {
          setGroupError(titleInput, errorTitle, 'Please enter a blog post title.');
          isValid = false;
          if (!firstFocus) firstFocus = titleInput;
        }

        if (!slugInput || slugInput.value.trim() === '') {
          setGroupError(slugInput, errorSlug, 'Please enter a URL slug.');
          isValid = false;
          if (!firstFocus) firstFocus = slugInput;
        }

        var plainText = quill ? quill.getText().trim() : (contentTextarea ? contentTextarea.value.replace(/<[^>]*>/g, '').trim() : '');
        var hasImageInQuill = quill && quill.root.querySelector('img');
        if (plainText === '' && !hasImageInQuill) {
          setGroupError(editorEl, errorContent, 'Please write the main blog content.');
          isValid = false;
          if (!firstFocus && quill) firstFocus = 'quill';
        }

        if (!isValid) {
          e.preventDefault();
          if (firstFocus === 'quill' && quill) {
            quill.focus();
            editorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
          } else if (firstFocus && firstFocus.focus) {
            firstFocus.focus();
            firstFocus.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }
        }
      });
    }

    // Featured Image preview & remove
    var fileInput = document.getElementById('post-image-file');
    var previewImg = document.getElementById('cover-preview');
    var previewBox = document.getElementById('featured-img-box');
    var removeBtn = document.getElementById('remove-cover-btn');
    var removedInput = document.getElementById('post-image-removed');

    if (fileInput && previewImg) {
      fileInput.addEventListener('change', function () {
        if (fileInput.files && fileInput.files[0]) {
          if (removedInput) removedInput.value = '0';
          if (previewBox) previewBox.style.display = 'block';
          var reader = new FileReader();
          reader.onload = function (e) {
            previewImg.src = e.target.result;
          };
          reader.readAsDataURL(fileInput.files[0]);
        }
      });
    }

    if (removeBtn && previewBox && removedInput) {
      removeBtn.addEventListener('click', function () {
        removedInput.value = '1';
        previewBox.style.display = 'none';
        if (fileInput) fileInput.value = '';
      });
    }
  })();
  </script>
  <?php endif; ?>
</body>
</html>
