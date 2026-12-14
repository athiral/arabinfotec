<?php
$page_title = 'Custom Software Development in Dubai, UAE | Arabinfotec';
$page_description = 'Arabinfotec develops custom software solutions in Dubai, UAE, designed around your business processes, operational requirements and growth objectives.';
$body_data_page = 'custom-software';

$extra_head = <<<'HTML'
<meta name="keywords" content="custom software development Dubai, software development company UAE, business automation, CRM, ERP">
  <meta name="author" content="Arabinfotec">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    :root {
      --brand-purple: #51418f;
      --brand-pink: #b65b8b;
      --ink: #202238;
      --muted: #687087;
      --soft: #f6f5fa;
      --line: #e9e7f0;
      --accent: #e9a2bd;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      color: var(--ink);
      background: #fff;
      font-family: "DM Sans", sans-serif;
      line-height: 1.75;
    }
    h1,h2,h3,h4,h5 { font-family: "Manrope", sans-serif; letter-spacing: -.035em; line-height: 1.2; }
    a { text-decoration: none; }
    .top-strip { background: #29243d; color: #e9e5f1; font-size: .82rem; }
    .navbar { background: rgba(255,255,255,.96); border-bottom: 1px solid rgba(233,231,240,.85); }
    .navbar-brand img { width: 218px; max-height: 58px; object-fit: contain; }
    .nav-link { color: #35334a; font-weight: 600; font-size: .92rem; padding: .8rem .9rem !important; }
    .nav-link:hover, .nav-link.active { color: var(--brand-purple); }
    .btn-brand {
      color: #fff; border: 0; border-radius: 8px; padding: .85rem 1.35rem;
      font-weight: 700; background: linear-gradient(110deg, var(--brand-pink), var(--brand-purple));
      box-shadow: 0 10px 24px rgba(81,65,143,.18); transition: .2s ease;
    }
    .btn-brand:hover { color: #fff; transform: translateY(-2px); box-shadow: 0 14px 28px rgba(81,65,143,.24); }
    .btn-outline-brand { border: 1px solid #d8d2e8; color: var(--brand-purple); border-radius: 8px; padding: .82rem 1.2rem; font-weight: 700; }
    .btn-outline-brand:hover { color: #fff; background: var(--brand-purple); border-color: var(--brand-purple); }
    .hero {
      position: relative; overflow: hidden; padding: 88px 0 82px;
      background: radial-gradient(circle at 88% 18%, rgba(231,174,204,.25), transparent 28%),
                  radial-gradient(circle at 5% 95%, rgba(110,94,170,.12), transparent 30%),
                  linear-gradient(135deg, #fbfaff 0%, #f5f2fa 54%, #fff8fb 100%);
    }
    .eyebrow { color: var(--brand-pink); text-transform: uppercase; letter-spacing: .16em; font-size: .76rem; font-weight: 800; }
    .hero h1 { font-size: clamp(2.45rem, 5vw, 4.45rem); font-weight: 800; max-width: 780px; margin: 18px 0; }
    .hero h1 span { color: var(--brand-purple); }
    .hero-copy { max-width: 690px; color: #64677b; font-size: 1.08rem; }
    .hero-visual { min-height: 330px; position: relative; display: grid; place-items: center; }
    .visual-orbit { width: min(100%, 390px); aspect-ratio: 1; border-radius: 50%; border: 1px solid #ddd5eb; position: relative; display: grid; place-items: center; }
    .visual-orbit:before,.visual-orbit:after { content:""; position:absolute; border:1px dashed #cfc4e3; border-radius:50%; }
    .visual-orbit:before { inset: 35px; }
    .visual-orbit:after { inset: 75px; }
    .visual-core { width: 145px; height: 145px; border-radius: 34px; display:grid; place-items:center; color:#fff; font-size:3.2rem; background:linear-gradient(145deg,#c66d9b,#51418f); box-shadow:0 25px 55px rgba(81,65,143,.25); transform:rotate(-8deg); z-index:2; }
    .float-card { position:absolute; z-index:3; background:#fff; border:1px solid #eeeaf5; border-radius:14px; padding:13px 16px; box-shadow:0 16px 38px rgba(42,35,75,.10); font-weight:700; font-size:.88rem; }
    .float-card i { color:var(--brand-purple); font-size:1.1rem; margin-right:7px; }
    .float-one { top: 16%; left: -2%; } .float-two { right:-2%; top:32%; } .float-three { bottom:12%; left:4%; }
    .trust-row { border-bottom:1px solid var(--line); background:#fff; }
    .trust-item { display:flex; align-items:center; gap:12px; color:#5f6378; font-weight:600; font-size:.9rem; }
    .trust-item i { color:var(--brand-purple); font-size:1.25rem; }
    .section-pad { padding: 82px 0; }
    .section-kicker { color:var(--brand-pink); font-size:.76rem; text-transform:uppercase; letter-spacing:.15em; font-weight:800; }
    .section-title { font-weight:800; font-size:clamp(1.85rem,3vw,2.75rem); margin:12px 0 18px; }
    .section-lead { color:var(--muted); max-width:760px; }
    .article-content p { color:#666b7e; margin-bottom:1.1rem; }
    .article-content h2 { font-size:1.85rem; font-weight:800; margin:0 0 18px; }
    .article-content h3 { font-size:1.35rem; font-weight:800; margin:30px 0 12px; }
    .article-section { padding:0 0 42px; margin-bottom:40px; border-bottom:1px solid var(--line); }
    .article-section:last-child { border-bottom:0; }
    .feature-panel { background:linear-gradient(135deg,#f8f6fc,#fff7fa); border:1px solid #eee9f5; border-radius:18px; padding:28px; }
    .feature-icon { width:48px; height:48px; display:grid; place-items:center; color:var(--brand-purple); background:#eeeaf7; border-radius:13px; font-size:1.3rem; margin-bottom:17px; }
    .solution-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:12px; margin-top:22px; }
    .solution-item { background:#fff; border:1px solid var(--line); border-radius:10px; padding:13px 14px; font-weight:600; color:#46475d; font-size:.91rem; }
    .solution-item i { color:var(--brand-pink); margin-right:8px; }
    .process-wrap { background:linear-gradient(180deg,#fbfaff 0%,#f4f1f9 100%); position:relative; overflow:hidden; }
    .process-wrap:before { content:""; position:absolute; width:420px; height:420px; border:1px solid rgba(81,65,143,.08); border-radius:50%; right:-190px; top:-210px; }
    .process-wrap:after { content:""; position:absolute; width:300px; height:300px; border:1px solid rgba(182,91,139,.10); border-radius:50%; left:-170px; bottom:-170px; }
    .process-heading { max-width:760px; margin:0 auto 48px; position:relative; z-index:1; }
    .process-heading .section-lead { max-width:650px; }
    .process-track { position:relative; z-index:1; display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:18px; }
    .process-step { min-height:205px; position:relative; background:rgba(255,255,255,.92); border:1px solid #e9e4f1; border-radius:16px; padding:24px 22px; box-shadow:0 12px 30px rgba(48,39,78,.045); transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease; }
    .process-step:hover { transform:translateY(-5px); border-color:#d5c9e8; box-shadow:0 18px 36px rgba(48,39,78,.09); }
    .process-step-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:22px; }
    .step-number { width:42px; height:42px; border-radius:13px; display:grid; place-items:center; color:#fff; font-weight:800; font-size:.86rem; background:linear-gradient(135deg,var(--brand-pink),var(--brand-purple)); box-shadow:0 8px 18px rgba(81,65,143,.2); }
    .step-icon { color:#a89ac7; font-size:1.45rem; }
    .process-step h3 { font-size:1.02rem; font-weight:800; margin-bottom:9px; }
    .process-step p { color:var(--muted); font-size:.88rem; line-height:1.6; margin:0; }
    .process-bottom-note { position:relative; z-index:1; margin:28px auto 0; max-width:760px; padding:15px 20px; border:1px dashed #d8cfe7; border-radius:12px; color:#5e5873; background:rgba(255,255,255,.58); text-align:center; font-size:.9rem; }
    .process-bottom-note i { color:var(--brand-purple); margin-right:7px; }
    @media (max-width: 991.98px) { .process-track { grid-template-columns:repeat(2,minmax(0,1fr)); } }
    @media (max-width: 575.98px) { .process-track { grid-template-columns:1fr; gap:12px; } .process-step { min-height:0; padding:20px; } .process-step-top { margin-bottom:15px; } .process-heading { margin-bottom:30px; } }
    .product-cta { border-radius:18px; padding:30px; background:linear-gradient(120deg,#4f408c,#79518f 60%,#b45e8c); color:#fff; }
    .product-cta p { color:rgba(255,255,255,.8); margin-bottom:0; }
    .faq-item { border:1px solid var(--line) !important; border-radius:12px !important; overflow:hidden; margin-bottom:12px; }
    .accordion-button { font-family:"Manrope",sans-serif; font-weight:700; color:var(--ink); padding:18px 20px; box-shadow:none !important; }
    .accordion-button:not(.collapsed) { color:var(--brand-purple); background:#f8f6fc; }
    .accordion-body { color:var(--muted); padding:0 20px 20px; }
    .sidebar-card { border:1px solid var(--line); border-radius:16px; padding:24px; background:#fff; box-shadow:0 12px 32px rgba(36,31,61,.04); margin-bottom:22px; }
    .sidebar-card h3 { font-size:1.18rem; font-weight:800; margin-bottom:17px; }
    .service-link { display:flex; justify-content:space-between; gap:12px; padding:12px 0; border-bottom:1px solid var(--line); color:#53566b; font-size:.92rem; font-weight:600; }
    .service-link:last-child { border:0; padding-bottom:0; }
    .service-link:hover { color:var(--brand-purple); }
    .form-control,.form-select { border:1px solid #e5e2ed; border-radius:8px; padding:12px 13px; font-size:.91rem; }
    .form-control:focus,.form-select:focus { border-color:#a89acb; box-shadow:0 0 0 .2rem rgba(81,65,143,.10); }
    .form-label { font-size:.84rem; font-weight:700; color:#494b60; margin-bottom:6px; }
    .sidebar-note { background:#f7f5fb; border-radius:12px; padding:17px; color:#62647a; font-size:.88rem; }
    .footer { background:#242137; color:#d9d5e5; padding:55px 0 22px; }
    .footer p,.footer a { color:#aaa6bc; font-size:.9rem; }
    .footer a:hover { color:#fff; }
    .footer-logo { width:205px; background:#fff; border-radius:6px; padding:7px; }
    .footer-bottom { border-top:1px solid rgba(255,255,255,.12); margin-top:35px; padding-top:18px; color:#aaa6bc; font-size:.82rem; }
    @media (max-width: 991.98px) {
      .hero { padding:65px 0; } .hero-visual { min-height:300px; margin-top:25px; }
      .sidebar-sticky { position:static !important; }
    }
    @media (max-width: 575.98px) {
      .navbar-brand img { width:185px; }
      .hero { padding:52px 0 45px; }
      .hero-visual { min-height:260px; }
      .visual-orbit { width:260px; }
      .visual-core { width:105px; height:105px; font-size:2.5rem; border-radius:26px; }
      .float-card { font-size:.74rem; padding:9px 11px; }
      .float-one { left:-2%; } .float-two { right:-3%; }
      .section-pad { padding:58px 0; }
      .solution-grid { grid-template-columns:1fr; }
      .product-cta { padding:23px; }
    }
  </style>
<style>
header a, footer.global-footer a, .brochure-modal-overlay a { color: inherit; text-decoration: none !important; }
header a:hover, footer.global-footer a:hover { color: #a83c73; }
header nav { display: flex; gap: 36px; }
.hero { min-height: 0; }
</style>
HTML;

$extra_scripts = <<<'HTML'
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>var yEl = document.getElementById('year'); if (yEl) yEl.textContent = new Date().getFullYear();</script>
  <script src="service-forms.js?v=1.1"></script>
HTML;

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <div class="eyebrow">Custom software development · Dubai, UAE</div>
          <h1>Build Software Around Your <span>Business</span> — Not Your Business Around Software.</h1>
          <p class="hero-copy">Every business operates differently, and off-the-shelf software doesn't always fit the way your team works. Arabinfotec develops custom software solutions designed around your business processes, operational requirements, and growth objectives.</p>
          <p class="hero-copy">From workflow automation and internal management systems to enterprise applications and integrated business platforms, we create secure, scalable, and user-friendly software that helps businesses improve efficiency.</p>
          <div class="d-flex flex-wrap gap-3 mt-4">
            <a href="#lead-form" class="btn btn-brand">Start a Conversation <i class="bi bi-arrow-right ms-2"></i></a>
            <a href="#solutions" class="btn btn-outline-brand">Explore Solutions</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="hero-visual" aria-label="Custom software and connected business systems illustration">
            <div class="visual-orbit">
              <div class="visual-core"><i class="bi bi-code-slash"></i></div>
              <div class="float-card float-one"><i class="bi bi-diagram-3"></i>Connected systems</div>
              <div class="float-card float-two"><i class="bi bi-gear"></i>Smart workflows</div>
              <div class="float-card float-three"><i class="bi bi-bar-chart-line"></i>Business insights</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="trust-row py-4">
    <div class="container">
      <div class="row g-3">
        <div class="col-6 col-lg-3"><div class="trust-item"><i class="bi bi-shield-check"></i>Built for your requirements</div></div>
        <div class="col-6 col-lg-3"><div class="trust-item"><i class="bi bi-arrows-angle-expand"></i>Designed to scale</div></div>
        <div class="col-6 col-lg-3"><div class="trust-item"><i class="bi bi-diagram-2"></i>Connected business systems</div></div>
        <div class="col-6 col-lg-3"><div class="trust-item"><i class="bi bi-headset"></i>Ongoing support</div></div>
      </div>
    </div>
  </div>

<section class="section-pad" id="overview">
      <div class="container">
        <div class="row g-5">
          <div class="col-lg-8 article-content">
            <section class="article-section">
              <div class="section-kicker">Your technology partner</div>
              <h2 class="section-title">Looking for a Trusted Custom Software Development Company in Dubai?</h2>
              <p>Choosing the right software development partner is about more than technical expertise. Your software should understand how your business operates and solve the challenges your team faces every day.</p>
              <p>Arabinfotec works closely with businesses to understand their workflows, identify opportunities for automation, and develop custom software that fits their specific requirements. Our solutions are designed to improve productivity, simplify operations, and provide businesses with greater control over their processes and data.</p>
            </section>

            <section class="article-section" id="solutions">
              <div class="section-kicker">Tailored digital solutions</div>
              <h2>Custom Software Solutions Built Around Your Business</h2>
              <p>Every organization has different processes, teams, and operational challenges. Our custom software development services help businesses replace disconnected tools and manual workflows with centralized digital systems.</p>
              <p>We can develop business management platforms, CRM solutions, ERP systems, employee management software, workflow automation systems, reporting dashboards, customer portals, and other custom applications designed around your specific business requirements.</p>
              <div class="feature-panel mt-4">
                <div class="row align-items-start g-3">
                  <div class="col-md-6">
                    <div class="feature-icon"><i class="bi bi-grid-1x2"></i></div>
                    <h3 class="mt-0">Software shaped to fit</h3>
                    <p class="mb-0">Bring your essential tools, processes, and information together in a system designed for the way your organization works.</p>
                  </div>
                  <div class="col-md-6">
                    <div class="solution-grid mt-0">
                      <div class="solution-item"><i class="bi bi-check-circle"></i>CRM & ERP platforms</div>
                      <div class="solution-item"><i class="bi bi-check-circle"></i>Business management</div>
                      <div class="solution-item"><i class="bi bi-check-circle"></i>Employee systems</div>
                      <div class="solution-item"><i class="bi bi-check-circle"></i>Customer portals</div>
                      <div class="solution-item"><i class="bi bi-check-circle"></i>Reporting dashboards</div>
                      <div class="solution-item"><i class="bi bi-check-circle"></i>Workflow automation</div>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <section class="article-section">
              <div class="section-kicker">Work smarter</div>
              <h2>Automate Business Processes with Custom Software</h2>
              <p>Manual processes can consume valuable time and create unnecessary errors as a business grows. Custom software can automate repetitive tasks, connect different departments, centralize information, and provide real-time visibility into business operations.</p>
              <p>Arabinfotec develops automation-focused software that helps businesses streamline workflows, reduce operational complexity, and allow teams to focus on more valuable activities.</p>
            </section>

            <section class="article-section" id="process">
              <div class="section-kicker">From idea to implementation</div>
              <h2>Our Custom Software Development Process</h2>
              <p>We begin by understanding your business, existing workflows, challenges, and objectives. Our team then analyzes the requirements and creates a clear software roadmap before moving into UI/UX design and development.</p>
              <p>Once the core system is built, we conduct extensive testing to ensure functionality, security, performance, and reliability. After deployment, we continue to provide technical support, maintenance, and enhancements as your business requirements evolve.</p>
            </section>

            <section class="article-section">
              <div class="product-cta d-md-flex align-items-center justify-content-between gap-4">
                <div>
                  <h2 class="text-white mb-2">Explore Our Software Products</h2>
                  <p>Discover digital products designed to help businesses work smarter.</p>
                </div>
                <a href="#lead-form" class="btn btn-light mt-3 mt-md-0 fw-bold" style="color:#51418f;white-space:nowrap;">Explore Products <i class="bi bi-arrow-up-right ms-1"></i></a>
              </div>
              <div class="mt-4 p-4 border rounded-3 d-flex align-items-center gap-3">
                <div class="feature-icon mb-0 flex-shrink-0"><i class="bi bi-box-seam"></i></div>
                <div>
                  <h3 class="mt-0 mb-1">Product Name & Logo</h3>
                  <p class="mb-0">Add your featured software product name, logo, short description, and product page link here.</p>
                </div>
              </div>
            </section>

            <section id="faq" class="article-section">
              <div class="section-kicker">Helpful answers</div>
              <h2>Frequently Asked Questions</h2>
              <div class="accordion mt-4" id="faqAccordion">
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">1. How do I choose the right custom software development company in Dubai?</button></h3>
                  <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion"><div class="accordion-body">Look for a software development company with relevant industry experience, a strong portfolio, technical expertise, and a clear understanding of your business requirements. The right partner should be able to develop secure, scalable software that integrates with your existing systems and supports your long-term business goals.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">2. What is custom software development and how can it benefit my business?</button></h3>
                  <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Custom software development involves creating software specifically around your business processes and requirements. It can help automate repetitive tasks, centralize information, improve operational efficiency, reduce manual errors, and provide features that may not be available in off-the-shelf software.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">3. How much does custom software development cost in Dubai?</button></h3>
                  <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">The cost of custom software development depends on the project's complexity, features, number of users, integrations, technology requirements, security needs, and development timeline. A customized quotation can be prepared after understanding your specific business requirements.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">4. How long does it take to develop custom business software?</button></h3>
                  <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Development time depends on the scope and complexity of the software. A smaller business application may take several weeks, while a larger enterprise solution with multiple modules, integrations, and user roles may require several months.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">5. What types of custom software can you develop?</button></h3>
                  <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Custom software can be developed for many business requirements, including CRM systems, ERP solutions, business management platforms, employee management systems, inventory systems, workflow automation, customer portals, reporting dashboards, booking platforms, and industry-specific business applications.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">6. Can custom software automate our business processes?</button></h3>
                  <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes. Custom software can automate repetitive processes such as approvals, data entry, reporting, notifications, order management, employee workflows, customer management, and other operational activities. This can help businesses save time and improve productivity.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">7. Can custom software integrate with our existing business systems?</button></h3>
                  <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes. Custom software can integrate with existing CRM, ERP, accounting, payment, inventory, logistics, communication, and other business systems through APIs and other integration technologies. This helps businesses connect different tools and centralize important information.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">8. Is custom software suitable for small and medium-sized businesses?</button></h3>
                  <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes. Custom software can be useful for SMEs that have specific workflows or operational challenges that cannot be effectively handled by generic software. A solution can be developed around the most important business requirements and expanded as the company grows.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">9. Can you develop cloud-based business software?</button></h3>
                  <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes. Cloud-based software can allow authorized users to securely access business systems from different locations and devices. It can also support centralized data management, scalability, collaboration, backups, and remote operations.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">10. Is custom software scalable as my business grows?</button></h3>
                  <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes. Scalability can be considered during the architecture and development stages. A properly designed system can accommodate additional users, features, data, integrations, and business processes as your organization expands.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq11">11. Do you provide software maintenance and support after development?</button></h3>
                  <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes. Ongoing support can include security updates, bug fixes, performance optimization, technical assistance, system maintenance, feature enhancements, and future development to keep the software aligned with your changing business requirements.</div></div>
                </div>
                <div class="accordion-item faq-item">
                  <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq12">12. Why choose Arabinfotec for custom software development in Dubai?</button></h3>
                  <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Arabinfotec develops software around specific business requirements rather than forcing businesses to adapt their workflows to generic systems. Our approach combines business understanding, modern development technologies, scalable architecture, and ongoing support to create practical software solutions designed for long-term business growth.</div></div>
                </div>
              </div>
            </section>
          </div>

          <aside class="col-lg-4">
            <div class="sidebar-sticky" style="position:sticky;top:105px;">
              <div class="sidebar-card">
                <h3>Our Services</h3>
                <p class="text-secondary small mb-2">Explore more ways Arabinfotec can support your digital growth.</p>
                <a class="service-link" href="#"><span>UI/UX Design</span><i class="bi bi-arrow-up-right"></i></a>
                <a class="service-link" href="#"><span>Custom Software Development</span><i class="bi bi-arrow-up-right"></i></a>
                <a class="service-link" href="#"><span>E-Commerce Solutions</span><i class="bi bi-arrow-up-right"></i></a>
                <a class="service-link" href="#"><span>Automation & Integrations</span><i class="bi bi-arrow-up-right"></i></a>
                <a class="service-link" href="#"><span>Digital Growth</span><i class="bi bi-arrow-up-right"></i></a>
                <a href="#" class="btn btn-outline-brand w-100 mt-4">View All Services <i class="bi bi-arrow-right ms-1"></i></a>
              </div>

              <div class="sidebar-card" id="lead-form">
                <div class="section-kicker mb-2">Let's talk</div>
                <h3>Tell Us About Your Project</h3>
                <p class="text-secondary small">Share a few details and our team can get back to you to discuss your requirements.</p>
                <form action="send-inquiry.php" method="post" data-ait-service-form novalidate>
                  <input type="text" name="hp_name" style="display:none;" tabindex="-1" autocomplete="off" aria-hidden="true">
                  <input type="hidden" name="form_loaded_at" value="">
                  <input type="hidden" name="ad_source" value="">
                  <input type="hidden" name="sourcetag" value="">
                  <input type="hidden" name="utm_campaign" value="">
                  <input type="hidden" name="recaptcha_token" value="">
                  <div class="mb-3"><label class="form-label" for="name">Your Name *</label><input class="form-control" id="name" name="name" type="text" placeholder="Enter your name" required></div>
                  <div class="mb-3"><label class="form-label" for="email">Email Address *</label><input class="form-control" id="email" name="email" type="email" placeholder="name@company.com" required></div>
                  <div class="mb-3"><label class="form-label" for="phone">Phone Number</label><input class="form-control" id="phone" name="phone" type="tel" placeholder="+971"></div>
                  <div class="mb-3"><label class="form-label" for="service">Service Required</label>
                    <select class="form-select" id="service" name="service">
                      <option value="">Select a service</option><option>Custom Software Development</option><option>CRM / ERP Development</option><option>Workflow Automation</option><option>UI/UX Design</option><option>Other</option>
                    </select>
                  </div>
                  <div class="mb-3"><label class="form-label" for="message">Project Details *</label><textarea class="form-control" id="message" name="message" rows="4" placeholder="Tell us about your requirements..." required></textarea></div>
                  <div class="mb-3">
                    <div class="g-recaptcha" data-sitekey="6LcCZQYuAAAAAHFKJV_GCiQ_ilGN7hGUOPWwwnQy"></div>
                    <div class="invalid-feedback d-block ait-captcha-error" style="font-size:12.5px;font-weight:600;"></div>
                  </div>
                  <button class="btn btn-brand w-100" type="submit">Submit Enquiry <i class="bi bi-send ms-2"></i></button>
                  <div class="ait-form-status mt-2 small fw-semibold" role="status" aria-live="polite"></div>
                  <p class="small text-secondary mt-3 mb-0"><i class="bi bi-lock me-1"></i>Your information will only be used to respond to your enquiry.</p>
                </form>
              </div>
              
            </div>
          </aside>
        </div>
      </div>
    </section>

    <section class="process-wrap section-pad" id="process">
      <div class="container">
        <div class="process-heading text-center">
          <div class="section-kicker">A clear path forward</div>
          <h2 class="section-title">From Discovery to Ongoing Support</h2>
          <p class="section-lead mx-auto">A thoughtful, step-by-step approach keeps your business goals and user needs at the centre — from the first conversation through launch and beyond.</p>
        </div>

        <div class="process-track">
          <div class="process-step">
            <div class="process-step-top"><span class="step-number">01</span><i class="bi bi-chat-square-text step-icon"></i></div>
            <h3>Discovery</h3>
            <p>Understand your business, goals, existing workflows, and challenges.</p>
          </div>
          <div class="process-step">
            <div class="process-step-top"><span class="step-number">02</span><i class="bi bi-clipboard-data step-icon"></i></div>
            <h3>Requirement Analysis</h3>
            <p>Define the features, user roles, integrations, and technical needs.</p>
          </div>
          <div class="process-step">
            <div class="process-step-top"><span class="step-number">03</span><i class="bi bi-map step-icon"></i></div>
            <h3>Planning</h3>
            <p>Build a clear roadmap, scope, and delivery plan for the solution.</p>
          </div>
          <div class="process-step">
            <div class="process-step-top"><span class="step-number">04</span><i class="bi bi-palette step-icon"></i></div>
            <h3>UI/UX Design</h3>
            <p>Shape intuitive user journeys and interfaces around your team.</p>
          </div>
          <div class="process-step">
            <div class="process-step-top"><span class="step-number">05</span><i class="bi bi-code-slash step-icon"></i></div>
            <h3>Development</h3>
            <p>Build and connect the software modules to the agreed requirements.</p>
          </div>
          <div class="process-step">
            <div class="process-step-top"><span class="step-number">06</span><i class="bi bi-shield-check step-icon"></i></div>
            <h3>Testing</h3>
            <p>Check functionality, security, performance, and reliability.</p>
          </div>
          <div class="process-step">
            <div class="process-step-top"><span class="step-number">07</span><i class="bi bi-rocket-takeoff step-icon"></i></div>
            <h3>Deployment</h3>
            <p>Prepare the system and launch it for your business users.</p>
          </div>
          <div class="process-step">
            <div class="process-step-top"><span class="step-number">08</span><i class="bi bi-headset step-icon"></i></div>
            <h3>Support</h3>
            <p>Maintain, improve, and adapt the software as your business evolves.</p>
          </div>
        </div>

       
      </div>
    </section>

    <section class="section-pad">
      <div class="container">
        <div class="product-cta d-lg-flex align-items-center justify-content-between gap-4">
          <div><div class="eyebrow text-white-50">Have a project in mind?</div><h2 class="text-white mt-2 mb-2">Let's build a solution that works for your business.</h2><p>Talk to Arabinfotec about your software requirements and business goals.</p></div>
          <a href="#lead-form" class="btn btn-light fw-bold mt-3 mt-lg-0" style="color:#51418f;white-space:nowrap;">Get in Touch <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
      </div>
    </section>
<?php
require_once __DIR__ . '/includes/footer.php';
?>
