
<!DOCTYPE html>
<html lang="en">

<head>
   	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.webp">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <link rel="canonical" href="audiobook.php">
<title>    </title>
<meta name="description" content="   ">
<style>
       *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #232C35; line-height: 1.6; }
        img { max-width: 100%; height: auto; display: block; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 16px; }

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
        .btn-white { background: #fff; color: #000; }
        .btn .corner {
            position: absolute; right: 0; top: 0; width: 0; height: 0;
            border-radius: 4px; transition: all 0.5s; margin-right: -16px; margin-top: -16px;
        }
        .btn-gold .corner, .btn-outline .corner { background: #fff; box-shadow: 0 3.2px 0 0 rgba(0,0,0,0.3); }
        .btn-white .corner { background: #bf9c2f; box-shadow: 0 3.2px 0 0 rgba(0,0,0,0.3); }
        .btn:hover .corner { width: 24px; height: 24px; margin-right: 0; margin-top: 0; }

        /* ── Section spacing ── */
        .section { padding: 64px 0; }
        .section-heading { font-size: 36px; font-weight: 700; line-height: 1.1; margin-bottom: 24px; color: #191D21; }
        .text-body { font-size: 16px; color: #232C35; margin-bottom: 16px; }

        /* ── Hero ── */
        .hero {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 80px 0 60px;
        }
        .hero-grid { display: flex; align-items: center; gap: 32px; }
        .hero-text { flex: 7; }
        .hero-img { flex: 5; }
        .hero-img img { width: 80%; margin: 0 auto; }
        .hero h1 { font-size: 45px; font-weight: 700; line-height: 1.1; margin-bottom: 24px; color: #fff; }
        .hero h1 span { display: block; }
        .hero p { color: #fff; font-size: 16px; margin-bottom: 16px; }
        .hero .btn { margin-top: 8px; }

        /* ── Narration ── */
        .narration-grid { display: flex; align-items: center; gap: 32px; }
        .narration-text { flex: 6; }
        .narration-img { flex: 6; }

        /* ── Voice Casting ── */
        .voice-casting { text-align: center; }
        .voice-casting .section-heading { color: #191D21; }
        .voice-casting .desc { max-width: 850px; margin: 0 auto 24px; font-size: 16px; color: #232C35; }
        .cards-row { display: flex; gap: 24px; margin-top: 40px; }
        .card {
            flex: 1; background: #bf9c2f; border-radius: 17px; padding: 32px 16px;
            color: #fff; text-align: center;
        }
        .card-number { font-size: 35px; font-weight: 700; }
        .card-title { font-size: 28px; font-weight: 700; margin: 8px 0; }
        .card-desc { font-size: 16px; }

        /* ── Studio CTA ── */
        .studio-cta {
            background: linear-gradient(135deg, #0a0a1a 0%, #1a1a3e 50%, #0a1628 100%);
            text-align: center; padding: 80px 0;
        }
        .studio-cta .heading { font-size: 60px; font-weight: 700; color: #fff; line-height: 1.2; margin-bottom: 32px; max-width: 850px; margin-left: auto; margin-right: auto; }
        .studio-cta p { color: #fff; max-width: 750px; margin: 0 auto 24px; font-size: 16px; }

        /* ── Editing ── */
        .editing-grid { display: flex; align-items: center; gap: 32px; }
        .editing-img { flex: 6; position: relative; }
        .editing-img .accent {
            position: absolute; bottom: 0; left: 0; width: 100%; height: 45%;
            background: #bf9c2f; z-index: 0; border-radius: 0;
        }
        .editing-img img { position: relative; z-index: 1; margin: 0 auto; }
        .editing-text { flex: 6; }

        /* ── Distribution ── */
        .distribution {
            background: url('assets/images/audiobook-distribution-bg.jpg') center/cover no-repeat;
            position: relative;
            padding: 80px 0;
        }
        .distribution::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.65);
        }
        .distribution .container { position: relative; z-index: 1; }
        .distribution .section-heading { text-align: center; color: #fff; }
        .distribution .text-body { max-width: 850px; margin-left: auto; margin-right: auto; text-align: center; color: rgba(255,255,255,0.85); }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .hero-grid, .narration-grid, .editing-grid { flex-direction: column; }
            .hero h1 { font-size: 32px; }
            .hero { padding: 40px 0; }
            .section { padding: 40px 0; }
            .cards-row { flex-direction: column; }
            .studio-cta .heading { font-size: 28px; }
            .card-number { font-size: 30px; }
            .card-title { font-size: 22px; }
            .btn { padding: 16px 32px; }
            .editing-img .accent { display: none; }
            .section-heading { font-size: 28px; }
        }

    </style>
<?php
    require_once 'includes/header.php';
    ?><div>
    <div class="bg-[url(assets/images/audio-book-banner.webp)] bg-no-repeat bg-[length:100%_100%]">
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
                        <h1 class="sm:text-[38px] text-[32px] lg:text-[45px] bold leading-[1.1] lg:mb-6 mb-3 text-[#fff] sm:text-[16px] text-[14px] capitalize">
                            Professional Audiobook 
                            <span class="">
                                Production Services</span>
                        </h1>
                        <p class="mb-4 text-[#fff] sm:text-[16px] text-[14px]">
                            At Authority Press Publishing, we provide complete audiobook production services for authors, publishers, and entrepreneurs who want to convert their books into engaging audio experiences. Our team handles every stage of the process—from professional audiobook narration and voice casting to studio recording, editing, mastering, and global distribution.</p>
                        <p class="mb-6 text-[#fff] sm:text-[16px] text-[14px]">
                            With the growing demand for audiobooks, turning your manuscript into a high-quality audiobook allows you to reach a wider audience and connect with listeners who prefer audio content. Our goal is to produce audiobooks that meet industry standards and perform well on major audiobook platforms.
                        </p>
                        <a aria-label="explore-more" class="group relative inline-flex items-center justify-start overflow-hidden rounded-[0px] bg-[#bf9c2f] md:px-14 px-8 py-4 font-medium transition-all hover:rounded-tr-[30px] transition-all duration-500 ease-in-out" href="javascript:;" onclick="openModal('popup-global')">
                            <span class="absolute right-0 top-0 inline-block h-0 w-0 group-hover:w-6 shadow-[0px_3.2px_0px_0px_rgba(0,0,0,0.3)] group-hover:h-6 rounded bg-[#fff] transition-all duration-500 ease-in-out group-hover:mr-0 group-hover:mt-0 -mr-4 -mt-4">
                            </span>
                            <span class="relative w-full text-white uppercase">Explore More</span>
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 col-span-12">
                    <img alt="audio-book-img" src="assets/images/audio-book-img.webp" class="w-8/12 md:w-10/12 mx-auto">
                </div>
            </div>
        </div>
    </div>
</div>
<div class=" lg:py-16 py-10">
    <div class="max-w-7xl mx-auto 2xl:px-0 px-2">
        <div class="grid grid-cols-12 items-center lg:gap-8 gap-5">
            <div class="lg:col-span-6 col-span-12">
                <p class="lg:text-[36px] text-[28px] bold leading-[1.1] lg:mb-6 mb-3 text-[#191D21] capitalize max-w-[550px]">
                    Audiobook Narration Services</p>
                <p class="text-[#232C35] sm:text-[16px] text-[14px]">
                   Our professional audiobook narration services are designed to bring your book to life through clear, expressive, and engaging storytelling. A skilled narrator can significantly enhance the listener's experience by conveying the tone, emotions, and message of your book.</p>
                <p class="mb-6 text-[#232C35] sm:text-[16px] text-[14px]">
                    At Authority Press Publishing, we work with experienced narrators who specialize in various genres including fiction, non-fiction, educational books, memoirs, and business titles. Our narrators ensure that your audiobook sounds natural, immersive, and professionally delivered from start to finish.</p>
                <a aria-label="explore-more" class="group relative inline-flex items-center justify-start overflow-hidden rounded-[0px] bg-[#bf9c2f] md:px-14 px-8 py-4 font-medium transition-all hover:rounded-tr-[30px] transition-all duration-500 ease-in-out" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="absolute right-0 top-0 inline-block h-0 w-0 group-hover:w-6 shadow-[0px_3.2px_0px_0px_rgba(0,0,0,0.3)] group-hover:h-6 rounded bg-[#fff] transition-all duration-500 ease-in-out group-hover:mr-0 group-hover:mt-0 -mr-4 -mt-4">
                    </span>
                    <span class="relative w-full text-white uppercase">Explore More</span>
                </a>
            </div>
            <div class="lg:col-span-6 col-span-12">
                <img alt="audience-img" src="assets/images/audience-img.webp" class="mx-auto">
            </div>
        </div>
    </div>
</div>
<div class="lg:py-16 py-10">
    <div class="max-w-7xl mx-auto 2xl:px-0 px-2">
        <div class="grid grid-cols-12 items-center lg:gap-8 gap-5">
            <div class="col-span-12 text-center">
                <p class="lg:text-[36px] text-[28px] bold leading-[1.1] lg:mb-6 mb-3 text-[#191D21]">
                    Professional Voice Casting
                </p>
                <p class="text-[#232C35] lg:mb-6 mb-3 max-w-[850px] mx-auto sm:text-[16px] text-[14px]">
                    Selecting the right voice is a crucial part of successful audiobook production. Our voice casting service helps match your book with the most suitable narrator based on the tone, genre, and target audience of your content.</p>
<p class="text-[#232C35] lg:mb-6 mb-3 max-w-[850px] mx-auto sm:text-[16px] text-[14px]">
                    We provide access to a network of talented voice artists so you can choose the voice that best represents your story and brand. Whether your book requires a warm storytelling tone, a professional instructional voice, or a dramatic narration style, we ensure the final selection perfectly fits your audiobook project.</p>
            </div>
            <div class="lg:col-span-3 sm:col-span-6 col-span-12 text-center h-full">
                <a aria-label="01narrationchoose-your-narrator.-from-gilbert,-multi-cast,-duet-narration,-full-cast-and-more." href="javascript:;">
                    <div class="bg-[#bf9c2f] py-8 px-4 py-6 h-full rounded-[17px]">
                        <p class="text-[#fff] bold md:text-[35px] text-[30px]">01</p>
                        <p class="text-[#fff] bold md:text-[28px] text-[22px] my-2">Narration</p>
                        <p class="text-[#fff] sm:text-[16px] text-[14px]">
                            Choose your narrator. From Gilbert, multi cast, duet narration, full cast and more.</p>
                    </div>
                </a>
            </div>
            <div class="lg:col-span-3 sm:col-span-6 col-span-12 text-center h-full">
                <a aria-label="02productionour-expert-team-ensures-audio-book-files-are-prepared-in-accordance-with-distribution-specifications" href="javascript:;">
                    <div class="bg-[#bf9c2f] py-8 px-4 py-6 h-full rounded-[17px]">
                        <p class="text-[#fff] bold md:text-[35px] text-[30px]">02</p>
                        <p class="text-[#fff] bold md:text-[28px] text-[22px] my-2">Production</p>
                        <p class="text-[#fff] sm:text-[16px] text-[14px]">
                            Our expert team ensures audio book files are prepared in accordance with distribution
                            specifications</p>
                    </div>
                </a>
            </div>
            <div class="lg:col-span-3 sm:col-span-6 col-span-12 text-center h-full">
                <a aria-label="03distributedistribution-is-done-on-over-50-platforms-including-audible,-apple-books,-apple-music,-and-more" href="javascript:;">
                    <div class="bg-[#bf9c2f] py-8 px-4 py-6 h-full rounded-[17px]">
                        <p class="text-[#fff] bold md:text-[35px] text-[30px]">03</p>
                        <p class="text-[#fff] bold md:text-[28px] text-[22px] my-2">Distribute</p>
                        <p class="text-[#fff] sm:text-[16px] text-[14px]">
                            Distribution is done on over 50 platforms including Audible, Apple Books, Apple Music, and
                            more</p>
                    </div>
                </a>
            </div>
            <div class="lg:col-span-3 sm:col-span-6 col-span-12 text-center h-full">
                <a aria-label="04monetisekeep-80%-of-the-royalties-on-every-sale-plus-with-authors-direct,-you’re-able-to-sell-directly-to-your-fans" href="javascript:;">
                    <div class="bg-[#bf9c2f] py-8 px-4 py-6 h-full rounded-[17px]">
                        <p class="text-[#fff] bold md:text-[35px] text-[30px]">04</p>
                        <p class="text-[#fff] bold md:text-[28px] text-[22px] my-2">Monetise</p>
                        <p class="text-[#fff] sm:text-[16px] text-[14px]">
                            Keep 80% of the royalties on every sale plus with authors direct, you’re able to sell
                            directly to your fans</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
<div class="bg-[url(assets/images/youhave-bg-7.webp)] bg-no-repeat bg-cover lg:py-16 py-8">
    <div class="max-w-[1700px] ml-auto 2xl:mx-auto 2xl:px-0 lg:px-2 lg:pr-0 px-4">
        <div class="grid grid-cols-12 md:min-h-[400px] items-center justify-center">
            <div class="col-span-12 text-center">
                <p class="text-[#ffffff] lg:text-[60px] md:text-[55px] text-[28px] leading-[1.2] mb-4 lg:mb-8 bold max-w-[850px] mx-auto">
                    Studio Recording for Audiobooks </p>
                <p class="text-[#fff] mb-6 max-w-[750px] mx-auto sm:text-[16px] text-[14px]">
                    High-quality audio recording is essential for producing a professional audiobook. Our studio recording services use industry-standard equipment and controlled recording environments to ensure exceptional sound clarity and consistency.
During the recording process, we focus on voice performance, proper pacing, and audio quality so that your audiobook meets the technical requirements required by major audiobook platforms. This ensures your audiobook delivers a polished and enjoyable listening experience for audiences.
</p>
                <a aria-label="get-started" class="border-[2px] border-[#fff] group relative inline-flex items-center justify-start overflow-hidden rounded-[0px] bg-transparent md:px-14 px-8 py-4 font-medium transition-all hover:rounded-tr-[30px] transition-all duration-500 ease-in-out" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="absolute right-0 top-0 inline-block h-0 w-0 group-hover:w-6 shadow-[0px_3.2px_0px_0px_rgba(0,0,0,0.3)] group-hover:h-6 rounded bg-[#fff] transition-all duration-500 ease-in-out group-hover:mr-0 group-hover:mt-0 -mr-4 -mt-4">
                    </span>
                    <span class="relative w-full text-white uppercase"> Get Started</span>
                </a>
            </div>
        </div>
    </div>
</div>
<div class="lg:py-16 py-10 relative">
    <span class="absolute bottom-20 left-0 w-[47%] h-[45%] z-[-1] bg-[#bf9c2f] lg:block hidden"></span>
    <div class="max-w-7xl mx-auto 2xl:px-0 px-2">
        <div class="grid grid-cols-12 items-center lg:gap-8 gap-5">
            <div class="lg:col-span-6 col-span-12 relative">
                <span class="absolute bottom-0 w-full h-[30%] z-[-1] bg-[#B12130] lg:hidden block"></span>
                <img alt="reader" src="assets/images/reader.webp" class="mx-auto lg:mb-[16px]">
            </div>
            <div class="lg:col-span-6 col-span-12">
                <p class="lg:text-[36px] text-[28px] bold leading-[1.1] lg:mb-6 mb-3 text-[#191D21] capitalize">
                    Audiobook Editing & Mastering</p>
                <p class="lg:mb-12 mb-6 text-[#232C35] sm:text-[16px] text-[14px]">
                    After recording is completed, our team performs detailed audiobook editing and mastering to refine the audio and ensure professional sound quality. This process includes removing background noise, correcting pacing issues, balancing sound levels, and ensuring the audio meets platform standards.</p>
                <p class="mb-6 text-[#232C35] sm:text-[16px] text-[14px]">
                    Our editing and mastering process ensures your audiobook sounds smooth, clear, and consistent from beginning to end, providing listeners with a high-quality and distraction-free listening experience.
                </p>
                <a aria-label="explore-more" class="group relative inline-flex items-center justify-start overflow-hidden rounded-[0px] bg-[#bf9c2f] md:px-14 px-8 py-4 font-medium transition-all hover:rounded-tr-[30px] transition-all duration-500 ease-in-out" href="javascript:;" onclick="openModal('popup-global')">
                    <span class="absolute right-0 top-0 inline-block h-0 w-0 group-hover:w-6 shadow-[0px_3.2px_0px_0px_rgba(0,0,0,0.3)] group-hover:h-6 rounded bg-[#fff] transition-all duration-500 ease-in-out group-hover:mr-0 group-hover:mt-0 -mr-4 -mt-4">
                    </span>
                    <span class="relative w-full text-white uppercase">Explore More</span>
                </a>
            </div>
        </div>
    </div>

</div>

<section class="section distribution">
    <div class="container">
        <h2 class="section-heading">Audible &amp; ACX Audiobook Distribution</h2>
        <p class="text-body">Once your audiobook production is complete, we assist with audiobook distribution to major platforms including Audible and ACX.</p>
        <p class="text-body">Our team manages the formatting, quality checks, and submission process to ensure your audiobook meets platform requirements. This allows your audiobook to become available to millions of listeners worldwide through popular audiobook marketplaces and digital libraries.</p>
    </div>
</section>
<div class="lg:pb-16 pb-10">
    <div class="2xl:px-0 px-2">
        <div class="grid grid-cols-12">
            <div class="col-span-12">
                            </div>
        </div>
    </div>
</div>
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
        <input type="hidden" name="landing_page" value="https://AuthorityPressPublishing.com/audiobook">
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