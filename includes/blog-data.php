<?php
/**
 * Blog articles data for Arabinfotec.
 *
 * Each entry powers both the /blog list view and the /blog?post=<slug> reader view.
 */
$blog_categories = [
    'web-design' => 'Web & design',
    'software-operations' => 'Software & operations',
    'ecommerce' => 'E-commerce',
    'digital-marketing' => 'Digital marketing',
];

$default_blog_posts = [
    [
        'slug' => 'moving-beyond-spreadsheets-dubai-sme-operations',
        'title' => 'How Growing Businesses Know When It’s Time to Move Beyond Spreadsheets',
        'category' => 'software-operations',
        'category_label' => 'SOFTWARE & OPERATIONS',
        'date' => 'November 18, 2026',
        'read_time' => '6 min read',
        'author' => 'Arabinfotec Product Team',
        'image' => 'assets/blueforceops-product.webp',
        'image_alt' => 'BlueForceOps workforce operations dashboard visual',
        'excerpt' => 'Spreadsheets are an ideal starting point for early operations—until duplicate versions, manual handoffs, and missed updates begin slowing your team down.',
        'featured' => true,
        'sections' => [
            [
                'heading' => 'Why spreadsheets work early on—and where they break',
                'paragraphs' => [
                    'Almost every operations team starts with spreadsheets. They are flexible, familiar, and require zero setup when you are managing a handful of staff schedules, customer enquiries, or daily site logs.',
                    'Friction appears as soon as more than two people depend on the same file at the same time. Versions split across email threads, formulas break quietly, and managers spend hours verifying whether the numbers in front of them reflect today’s reality or last week’s export.',
                ],
            ],
            [
                'heading' => 'Four signs your workflow is ready for dedicated software',
                'paragraphs' => [
                    'You do not need an oversized enterprise suite to replace manual trackers. Look for these practical signals that a focused operational system will pay for itself quickly:',
                ],
                'bullets' => [
                    'Your team re-enters the same customer, deployment, or attendance data across multiple sheets.',
                    'Supervisors have to call or message staff to confirm what is happening on site.',
                    'Client reporting takes half a day of copying, cleaning, and formatting before it can be sent.',
                    'New team members struggle to follow undocumented rules hidden inside spreadsheet tabs.',
                ],
            ],
            [
                'heading' => 'Start with the daily workflow, not a wishlist',
                'paragraphs' => [
                    'When we build operational platforms like BlueForceOps or custom internal tools for UAE businesses, the best results come from mapping the exact daily handoff first—who captures information, who approves it, and who needs visibility.',
                    'Keeping the first release focused on the real bottleneck ensures rapid team adoption while leaving room to expand cleanly as the business grows.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'designing-websites-that-earn-trust-first-five-seconds',
        'title' => 'Designing Websites That Earn Trust in the First Five Seconds',
        'category' => 'web-design',
        'category_label' => 'WEB & DESIGN',
        'date' => 'November 04, 2026',
        'read_time' => '5 min read',
        'author' => 'Arabinfotec Design Team',
        'image' => 'assets/bayatplaza.webp',
        'image_alt' => 'Bayat Plaza responsive website showcase',
        'excerpt' => 'Before a visitor reads a single paragraph about your credentials, typography, layout clarity, and speed have already shaped how credible your business feels.',
        'featured' => false,
        'sections' => [
            [
                'heading' => 'Clarity beats visual noise',
                'paragraphs' => [
                    'Many corporate websites try to say everything above the fold—stacking rotating banners, generic stock imagery, and competing calls to action. Instead of impressing visitors, clutter forces them to work harder to understand what you actually do.',
                    'A calm hierarchy with a clear headline, plain-language value proposition, and one unmistakable next step communicates confidence immediately.',
                ],
            ],
            [
                'heading' => 'Performance is part of brand perception',
                'paragraphs' => [
                    'In mobile-heavy markets like Dubai and the wider GCC, slow pages erode trust before your message even loads. Optimizing images, keeping scripts lean, and avoiding layout shifts ensure your site feels responsive on every connection.',
                ],
            ],
            [
                'heading' => 'Proof over adjectives',
                'paragraphs' => [
                    'Rather than claiming to be "innovative" or "world-class," show real work, concrete outcomes, and clear service scopes. Specifics help prospective clients picture what working with your team will actually feel like.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'what-drives-ecommerce-conversion-regional-retail',
        'title' => 'What Actually Drives E-Commerce Conversion for Regional Retail Brands',
        'category' => 'ecommerce',
        'category_label' => 'E-COMMERCE',
        'date' => 'October 22, 2026',
        'read_time' => '5 min read',
        'author' => 'Arabinfotec Commerce Team',
        'image' => 'assets/aliafresh.webp',
        'image_alt' => 'Alia Fresh online grocery e-commerce platform',
        'excerpt' => 'Higher conversion rarely comes from flashy animations—it comes from fast product discovery, transparent delivery expectations, and frictionless mobile checkout.',
        'featured' => false,
        'sections' => [
            [
                'heading' => 'Respect the shopper’s time on mobile',
                'paragraphs' => [
                    'Most regional retail traffic arrives on smartphones. If category navigation is buried, filters reload the entire page slowly, or add-to-cart feedback is unclear, shoppers drop off before reaching checkout.',
                ],
            ],
            [
                'heading' => 'Make delivery and payment expectations obvious early',
                'paragraphs' => [
                    'Unexpected shipping fees or unclear delivery windows are among the biggest reasons carts are abandoned. Surfacing delivery timelines, minimum order thresholds, and supported local payment methods directly on product pages builds confidence.',
                ],
                'bullets' => [
                    'Clear stock availability and delivery cut-off times before checkout.',
                    'Minimal checkout form fields with guest checkout support.',
                    'Reliable payment gateway integration with clear confirmation states.',
                ],
            ],
            [
                'heading' => 'Connect your storefront with real inventory',
                'paragraphs' => [
                    'A great storefront fails if customer service spends all day apologizing for out-of-stock items. Syncing order and stock updates cleanly keeps both your customers and warehouse team aligned.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'connecting-field-operations-lessons-from-varletpark',
        'title' => 'Connecting Field Operations: Lessons from Building VarletPark',
        'category' => 'software-operations',
        'category_label' => 'SOFTWARE & OPERATIONS',
        'date' => 'October 09, 2026',
        'read_time' => '7 min read',
        'author' => 'Arabinfotec Engineering',
        'image' => 'assets/valet.webp-01-1.webp',
        'image_alt' => 'VarletPark digital valet operations workflow',
        'excerpt' => 'When staff work on the move, software succeeds only when every tap feels effortless under real-world pressure—from vehicle arrival to guest collection.',
        'featured' => false,
        'sections' => [
            [
                'heading' => 'Design for real conditions, not quiet desks',
                'paragraphs' => [
                    'Valet teams operate outdoors, in busy hotel driveways, and under tight guest expectations. Software built for a calm office desk breaks down when attendants are juggling keys, sunlight glare, and peak-hour arrivals.',
                ],
            ],
            [
                'heading' => 'One connected record from arrival to collection',
                'paragraphs' => [
                    'With VarletPark, our focus was connecting every handoff—digital ticket creation, vehicle inspection notes, key tracking, and collection requests—into one real-time timeline so guests never wait in uncertainty and supervisors always have an accurate audit trail.',
                ],
            ],
            [
                'heading' => 'Why operational clarity scales',
                'paragraphs' => [
                    'Once daily steps are captured consistently at the source, reporting stops being an extra chore. Site managers gain instant visibility across locations without interrupting the team on the ground.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'choosing-first-digital-marketing-channel-focused-budget',
        'title' => 'Search, Social, or Paid Ads? Choosing the Right First Channel on a Focused Budget',
        'category' => 'digital-marketing',
        'category_label' => 'DIGITAL MARKETING',
        'date' => 'September 27, 2026',
        'read_time' => '4 min read',
        'author' => 'Arabinfotec Growth Team',
        'image' => 'assets/devices.webp',
        'image_alt' => 'Digital marketing across desktop and mobile devices',
        'excerpt' => 'Spreading a modest marketing budget thin across five platforms rarely works. Here is how to match your first channel to how your customers actually buy.',
        'featured' => false,
        'sections' => [
            [
                'heading' => 'Start with buyer intent, not platform hype',
                'paragraphs' => [
                    'Before choosing channels, ask a simple question: are people already searching for your service, or do they need to discover it first?',
                    'If buyers actively search for what you offer—such as IT services, legal advisory, or B2B equipment—Search Engine Optimization and targeted Google Search campaigns usually deliver clearer intent than broad social awareness.',
                ],
            ],
            [
                'heading' => 'Where social media shines',
                'paragraphs' => [
                    'For consumer brands, hospitality, retail, and visual services, consistent social content paired with structured Meta or LinkedIn campaigns helps build familiarity and keep your brand top-of-mind.',
                ],
            ],
            [
                'heading' => 'Measure enquiries, not vanity metrics',
                'paragraphs' => [
                    'Impressions alone do not pay the bills. Connect every campaign to clear landing pages, clean enquiry tracking, and regular monthly reviews so you know what to refine next.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'competency-compliance-clarity-training-records-capnav',
        'title' => 'Competency, Compliance & Clarity: Why Training Records Shouldn’t Live in Silos',
        'category' => 'software-operations',
        'category_label' => 'SOFTWARE & OPERATIONS',
        'date' => 'September 12, 2026',
        'read_time' => '5 min read',
        'author' => 'Arabinfotec Product Team',
        'image' => 'assets/capnav-product.webp',
        'image_alt' => 'CapNav competency and certification platform visual',
        'excerpt' => 'When training attendance, assessments, and expiring certifications sit in separate folders, compliance becomes reactive instead of dependable.',
        'featured' => false,
        'sections' => [
            [
                'heading' => 'The hidden cost of fragmented training data',
                'paragraphs' => [
                    'In regulated and technical industries, knowing who completed a course is only half the picture. Teams need to verify practical competency, track assessment outcomes, and spot upcoming renewals well before deadlines pass.',
                ],
            ],
            [
                'heading' => 'Connecting the full capability lifecycle',
                'paragraphs' => [
                    'Building CapNav taught us that linking learning plans, assessments, and certification records in one system removes last-minute audit scrambles and gives both employees and managers a transparent path forward.',
                ],
            ],
        ],
    ],
    [
        'slug' => 'structured-vessel-reporting-ship-and-shore-together',
        'title' => 'Structured Vessel Reporting: Bringing Ship and Shore Together',
        'category' => 'software-operations',
        'category_label' => 'SOFTWARE & OPERATIONS',
        'date' => 'August 14, 2026',
        'read_time' => '6 min read',
        'author' => 'Arabinfotec Maritime Systems',
        'image' => 'assets/parkora-marine-product.webp',
        'image_alt' => 'Parkora Marine vessel reporting platform visual',
        'excerpt' => 'Marine teams generate vital operational logs every day. Turning unstructured emails into structured vessel records transforms shore-side visibility.',
        'featured' => false,
        'sections' => [
            [
                'heading' => 'Moving away from inbox-driven fleet updates',
                'paragraphs' => [
                    'Daily noon reports, safety checklists, and maintenance notes often arrive in shore offices as attachments or free-text emails. Searching across months of messages when reviewing vessel performance is slow and error-prone.',
                ],
            ],
            [
                'heading' => 'Clearer records built for maritime teams',
                'paragraphs' => [
                    'With Parkora Marine, structured reporting formats give vessel crews a faster way to submit accurate operational data while giving shore managers an organized, comparable record across the fleet.',
                ],
            ],
        ],
    ],
];

require_once __DIR__ . '/db.php';

define('AIT_BLOG_DATA_FILE', __DIR__ . '/../data/blogs.json');

/**
 * Normalize a blog post record so every expected key exists.
 */
function ait_normalize_blog_post(array $post, array $categories): array {
    $category = isset($post['category']) && isset($categories[$post['category']])
        ? $post['category']
        : 'web-design';

    $status = (isset($post['status']) && $post['status'] === 'draft') ? 'draft' : 'published';

    return [
        'slug'             => (string)($post['slug'] ?? ''),
        'title'            => (string)($post['title'] ?? ''),
        'category'         => $category,
        'category_label'   => strtoupper((string)($post['category_label'] ?? $categories[$category])),
        'date'             => (string)($post['date'] ?? date('F d, Y')),
        'read_time'        => (string)($post['read_time'] ?? '5 min read'),
        'author'           => (string)($post['author'] ?? 'Arabinfotec Team'),
        'image'            => (string)($post['image'] ?? 'assets/hero.webp'),
        'image_alt'        => (string)($post['image_alt'] ?? ($post['title'] ?? 'Arabinfotec blog article')),
        'excerpt'          => (string)($post['excerpt'] ?? ''),
        'content'          => (string)($post['content'] ?? ''),
        'meta_title'       => (string)($post['meta_title'] ?? ''),
        'meta_description' => (string)($post['meta_description'] ?? ''),
        'featured'         => !empty($post['featured']),
        'status'           => $status,
        'sections'         => is_array($post['sections'] ?? null) ? array_values($post['sections']) : [],
    ];
}

/**
 * Convert legacy structured sections array into HTML for the rich text editor.
 */
function ait_sections_to_html(array $sections): string {
    $html = '';
    foreach ($sections as $section) {
        if (!empty($section['heading'])) {
            $html .= '<h2>' . htmlspecialchars((string)$section['heading'], ENT_QUOTES, 'UTF-8') . '</h2>';
        }
        if (!empty($section['paragraphs']) && is_array($section['paragraphs'])) {
            foreach ($section['paragraphs'] as $p) {
                $html .= '<p>' . htmlspecialchars((string)$p, ENT_QUOTES, 'UTF-8') . '</p>';
            }
        }
        if (!empty($section['bullets']) && is_array($section['bullets'])) {
            $html .= '<ul>';
            foreach ($section['bullets'] as $b) {
                $html .= '<li>' . htmlspecialchars((string)$b, ENT_QUOTES, 'UTF-8') . '</li>';
            }
            $html .= '</ul>';
        }
    }
    return $html;
}

/**
 * Generate a URL-safe slug from a title.
 */
function ait_slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim((string)$text, '-');
    return $text !== '' ? $text : 'blog-post-' . time();
}

/**
 * Convert a MySQL `blogs` row into the normalized blog post array.
 */
function ait_row_to_blog_post(array $row, array $categories): array {
    $sections = [];
    if (!empty($row['sections_json'])) {
        $decoded = json_decode((string)$row['sections_json'], true);
        if (is_array($decoded)) {
            $sections = $decoded;
        }
    }

    return ait_normalize_blog_post([
        'slug'             => $row['slug'] ?? '',
        'title'            => $row['title'] ?? '',
        'category'         => $row['category'] ?? 'web-design',
        'category_label'   => $row['category_label'] ?? '',
        'date'             => $row['publish_date'] ?? '',
        'read_time'        => $row['read_time'] ?? '5 min read',
        'author'           => $row['author'] ?? 'Admin',
        'image'            => $row['image'] ?? 'assets/hero.webp',
        'image_alt'        => $row['image_alt'] ?? '',
        'excerpt'          => $row['excerpt'] ?? '',
        'content'          => $row['content'] ?? '',
        'meta_title'       => $row['meta_title'] ?? '',
        'meta_description' => $row['meta_description'] ?? '',
        'featured'         => !empty($row['featured']),
        'status'           => $row['status'] ?? 'published',
        'sections'         => $sections,
    ], $categories);
}

/**
 * Insert a single normalized post into MySQL.
 */
function ait_db_insert_post(PDO $pdo, array $post): bool {
    $stmt = $pdo->prepare("
        INSERT INTO `blogs` (
            `slug`, `title`, `category`, `category_label`, `publish_date`,
            `read_time`, `author`, `image`, `image_alt`, `excerpt`,
            `content`, `meta_title`, `meta_description`, `featured`, `status`, `sections_json`
        ) VALUES (
            :slug, :title, :category, :category_label, :publish_date,
            :read_time, :author, :image, :image_alt, :excerpt,
            :content, :meta_title, :meta_description, :featured, :status, :sections_json
        )
    ");

    return $stmt->execute([
        ':slug'             => $post['slug'],
        ':title'            => $post['title'],
        ':category'         => $post['category'],
        ':category_label'   => $post['category_label'],
        ':publish_date'     => $post['date'],
        ':read_time'        => $post['read_time'],
        ':author'           => $post['author'],
        ':image'            => $post['image'],
        ':image_alt'        => $post['image_alt'],
        ':excerpt'          => $post['excerpt'],
        ':content'          => $post['content'],
        ':meta_title'       => $post['meta_title'],
        ':meta_description' => $post['meta_description'],
        ':featured'         => !empty($post['featured']) ? 1 : 0,
        ':status'           => $post['status'],
        ':sections_json'    => json_encode($post['sections'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    ]);
}

/**
 * Save all blog posts (published + drafts) to JSON fallback storage.
 */
function ait_save_blog_posts(array $posts): bool {
    global $blog_categories;
    $dir = dirname(AIT_BLOG_DATA_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    $normalized = [];
    foreach ($posts as $post) {
        if (is_array($post)) {
            $normalized[] = ait_normalize_blog_post($post, $blog_categories);
        }
    }

    $json = json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }

    return @file_put_contents(AIT_BLOG_DATA_FILE, $json . "\n", LOCK_EX) !== false;
}

/**
 * Insert or update a single blog post in MySQL (with JSON fallback).
 */
function ait_upsert_blog_post(array $post, string $originalSlug = ''): bool {
    global $blog_categories;
    $normalized = ait_normalize_blog_post($post, $blog_categories);

    $pdo = ait_get_db();
    if ($pdo instanceof PDO) {
        try {
            if (!empty($normalized['featured'])) {
                $pdo->exec("UPDATE `blogs` SET `featured` = 0");
            }

            if ($originalSlug !== '') {
                $check = $pdo->prepare("SELECT `id` FROM `blogs` WHERE `slug` = :orig LIMIT 1");
                $check->execute([':orig' => $originalSlug]);
                $rowId = $check->fetchColumn();

                if ($rowId) {
                    $stmt = $pdo->prepare("
                        UPDATE `blogs` SET
                            `slug` = :slug,
                            `title` = :title,
                            `category` = :category,
                            `category_label` = :category_label,
                            `publish_date` = :publish_date,
                            `read_time` = :read_time,
                            `author` = :author,
                            `image` = :image,
                            `image_alt` = :image_alt,
                            `excerpt` = :excerpt,
                            `content` = :content,
                            `meta_title` = :meta_title,
                            `meta_description` = :meta_description,
                            `featured` = :featured,
                            `status` = :status,
                            `sections_json` = :sections_json
                        WHERE `id` = :id
                    ");
                    return $stmt->execute([
                        ':slug'             => $normalized['slug'],
                        ':title'            => $normalized['title'],
                        ':category'         => $normalized['category'],
                        ':category_label'   => $normalized['category_label'],
                        ':publish_date'     => $normalized['date'],
                        ':read_time'        => $normalized['read_time'],
                        ':author'           => $normalized['author'],
                        ':image'            => $normalized['image'],
                        ':image_alt'        => $normalized['image_alt'],
                        ':excerpt'          => $normalized['excerpt'],
                        ':content'          => $normalized['content'],
                        ':meta_title'       => $normalized['meta_title'],
                        ':meta_description' => $normalized['meta_description'],
                        ':featured'         => !empty($normalized['featured']) ? 1 : 0,
                        ':status'           => $normalized['status'],
                        ':sections_json'    => json_encode($normalized['sections'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        ':id'               => (int)$rowId,
                    ]);
                }
            }

            return ait_db_insert_post($pdo, $normalized);
        } catch (Throwable $e) {
            error_log('Blog DB upsert error: ' . $e->getMessage());
            return false;
        }
    }

    // Fallback to JSON if DB unavailable
    $posts = ait_get_all_blog_posts();
    $updated = false;
    if ($originalSlug !== '') {
        foreach ($posts as $idx => $p) {
            if ($p['slug'] === $originalSlug) {
                $posts[$idx] = $normalized;
                $updated = true;
                break;
            }
        }
    }
    if (!$updated) {
        array_unshift($posts, $normalized);
    }
    return ait_save_blog_posts($posts);
}

/**
 * Check if a slug already exists in MySQL (including soft-deleted rows) to avoid UNIQUE key conflicts.
 */
function ait_slug_exists(string $slug, string $excludeSlug = ''): bool {
    $pdo = ait_get_db();
    if ($pdo instanceof PDO) {
        try {
            if ($excludeSlug !== '') {
                $stmt = $pdo->prepare("SELECT 1 FROM `blogs` WHERE `slug` = :slug AND `slug` <> :excl LIMIT 1");
                $stmt->execute([':slug' => $slug, ':excl' => $excludeSlug]);
            } else {
                $stmt = $pdo->prepare("SELECT 1 FROM `blogs` WHERE `slug` = :slug LIMIT 1");
                $stmt->execute([':slug' => $slug]);
            }
            return (bool)$stmt->fetchColumn();
        } catch (Throwable $e) {
            return false;
        }
    }
    return false;
}

/**
 * Soft-delete a blog post by slug in MySQL (keeps row in database with is_deleted = 1).
 */
function ait_delete_blog_post(string $slug): bool {
    $pdo = ait_get_db();
    if ($pdo instanceof PDO) {
        try {
            $stmt = $pdo->prepare("UPDATE `blogs` SET `is_deleted` = 1, `deleted_at` = NOW(), `featured` = 0 WHERE `slug` = :slug AND `is_deleted` = 0");
            $stmt->execute([':slug' => $slug]);
            return $stmt->rowCount() > 0;
        } catch (Throwable $e) {
            error_log('Blog DB soft delete error: ' . $e->getMessage());
            return false;
        }
    }

    $posts = ait_get_all_blog_posts();
    $filtered = array_values(array_filter($posts, fn($p) => $p['slug'] !== $slug));
    if (count($filtered) === count($posts)) {
        return false;
    }
    return ait_save_blog_posts($filtered);
}

/**
 * Load all blog posts (published + drafts) from MySQL, seeding from JSON/defaults if empty.
 */
function ait_get_all_blog_posts(): array {
    global $default_blog_posts, $blog_categories;

    $pdo = ait_get_db();
    if ($pdo instanceof PDO) {
        try {
            $count = (int)$pdo->query("SELECT COUNT(*) FROM `blogs`")->fetchColumn();
            if ($count === 0) {
                $seedList = $default_blog_posts;
                if (file_exists(AIT_BLOG_DATA_FILE)) {
                    $raw = @file_get_contents(AIT_BLOG_DATA_FILE);
                    $decoded = $raw !== false ? json_decode($raw, true) : null;
                    if (is_array($decoded) && !empty($decoded)) {
                        $seedList = $decoded;
                    }
                }
                // Insert in reverse order so ORDER BY id DESC preserves original order and puts new posts first
                foreach (array_reverse($seedList) as $seedItem) {
                    if (is_array($seedItem)) {
                        ait_db_insert_post($pdo, ait_normalize_blog_post($seedItem, $blog_categories));
                    }
                }
            }

            $rows = $pdo->query("SELECT * FROM `blogs` WHERE `is_deleted` = 0 ORDER BY `id` DESC")->fetchAll();
            return array_map(fn($r) => ait_row_to_blog_post($r, $blog_categories), $rows);
        } catch (Throwable $e) {
            error_log('Blog DB read error: ' . $e->getMessage());
        }
    }

    if (file_exists(AIT_BLOG_DATA_FILE)) {
        $raw = @file_get_contents(AIT_BLOG_DATA_FILE);
        if ($raw !== false) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_map(
                    fn($p) => ait_normalize_blog_post($p, $blog_categories),
                    $decoded
                );
            }
        }
    }

    return array_map(
        fn($p) => ait_normalize_blog_post($p, $blog_categories),
        $default_blog_posts
    );
}

$all_blog_posts = ait_get_all_blog_posts();
$blog_posts = array_values(array_filter(
    $all_blog_posts,
    fn($post) => ($post['status'] ?? 'published') === 'published'
));
