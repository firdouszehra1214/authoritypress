
<!DOCTYPE html>
<html lang="en">

<head>
   	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.webp">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <link rel="canonical" href="ghostwriting.php">
<title>Professional Book Ghostwriting Services | Authority Press Publishing</title>
<meta name="description" content="Authority Press Publishing offers expert ghostwriting services including book strategy, audience research, title analysis, manuscript development, research, and citation sourcing. Transform your idea into a published book.">

<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    img { max-width: 100%; height: auto; display: block; }

    /* ── Buttons ── */
    .btn {
        position: relative; display: inline-flex; align-items: center; justify-content: center;
        overflow: hidden; padding: 16px 56px; font-weight: 500; text-decoration: none;
        text-transform: uppercase; font-size: 14px; letter-spacing: 1px; transition: border-radius 0.5s;
        cursor: pointer; border: none;
    }
    .btn:hover { border-radius: 0 30px 0 0; }
    .btn-gold { background: #bf9c2f; color: #fff; }
    .btn-outline { background: transparent; border: 2px solid #fff; color: #fff; }
    .btn-dark { background: #191D21; color: #fff; }
    .btn .corner {
        position: absolute; right: 0; top: 0; width: 0; height: 0;
        border-radius: 4px; transition: all 0.5s; margin-right: -16px; margin-top: -16px;
    }
    .btn-gold .corner, .btn-outline .corner { background: #fff; box-shadow: 0 3.2px 0 0 rgba(0,0,0,0.3); }
    .btn-dark .corner { background: #bf9c2f; box-shadow: 0 3.2px 0 0 rgba(0,0,0,0.3); }
    .btn:hover .corner { width: 24px; height: 24px; margin-right: 0; margin-top: 0; }

    /* ── Layout helpers ── */
    .container { max-width: 1280px; margin: 0 auto; padding: 0 20px; }
    .section { padding: 80px 0; }
    .section-sm { padding: 60px 0; }

    /* ── Typography ── */
    .section-eyebrow {
        display: inline-block; font-size: 13px; font-weight: 600; letter-spacing: 3px;
        text-transform: uppercase; color: #bf9c2f; margin-bottom: 14px;
    }
    .section-title {
        font-size: 38px; font-weight: 700; line-height: 1.15; color: #191D21; margin-bottom: 20px;
    }
    .section-title-white { color: #fff; }
    .section-body { font-size: 16px; color: #4a5568; line-height: 1.75; margin-bottom: 16px; }
    .section-body-white { color: rgba(255,255,255,0.85); }
    .gold-bar { width: 52px; height: 3px; background: #bf9c2f; margin-bottom: 20px; border-radius: 2px; }
    .gold-bar-center { margin-left: auto; margin-right: auto; }

    /* ── Stats bar ── */
    .stats-bar { background: #191D21; padding: 32px 0; }
    .stats-grid { display: flex; flex-wrap: wrap; justify-content: space-around; gap: 24px; }
    .stat-item { text-align: center; }
    .stat-number { font-size: 40px; font-weight: 700; color: #bf9c2f; line-height: 1; }
    .stat-label { font-size: 14px; color: rgba(255,255,255,0.7); margin-top: 6px; }

    /* ── Alternating service sections ── */
    .service-section { padding: 80px 0; }
    .service-section:nth-child(even) { background: #f7f5f0; }
    .service-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; }
    .service-grid.reversed { direction: rtl; }
    .service-grid.reversed > * { direction: ltr; }
    .service-img-wrap {
        position: relative; border-radius: 16px; overflow: hidden;
    }
    .service-img-wrap img { width: 100%; height: 380px; object-fit: cover; border-radius: 16px; }
    .service-img-wrap .img-badge {
        position: absolute; bottom: 24px; left: 24px;
        background: #bf9c2f; color: #fff; padding: 10px 22px;
        font-size: 13px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase;
        border-radius: 4px;
    }
    .service-number {
        font-size: 80px; font-weight: 800; color: #f0ece0; line-height: 1;
        margin-bottom: -20px; display: block;
    }
    .service-content .gold-bar { margin-bottom: 16px; }

    /* ── Process section ── */
    .process-section {
        background: #191D21;
        padding: 80px 0;
    }
    .process-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-top: 48px; }
    .process-card {
        background: rgba(255,255,255,0.05); border: 1px solid rgba(191,156,47,0.3);
        border-radius: 12px; padding: 32px 24px; text-align: center;
        transition: background 0.3s, border-color 0.3s;
    }
    .process-card:hover { background: rgba(191,156,47,0.1); border-color: #bf9c2f; }
    .process-card-number {
        font-size: 52px; font-weight: 800; color: #bf9c2f; line-height: 1; margin-bottom: 12px;
    }
    .process-card-title { font-size: 20px; font-weight: 700; color: #fff; margin-bottom: 12px; }
    .process-card-desc { font-size: 14px; color: rgba(255,255,255,0.65); line-height: 1.7; }

    /* ── CTA banner ── */
    .cta-banner {
        background: linear-gradient(135deg, #bf9c2f 0%, #d4af37 50%, #9a7c20 100%);
        padding: 80px 0; text-align: center;
    }
    .cta-banner h2 { font-size: 48px; font-weight: 700; color: #fff; margin-bottom: 16px; line-height: 1.2; }
    .cta-banner p { font-size: 18px; color: rgba(255,255,255,0.9); margin-bottom: 36px; max-width: 600px; margin-left: auto; margin-right: auto; }

    /* ── Responsive ── */
    @media (max-width: 900px) {
        .service-grid { grid-template-columns: 1fr; gap: 32px; }
        .service-grid.reversed { direction: ltr; }
        .section-title { font-size: 28px; }
        .process-grid { grid-template-columns: 1fr 1fr; }
        .cta-banner h2 { font-size: 32px; }
        .service-img-wrap img { height: 260px; }
        .section { padding: 56px 0; }
        .service-number { font-size: 56px; }
    }
    @media (max-width: 560px) {
        .process-grid { grid-template-columns: 1fr; }
        .btn { padding: 14px 32px; }
        .stats-grid { gap: 32px; }
        .stat-number { font-size: 32px; }
        .cta-banner h2 { font-size: 26px; }
    }
</style>
<?php
    require_once 'includes/header.php';
    ?><div>
    <div class="bg-[url(assets/images/ghostwriting-banner.webp)] bg-no-repeat bg-[length:100%_100%]">
        <div class="max-w-7xl mx-auto 2xl:px-0 px-2">
            <div class="grid grid-cols-12">
                <div class="col-span-12">
                  
                        <?php
    require_once 'includes/header-nav.php';
    ?>
        <div class="max-w-7xl mx-auto 2xl:px-0 px-2">
            <div class="grid grid-cols-12 items-center gap-4">
                <div class="lg:col-span-7 col-span-12">
                    <div class="">
                        <h1 class="sm:text-[38px] text-[32px] lg:text-[48px] bold leading-[1.1] lg:mb-6 mb-3 text-[#fff] capitalize">
                            Expert Ghostwriting Services That Bring Your Story To Life
                        </h1>
                        <p class="mb-4 text-[#fff] sm:text-[16px] text-[14px]">
                            From the first spark of an idea to a fully polished manuscript, Authority Press Publishing provides comprehensive ghostwriting and book development services. Our team of award-winning editors, bestselling ghostwriters, and publishing strategists works alongside you every step of the way.</p>
                        <p class="mb-6 text-[#fff] sm:text-[16px] text-[14px]">
                            Whether you're a first-time author or an established expert, we tailor our approach to your vision — ensuring your book reflects your voice, resonates with your audience, and stands out in the market.</p>
                        <a aria-label="get-started" class="group relative inline-flex items-center justify-start overflow-hidden rounded-[0px] bg-[#bf9c2f] md:px-14 px-8 py-4 font-medium transition-all hover:rounded-tr-[30px] transition-all duration-500 ease-in-out" href="javascript:;" onclick="openModal('popup-global')">
                            <span class="absolute right-0 top-0 inline-block h-0 w-0 group-hover:w-6 shadow-[0px_3.2px_0px_0px_rgba(0,0,0,0.3)] group-hover:h-6 rounded bg-[#fff] transition-all duration-500 ease-in-out group-hover:mr-0 group-hover:mt-0 -mr-4 -mt-4">
                            </span>
                            <span class="relative w-full text-white uppercase">Get Started Today</span>
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 col-span-12">
                    <img alt="ghostwriting-img" src="assets/images/ghostwriting-img.webp" class="w-8/12 md:w-10/12 mx-auto">
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Stats Bar -->
<div class="stats-bar">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number">500+</div>
                <div class="stat-label">Books Published</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">15+</div>
                <div class="stat-label">Years of Experience</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Client Satisfaction</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">#1</div>
                <div class="stat-label">NYT Bestselling Writers</div>
            </div>
        </div>
    </div>
</div>

<!-- ====== SERVICE 1: Book Strategy & Concept Development ====== -->
<div class="service-section">
    <div class="container">
        <div class="service-grid">
            <div class="service-img-wrap">
                <img src="assets/images/approch-img.webp" alt="Book Strategy and Concept Development">
                <div class="img-badge">Strategy & Concept</div>
            </div>
            <div class="service-content">
                <span class="service-number">01</span>
                <div class="gold-bar"></div>
                <span class="section-eyebrow">Where It All Begins</span>
                <h2 class="section-title">Book Strategy &amp; Concept Development</h2>
                <p class="section-body">A strong book begins with a well-defined concept. Our book strategy and concept development service helps authors transform their ideas into a clear and compelling book vision. We evaluate your topic, refine the message, and develop a strategic framework that ensures your book communicates its purpose effectively.</p>
                <p class="section-body">This process helps authors create books that are both meaningful and marketable while establishing authority in their field.</p>
                <a aria-label="start-your-strategy" class="btn btn-gold" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="corner"></span>
                    <span>Start Your Strategy</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ====== SERVICE 2: Audience Research ====== -->
<div class="service-section">
    <div class="container">
        <div class="service-grid reversed">
            <div class="service-img-wrap">
                <img src="assets/images/audience-img.webp" alt="Audience Research for Authors" onerror="this.src='assets/images/service-audience.png'">
                <div class="img-badge">Know Your Readers</div>
            </div>
            <div class="service-content">
                <span class="service-number">02</span>
                <div class="gold-bar"></div>
                <span class="section-eyebrow">Reader Intelligence</span>
                <h2 class="section-title">Audience Research for Authors</h2>
                <p class="section-body">Understanding your readers is essential for creating a successful book. Our audience research services help identify the ideal readers for your book, including their interests, needs, and expectations.</p>
                <p class="section-body">By analyzing reader behavior and market trends, we help ensure your content speaks directly to the audience most likely to engage with your book. This approach improves reader engagement, strengthens your book marketing strategies, and drives overall publishing success.</p>
                <a aria-label="research-my-audience" class="btn btn-gold" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="corner"></span>
                    <span>Research My Audience</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ====== SERVICE 3: Competitive Title Brainstorming ====== -->
<div class="service-section">
    <div class="container">
        <div class="service-grid">
            <div class="service-img-wrap">
                <img src="assets/images/service-title.png" alt="Competitive Title Brainstorming and Analysis">
                <div class="img-badge">Stand Out In Market</div>
            </div>
            <div class="service-content">
                <span class="service-number">03</span>
                <div class="gold-bar"></div>
                <span class="section-eyebrow">Title That Sells</span>
                <h2 class="section-title">Competitive Title Brainstorming &amp; Analysis</h2>
                <p class="section-body">A strong title can significantly influence a book's visibility and success. Our competitive title brainstorming and analysis service focuses on identifying powerful, market-relevant titles that attract readers while standing out in competitive book categories.</p>
                <p class="section-body">We conduct market research and competitor analysis to ensure your book title is unique, memorable, and aligned with current publishing trends.</p>
                <a aria-label="find-my-title" class="btn btn-gold" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="corner"></span>
                    <span>Find My Title</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ====== SERVICE 4: Subtitle Optimization ====== -->
<div class="service-section">
    <div class="container">
        <div class="service-grid reversed">
            <div class="service-img-wrap">
                <img src="assets/images/service-strategy.png" alt="Subtitle Optimization">
                <div class="img-badge">Boost Discoverability</div>
            </div>
            <div class="service-content">
                <span class="service-number">04</span>
                <div class="gold-bar"></div>
                <span class="section-eyebrow">Discoverability</span>
                <h2 class="section-title">Subtitle Optimization</h2>
                <p class="section-body">A well-crafted subtitle can improve both discoverability and reader interest. Our subtitle optimization service helps authors create subtitles that clearly communicate the value of their book while incorporating relevant keywords for better online visibility.</p>
                <p class="section-body">This process helps strengthen your book's positioning on online bookstores and improves its ability to attract the right readers — turning browsers into buyers.</p>
                <a aria-label="optimize-my-subtitle" class="btn btn-gold" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="corner"></span>
                    <span>Optimize My Subtitle</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ====== PROCESS SECTION ====== -->
<div class="process-section">
    <div class="container">
        <div style="text-align:center; max-width:700px; margin:0 auto;">
            <span class="section-eyebrow">Our Process</span>
            <h2 class="section-title section-title-white">How We Build Your Book From The Ground Up</h2>
            <p class="section-body section-body-white">Every successful book starts with structure. Our manuscript development process moves seamlessly from outline to chapter to final draft.</p>
        </div>
        <div class="process-grid">
            <div class="process-card">
                <div class="process-card-number">01</div>
                <div class="process-card-title">Discovery Call</div>
                <p class="process-card-desc">We learn about your book idea, target audience, goals, and publishing timeline to design your custom plan.</p>
            </div>
            <div class="process-card">
                <div class="process-card-number">02</div>
                <div class="process-card-title">Strategy & Outline</div>
                <p class="process-card-desc">We develop your book strategy, define the structure, and create a chapter-by-chapter outline for approval.</p>
            </div>
            <div class="process-card">
                <div class="process-card-number">03</div>
                <div class="process-card-title">Writing & Feedback</div>
                <p class="process-card-desc">Our ghostwriters craft your manuscript in rounds, with dedicated editorial feedback at every stage.</p>
            </div>
            <div class="process-card">
                <div class="process-card-number">04</div>
                <div class="process-card-title">Publish & Launch</div>
                <p class="process-card-desc">Your polished manuscript is ready for publishing — we guide you through every step to a successful launch.</p>
            </div>
        </div>
    </div>
</div>

<!-- ====== SERVICE 5: Book Outline & Structure ====== -->
<div class="service-section">
    <div class="container">
        <div class="service-grid">
            <div class="service-img-wrap">
                <img src="assets/images/service-outline.png" alt="Book Outline and Structure Creation">
                <div class="img-badge">Build The Blueprint</div>
            </div>
            <div class="service-content">
                <span class="service-number">05</span>
                <div class="gold-bar"></div>
                <span class="section-eyebrow">Structure & Flow</span>
                <h2 class="section-title">Book Outline &amp; Structure Creation</h2>
                <p class="section-body">A clear structure is essential for writing a strong and engaging book. Our book outlining and structure creation service helps authors organize their ideas into a logical and reader-friendly format.</p>
                <p class="section-body">We develop a comprehensive outline that defines the flow of the book, identifies key topics, and ensures that each section contributes to the overall message of the manuscript.</p>
                <a aria-label="create-my-outline" class="btn btn-gold" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="corner"></span>
                    <span>Create My Outline</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ====== SERVICE 6: Chapter Development & Feedback ====== -->
<div class="service-section">
    <div class="container">
        <div class="service-grid reversed">
            <div class="service-img-wrap">
                <img src="assets/images/journey-book.webp" alt="Chapter Organization, Development and Feedback">
                <div class="img-badge">Refine Every Chapter</div>
            </div>
            <div class="service-content">
                <span class="service-number">06</span>
                <div class="gold-bar"></div>
                <span class="section-eyebrow">Editorial Excellence</span>
                <h2 class="section-title">Chapter Organization, Development &amp; Feedback</h2>
                <p class="section-body">Our chapter development and editorial feedback services help refine each section of your manuscript to ensure clarity, coherence, and impact. We assist authors in organizing chapters effectively while providing constructive feedback to improve the overall narrative and structure.</p>
                <p class="section-body">This collaborative process helps authors strengthen their content while maintaining their unique voice and perspective throughout every page.</p>
                <a aria-label="develop-my-chapters" class="btn btn-gold" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="corner"></span>
                    <span>Develop My Chapters</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ====== SERVICE 7: Research & Fact Checking ====== -->
<div class="service-section">
    <div class="container">
        <div class="service-grid">
            <div class="service-img-wrap">
                <img src="assets/images/service-research.png" alt="Research and Fact Checking">
                <div class="img-badge">Verified & Credible</div>
            </div>
            <div class="service-content">
                <span class="service-number">07</span>
                <div class="gold-bar"></div>
                <span class="section-eyebrow">Accuracy First</span>
                <h2 class="section-title">Research &amp; Fact Checking</h2>
                <p class="section-body">Accuracy and credibility are essential for any professional publication. Our research and fact-checking services ensure that all information presented in your book is reliable, verified, and well-supported.</p>
                <p class="section-body">We conduct detailed research to validate claims, statistics, and references — ensuring your book maintains a high standard of accuracy and professionalism that readers and reviewers can trust.</p>
                <a aria-label="verify-my-content" class="btn btn-gold" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="corner"></span>
                    <span>Verify My Content</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ====== SERVICE 8: Citation Sourcing ====== -->
<div class="service-section">
    <div class="container">
        <div class="service-grid reversed">
            <div class="service-img-wrap">
                <img src="assets/images/service-citation.png" alt="Citation Sourcing">
                <div class="img-badge">Authority & Integrity</div>
            </div>
            <div class="service-content">
                <span class="service-number">08</span>
                <div class="gold-bar"></div>
                <span class="section-eyebrow">Source with Confidence</span>
                <h2 class="section-title">Citation Sourcing</h2>
                <p class="section-body">Proper citations add credibility and authority to your work. Our citation sourcing services help authors identify and include reliable references that support the information presented in their books.</p>
                <p class="section-body">We assist in locating credible sources, academic references, and supporting materials to strengthen the integrity of your manuscript and enhance its professional quality — giving your work the authority it deserves.</p>
                <a aria-label="source-my-citations" class="btn btn-gold" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="corner"></span>
                    <span>Source My Citations</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ====== CTA BANNER ====== -->
<div class="cta-banner">
    <div class="container">
        <h2>Ready To Write Your Book?</h2>
        <p>Let our team of bestselling ghostwriters, editors, and publishing strategists bring your vision to life. Your story deserves to be told — and told brilliantly.</p>
        <a aria-label="get-a-free-consultation" class="btn btn-outline" href="javascript:;" onclick="openModal('popup-global')" style="border-color:#fff; color:#fff; margin-right:16px; margin-bottom:12px;">
            <span class="corner"></span>
            <span>Get A Free Consultation</span>
        </a>
        <a aria-label="explore-more" class="btn btn-dark" href="javascript:;" onclick="openModal('popup-global')" style="margin-bottom:12px;">
            <span class="corner"></span>
            <span>Explore More</span>
        </a>
    </div>
</div>

<!-- ====== CONTACT FORM ====== -->
<div class="bg-[#bf9c2f]">
    <div class="lg:pt-20 pt-16 relative max-w-[2000px] mx-auto">
        <div class="max-w-7xl mx-auto relative z-[1] 2xl:px-0 px-2">
            <div class="grid grid-cols-12 items-center gap-5">
                <div class="md:col-span-6 col-span-12">
                    <div class="flex flex-col">
                        <div class="">
                            <p class="lg:text-[36px] text-[28px] bold leading-[1.1] lg:mb-6 mb-3 text-[#fff] sm:text-[16px] text-[14px] lg:max-w-[500px] capitalize">
                                Get In Touch With Us!
                            </p>
                            <p class="text-[#fff] mb-4 sm:text-[16px] text-[14px]">
                                We are just a click away. Fill out this simple form to connect now!
                            </p>
                        </div>
                        <div class="lg:pt-10 pt-5">
                            <p class="lg:text-[20px] text-[16px] bold leading-[1.1] mb-3 md:mb-10 text-[#fff] lg:max-w-[500px] capitalize">
                                Stay connected
                            </p>
                           <div class="flex flex-row gap-x-3 items-center max-w-[200px]">
                                
                                <a aria-label="" href="">
                                    <img alt="twitter" src="assets/images/twitter.webp" class="">
                                </a>
                                <a aria-label="" href="# ">
                                    <img alt="facebook" src="assets/images/facebook.webp" class="">
                                </a>
                                <a aria-label="" href="#">
                                    <img alt="instagiram" src="assets/images/instagiram.webp" class="">
                                </a>
                                <a aria-label="" href="#">
                                    <img alt="linkedin" src="assets/images/linkedin.webp" class="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-6 col-span-12">
                    <form action="send.php" class="validate-form-1 w-full md:px-14 md:py-10" method="post">
                        <div class="grid grid-cols-12">
                            <div class="col-span-12 mb-5">
                                <input class="h-[50px] w-full text-[#fff] required bg-transparent border-b border-[#fff] placeholder:text-white" name="name" placeholder="Full Name" type="text" required="">
                            </div>
                            <div class="col-span-12 mb-5">
                                <input class="mr-2 h-[50px] w-full text-[#fff] required bg-transparent border-b border-[#fff] placeholder:text-white" name="email" placeholder="Email Address" type="email" required="">
                            </div>
                            <div class="col-span-12 mb-5">
                                <input class="phone-input  h-[50px] w-full text-[#fff] required bg-transparent border-b border-[#fff] placeholder:text-white" name="phone_number" placeholder="Phone Number" type="tel" required="">
                            </div>
                            <div class="col-span-12 mb-5">
                                <input class="h-[80px] w-full text-[#fff] bg-transparent border-b border-[#fff] placeholder:text-white" name="message" placeholder="Message" type="text">
                            </div>
                            <div class="col-span-12">
                                <div class="d-none">
    <div class="ip2locfields">
        <input type="hidden" name="ip2loc_ip" value="" class="ip2loc_ip">
        <input type="hidden" name="ip2loc_isp" value="" class="ip2loc_isp">
        <input type="hidden" name="ip2loc_org" value="" class="ip2loc_org">
        <input type="hidden" name="ip2loc_country" value="" class="ip2loc_country">
        <input type="hidden" name="ip2loc_region" value="" class="ip2loc_region">
        <input type="hidden" name="ip2loc_city" value="" class="ip2loc_city">
        <input type="hidden" name="landing_page" value="https://AuthorityPressPublishing.com/ghostwriting">
        <input type="hidden" name="server_ip" value=''>
        <input type="hidden" name="referrer_url" value="">
        <input type="hidden" name="campaign_name" value="">
        <input type="hidden" name="campaign_email" value="">
        <input type="hidden" name="source" value="">
        <input type="hidden" name="campaign_category" value="">
        <input type="hidden" name="campaign_country" value="">
        <input type="hidden" name="campaign_phone" value="">
        <input type="hidden" name="campaign_offer" value="">
    </div>
    <input type="hidden" name="package_name" value="Get A Quote">
    <input type="hidden" name="lead_amount" value="0">
</div>                                <button aria-label="submit-form" class="group relative inline-flex items-center justify-center overflow-hidden rounded-[0px] bg-[#fff] px-14 py-3 w-full inline-block hover:rounded-tr-[30px] transition-all duration-500 ease-in-out" type="submit">
                                    <span class="absolute right-0 top-0 inline-block h-0 w-0 group-hover:w-6 shadow-[0px_3.2px_0px_0px_rgba(0,0,0,0.3)] group-hover:h-6 rounded bg-[#bf9c2f] transition-all duration-500 ease-in-out group-hover:mr-0 group-hover:mt-0 -mr-4 -mt-4">
                                    </span>
                                    <span class="relative  text-[#000] inline-block text-[14px] tracking-[2px] uppercase">
                                        Submit Form</span>
                                </button>
                            </div>
                        </div>
                    </form>                </div>
                        </div>
        </div>
       
    </div>
</div>
<?php
    require_once 'includes/footer.php';
    ?>
</body>
</html>