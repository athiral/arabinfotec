<?php
$page_title = 'Web Design Company in Dubai, UAE | Arabinfotec';
$page_description = 'Arabinfotec is a web design company in Dubai, UAE, creating responsive, SEO-ready websites that support business growth.';
$body_data_page = 'web-development';

$extra_head = <<<'HTML'
<link href="https://fonts.googleapis.com" rel="preconnect"/>
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&amp;family=Manrope:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
  <style>
   :root{--ink:#172238;--muted:#667085;--purple:#51418b;--pink:#b65c88;--pale:#f6f5fa;--line:#e9e7ef}
    *{box-sizing:border-box}
    body{font-family:"DM Sans",sans-serif;color:var(--ink);line-height:1.7;background:#fff}
    h1,h2,h3,h4,.brand{font-family:Manrope,sans-serif;letter-spacing:-.035em}
    a{text-decoration:none}
    .site-header{background:rgba(255,255,255,.96);border-bottom:1px solid #f0eef4}
    .navbar{padding:17px 0}
    .navbar-brand img{width:235px;height:auto;display:block}
    .nav-link{font-size:14px;font-weight:600;color:#344054!important;margin:0 9px}
    .nav-link:hover{color:var(--purple)!important}
    .btn-brand{background:linear-gradient(105deg,var(--pink),var(--purple));border:0;color:#fff;padding:13px 23px;border-radius:7px;font-weight:700;box-shadow:0 9px 22px rgba(81,65,139,.18)}
    .btn-brand:hover{color:#fff;transform:translateY(-2px);box-shadow:0 12px 25px rgba(81,65,139,.24)}
    .hero{position:relative;overflow:hidden;padding:92px 0 88px;background:radial-gradient(circle at 88% 12%,rgba(182,92,136,.15),transparent 29%),radial-gradient(circle at 7% 95%,rgba(81,65,139,.12),transparent 28%),linear-gradient(135deg,#fbfaff,#f5f3fa)}
 
    .eyebrow{display:inline-flex;align-items:center;gap:9px;color:var(--purple);font-size:12px;font-weight:800;letter-spacing:.13em;text-transform:uppercase}
    .eyebrow:before{content:"";width:25px;height:2px;background:var(--pink)}
    .hero h1{font-size:clamp(2.45rem,5vw,4.35rem);font-weight:800;line-height:1.12;max-width:100%;margin:20px 0}

    .hero h1 span{background:linear-gradient(100deg,var(--pink),var(--purple));-webkit-background-clip:text;background-clip:text;color:transparent}

    .hero-lead{font-size:clamp(1.05rem,1.5vw,1.25rem);font-weight:600;max-width:100%;color:#35415a;line-height:1.55}

    .hero-copy{max-width:80%;color:var(--muted);font-size:16px}
    .hero-meta{display:flex;flex-wrap:wrap;gap:20px;margin-top:28px;color:#596477;font-size:16px;font-weight:600}
    .hero-meta i{color:var(--purple);margin-right:7px; font-size: 20px; font-weight: bold;}
    .section-pad{padding:82px 0}
    .section-kicker{font-size:12px;text-transform:uppercase;letter-spacing:.15em;color:var(--pink);font-weight:800}
    .section-title{font-weight:800;font-size:clamp(1.9rem,3.4vw,2.8rem);line-height:1.2;margin:12px 0 18px}
    .section-copy{color:var(--muted);font-size:16px}
    .intro-card{height:100%;padding:34px;border:1px solid var(--line);border-radius:16px;background:#fff;box-shadow:0 15px 45px rgba(31,26,56,.045)}
    .intro-icon{width:52px;height:52px;border-radius:14px;display:grid;place-items:center;background:#f2eef9;color:var(--purple);font-size:23px;margin-bottom:22px}
    .intro-card h3{font-size:19px;font-weight:800;margin-bottom:12px}
    .why-section{background:#fff;}
    .why-panel{padding:42px;border-radius:18px;background:#fff;border:1px solid var(--line);height:100%}
    .why-panel p{color:var(--muted)}
    .check-list{list-style:none;padding:0;margin:25px 0 0}
    .check-list li{display:flex;gap:12px;margin:13px 0;color:#344054;font-weight:600}
    .check-list i{color:#9b568d;font-size:18px}
    .stat-box{padding:25px;border-radius:14px;background:linear-gradient(140deg,#51418b,#765a9d);color:#fff;margin-bottom:14px}
    .stat-box strong{display:block;font:800 30px Manrope,sans-serif}
    .stat-box span{font-size:13px;color:rgba(255,255,255,.8)}
    .clients{padding:54px 0;background:#fcfcfc;}
    .client-heading{text-align:center;margin-bottom:28px}
    .client-heading h2{font-size:23px;font-weight:800}
    .client-heading p{font-size:14px;color:var(--muted);margin:5px 0 0}
    .logo-placeholder{height:78px;border:1px dashed #d9d5e3;border-radius:10px;display:grid;place-items:center;color:#8a8498;font-size:12px;font-weight:700;letter-spacing:.08em;background:#fcfbfd}
    .faq-section{background:#faf9fc}
    .accordion-item{border:1px solid var(--line)!important;border-radius:10px!important;margin-bottom:12px;overflow:hidden;background:#fff}
    .accordion-button{font-weight:700;color:var(--ink);padding:20px 22px;box-shadow:none!important;background:#fff!important}
    .accordion-button:not(.collapsed){color:var(--purple)}
    .accordion-button:after{background-size:15px}
    .accordion-body{color:var(--muted);padding:0 22px 22px;font-size:15px}
    .contact-section{padding:78px 0;background:#211d35;color:#fff;position:relative;overflow:hidden}   
    .contact-section .section-title{color:#fff}
    .contact-section p{color:#c5c1d2}
    .contact-card{background:#fff;color:var(--ink);border-radius:15px;padding:28px;position:relative;box-shadow:0 20px 50px rgba(0,0,0,.16)}
    .form-control,.form-select{padding:13px 14px;border:1px solid #e5e2eb;border-radius:7px;font-size:14px}
    .form-control:focus,.form-select:focus{border-color:#9b85c0;box-shadow:0 0 0 .2rem rgba(81,65,139,.1)}
    .contact-card label{font-size:13px;font-weight:700;margin-bottom:7px}
    @media(max-width:991.98px){.navbar-collapse{padding-top:15px}.nav-link{margin:5px 0}.hero{padding:70px 0}.section-pad{padding:65px 0}}
    @media(max-width:575.98px){.navbar-brand img{width:195px}.hero{padding:58px 0}.hero h1{font-size:2.5rem}.section-pad{padding:55px 0}.intro-card,.why-panel{padding:25px}.contact-card{padding:22px}.hero-meta{gap:12px}}
  </style>
<style>
header a, footer.global-footer a, .brochure-modal-overlay a { color: inherit; text-decoration: none !important; }
header a:hover, footer.global-footer a:hover { color: #a83c73; }
header nav { display: flex; gap: 36px; }
.hero { min-height: 0; }
</style>
HTML;

$extra_scripts = <<<'HTML'
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
  </script>
  <script>
   var yEl = document.getElementById('year'); if (yEl) yEl.textContent = new Date().getFullYear();
  </script>
  <script src="service-forms.js?v=1.1"></script>
HTML;

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="container position-relative" style="z-index:1">
     <span class="eyebrow">
      Digital experiences that move business forward
     </span>
     <h1>
      Web Design Company
      <span>
       in Dubai, UAE
      </span>
     </h1>
     <p class="hero-lead">
      Build a Website That Represents Your Brand, Engages Your Audience, and Drives Business Growth.
     </p>
     <p class="hero-copy mt-3">
      Your website is often the first interaction customers have with your business, making it one of your most valuable digital assets. At Arabinfotec, we design and develop professional websites that are visually engaging, mobile responsive, SEO-ready, and built to support your business goals. Whether you're a startup, SME, or enterprise, our team creates custom web solutions that strengthen your online presence and help turn visitors into customers.
     </p>
     <div class="hero-meta">
      <span>
       <i class="bi bi-phone">
       </i>
       Mobile responsive
      </span>
      <span>
       <i class="bi bi-search">
       </i>
       SEO-ready structure
      </span>
      <span>
       <i class="bi bi-speedometer2">
       </i>
       Performance focused
      </span>
     </div>
    </div>
   </section>




   <section class="section-pad why-section" id="why-us">
    <div class="container">
     <div class="row g-4 align-items-stretch">
      <div class="col-lg-7">
       <div class="why-panel">
        <span class="section-kicker">
         Make the right digital choice
        </span>
        <h2 class="section-title">
         Looking for One of the Best Website Design Companies in Dubai?
        </h2>
        <p>
         Choosing the right website design company is one of the most important decisions for your business. Your website should do more than look attractive &mdash; it should represent your brand, build trust, and help convert visitors into customers.
        </p>
        <p class="mb-0">
         At Arabinfotec, we combine creative design, modern development practices, and SEO-friendly strategies to create websites that are fast, responsive, and built for long-term business growth. Whether you're launching a new business or redesigning an existing website, our team delivers solutions tailored to your goals and your audience.
        </p>
        <ul class="check-list">
         <li>
          <i class="bi bi-check-circle-fill">
          </i>
          Custom designs aligned with your business goals
         </li>
         <li>
          <i class="bi bi-check-circle-fill">
          </i>
          Responsive layouts and user-friendly navigation
         </li>
         <li>
          <i class="bi bi-check-circle-fill">
          </i>
          SEO-conscious development and clean structure
         </li>
         <li>
          <i class="bi bi-check-circle-fill">
          </i>
          Support for your next stage of digital growth
         </li>
        </ul>
       </div>
      </div>
      <div class="col-lg-5 d-flex flex-column justify-content-center">
       <div class="stat-box">
        <strong>
         01
        </strong>
        <span>
         Understand your brand, audience, and objectives
        </span>
       </div>
       <div class="stat-box">
        <strong>
         02
        </strong>
        <span>
         Design an engaging and intuitive experience
        </span>
       </div>
       <div class="stat-box mb-0">
        <strong>
         03
        </strong>
        <span>
         Develop, test, launch, and help you grow
        </span>
       </div>
      </div>
     </div>
    </div>
   </section>


 



   <section class="section-pad faq-section" id="faq">
    <div class="container">
     <div class="text-center mb-5">
      <span class="section-kicker">
       Have questions?
      </span>
      <h2 class="section-title">
       Frequently Asked Questions
      </h2>
      <p class="section-copy mx-auto" style="max-width:620px">
       Helpful answers to common questions about professional website design and development in Dubai.
      </p>
     </div>
     <div class="row justify-content-center">
      <div class="col-lg-10">
       <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq1" aria-expanded="true" class="accordion-button" data-bs-target="#faq1" data-bs-toggle="collapse" type="button">
           1. How do I choose the best website design company in Dubai?
          </button>
         </h3>
         <div class="accordion-collapse collapse show" data-bs-parent="#faqAccordion" id="faq1">
          <div class="accordion-body">
           Choosing the right website design company depends on experience, portfolio, technical expertise, SEO knowledge, and post-launch support. Look for a company that understands your business goals and delivers responsive, SEO-friendly websites that provide a great user experience and long-term value.
          </div>
         </div>
        </div>
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq2" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#faq2" data-bs-toggle="collapse" type="button">
           2. Why does my business need a professional website in Dubai?
          </button>
         </h3>
         <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq2">
          <div class="accordion-body">
           A professional website helps businesses build credibility, reach more customers, generate leads, and establish a strong online presence. In today's competitive market, a well-designed website is essential for attracting potential customers and supporting digital marketing efforts.
          </div>
         </div>
        </div>
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq3" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#faq3" data-bs-toggle="collapse" type="button">
           3. How much does website design cost in Dubai?
          </button>
         </h3>
         <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq3">
          <div class="accordion-body">
           Website design costs vary depending on the project's scope, features, design complexity, and functionality. Whether you need a corporate website, an e-commerce platform, or a custom web solution, the investment should align with your business goals and future growth.
          </div>
         </div>
        </div>
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq4" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#faq4" data-bs-toggle="collapse" type="button">
           4. How long does it take to develop a professional website?
          </button>
         </h3>
         <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq4">
          <div class="accordion-body">
           The development timeline depends on the website's size and complexity. A standard business website may take 2&ndash;6 weeks, while custom websites with advanced features require additional planning, development, and testing.
          </div>
         </div>
        </div>
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq5" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#faq5" data-bs-toggle="collapse" type="button">
           5. What makes a website SEO-friendly?
          </button>
         </h3>
         <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq5">
          <div class="accordion-body">
           An SEO-friendly website includes responsive design, fast loading speed, optimized page structure, clean code, mobile compatibility, proper heading hierarchy, meta tags, image optimization, and user-friendly navigation. These factors help search engines understand your website and improve its visibility.
          </div>
         </div>
        </div>
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq6" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#faq6" data-bs-toggle="collapse" type="button">
           6. Do responsive websites rank better on Google?
          </button>
         </h3>
         <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq6">
          <div class="accordion-body">
           Google prioritizes mobile-friendly websites because most users browse on smartphones and tablets. Responsive websites provide a better user experience across all devices, improve engagement, and support better search engine performance.
          </div>
         </div>
        </div>
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq7" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#faq7" data-bs-toggle="collapse" type="button">
           7. Can you redesign my existing business website?
          </button>
         </h3>
         <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq7">
          <div class="accordion-body">
           Yes. Website redesign services improve design, performance, usability, and functionality while preserving valuable content and enhancing your online presence. A redesign can also help improve SEO and conversion rates.
          </div>
         </div>
        </div>
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq8" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#faq8" data-bs-toggle="collapse" type="button">
           8. Why is website speed important for SEO?
          </button>
         </h3>
         <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq8">
          <div class="accordion-body">
           Website speed affects both user experience and search engine rankings. Faster websites reduce bounce rates, improve engagement, and provide a better browsing experience, making them more likely to perform well in search results.
          </div>
         </div>
        </div>
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq9" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#faq9" data-bs-toggle="collapse" type="button">
           9. What industries do you provide website design services for?
          </button>
         </h3>
         <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq9">
          <div class="accordion-body">
           Professional website design services can be tailored for healthcare, real estate, logistics, education, hospitality, retail, manufacturing, finance, construction, and many other industries. Every website should reflect the unique goals and requirements of the business it represents.
          </div>
         </div>
        </div>
        <div class="accordion-item">
         <h3 class="accordion-header">
          <button aria-controls="faq10" aria-expanded="false" class="accordion-button collapsed" data-bs-target="#faq10" data-bs-toggle="collapse" type="button">
           10. Why choose Arabinfotec as your website design company in Dubai?
          </button>
         </h3>
         <div class="accordion-collapse collapse" data-bs-parent="#faqAccordion" id="faq10">
          <div class="accordion-body">
           Arabinfotec develops responsive, SEO-ready, and conversion-focused websites tailored to business objectives. By combining creative design, modern development technologies, and ongoing support, we help businesses establish a strong digital presence and achieve sustainable online growth.
          </div>
         </div>
        </div>
       </div>
      </div>
     </div>
    </div>
   </section>
   <section class="contact-section" id="contact">
    <div class="container position-relative" style="z-index:1">
     <div class="row g-5 align-items-center">
      <div class="col-lg-5">
       <span class="eyebrow" style="color:#d9c9ef">
        Let's build something great
       </span>
       <h2 class="section-title mt-3">
        Ready to create a website that moves your business forward?
       </h2>
       <p>
        Tell us a little about your project. Our team will get in touch to understand your requirements and discuss the next steps.
       </p>
       <a class="btn btn-outline-light rounded-2 px-4 py-3 mt-2" href="services.html">
        Explore Our Services
        <i class="bi bi-arrow-up-right ms-2">
        </i>
       </a>
      </div>
      <div class="col-lg-6 offset-lg-1">
       <div class="contact-card">
        <h3 class="fw-bold mb-1">
         Tell us about your project
        </h3>
        <p class="small text-secondary mb-4">
         Share your details and we'll contact you.
        </p>
        <form action="send-inquiry.php" method="post" data-ait-service-form novalidate>
         <input type="text" name="hp_name" style="display:none;" tabindex="-1" autocomplete="off" aria-hidden="true"/>
         <input type="hidden" name="form_loaded_at" value=""/>
         <input type="hidden" name="ad_source" value=""/>
         <input type="hidden" name="sourcetag" value=""/>
         <input type="hidden" name="utm_campaign" value=""/>
         <input type="hidden" name="recaptcha_token" value=""/>
         <div class="row g-3">
          <div class="col-md-6">
           <label for="name">
            Your name
           </label>
           <input class="form-control" id="name" name="name" placeholder="Full name" required="" type="text"/>
          </div>
          <div class="col-md-6">
           <label for="email">
            Email address
           </label>
           <input class="form-control" id="email" name="email" placeholder="name@company.com" required="" type="email"/>
          </div>
          <div class="col-md-6">
           <label for="phone">
            Phone number
           </label>
           <input class="form-control" id="phone" name="phone" placeholder="+971" type="tel"/>
          </div>
          <div class="col-md-6">
           <label for="service">
            Service interested in
           </label>
           <select class="form-select" id="service" name="service">
            <option value="">
             Select a service
            </option>
            <option>
             Website Design
            </option>
            <option>
             Website Development
            </option>
            <option>
             E-commerce Website
            </option>
            <option>
             Website Redesign
            </option>
            <option>
             Other
            </option>
           </select>
          </div>
          <div class="col-12">
           <label for="message">
            Project details
           </label>
           <textarea class="form-control" id="message" name="message" placeholder="Tell us about your project..." rows="4"></textarea>
          </div>
          <div class="col-12">
           <div class="g-recaptcha" data-sitekey="6LcCZQYuAAAAAHFKJV_GCiQ_ilGN7hGUOPWwwnQy" style="margin: 6px 0;"></div>
           <div class="invalid-feedback d-block ait-captcha-error" style="font-size:12.5px;font-weight:600;"></div>
          </div>
          <div class="col-12">
           <button class="btn btn-brand w-100" type="submit">
            Send Enquiry
            <i class="bi bi-arrow-right ms-2">
            </i>
           </button>
           <div class="ait-form-status mt-2 small fw-semibold" role="status" aria-live="polite"></div>
          </div>
         </div>
        </form>
       </div>
      </div>
     </div>
    </div>
   </section>
<?php
require_once __DIR__ . '/includes/footer.php';
?>
