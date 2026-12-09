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

$blog_posts = [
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
