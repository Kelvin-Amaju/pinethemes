<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Pine Agency — Web Development Agency</title>

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Styles-->
    <link rel="stylesheet" href="assets/css/pinethemes.css">

    <!-- FONTS: Clash Display (bold display) + Satoshi (body) + JetBrains Mono (code labels) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <!-- Clash Display via CDN -->
    <link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=clash-display@400,500,600,700&display=swap" />
    <!-- Satoshi via CDN -->
    <link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700&display=swap" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <style>

    </style>
</head>

<body>

    <!-- ═══════════ NAV ═══════════ -->
    <?php include "includes/nav.php"; ?>

    <!-- ═══════════ HERO ═══════════ -->
    <section class="hero">
        <div class="hero-aurora">
            <div class="aurora-blob"></div>
            <div class="aurora-blob"></div>
            <div class="aurora-blob"></div>
        </div>
        <div class="hero-grid"></div>
        <canvas id="particleCanvas"></canvas>

        <div class="hero-inner">
            <!-- LEFT -->
            <div class="hero-left">
                <div class="hero-pill" id="hp">
                    <div class="hero-pill-dot"></div>
                    <span class="hero-pill-text">Available for new projects — 2025</span>
                </div>

                <div class="hero-typed-wrap" id="ht">
                    <span class="hero-typed-label">We build →</span>
                    <span class="hero-typed" id="typedText"></span><span class="typed-cursor"></span>
                </div>

                <h1 class="hero-h1" id="hh1">
                    <span class="line-1">Websites That</span>
                    <span class="line-2">Win Clients.</span>
                    <span class="line-3">Code That Scales.</span>
                </h1>

                <p class="hero-sub" id="hs">
                    Devark Studio crafts high-performance websites, web apps, and digital experiences for ambitious brands — from Lagos to London.
                </p>

                <div class="hero-actions" id="ha">
                    <a href="#work" class="btn-primary">
                        View Our Work
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg>
                    </a>
                    <a href="templates.html" class="btn-ghost">Browse Templates</a>
                </div>

                <div class="hero-social-proof" id="hsp">
                    <div class="avatar-stack">
                        <div class="av" style="background:linear-gradient(135deg,#1A4FE0,#4F8EF7)">AO</div>
                        <div class="av" style="background:linear-gradient(135deg,#0D9488,#34D399)">MN</div>
                        <div class="av" style="background:linear-gradient(135deg,#7C3AED,#A78BFA)">JA</div>
                        <div class="av" style="background:linear-gradient(135deg,#DC2626,#F87171)">EK</div>
                    </div>
                    <div class="hero-sp-text">
                        Trusted by <strong>120+</strong> clients worldwide
                    </div>
                </div>
            </div>

            <!-- RIGHT: Mockup -->
            <div class="hero-right">
                <div class="hero-badge-float badge-tl">
                    <div class="hbf-icon">⚡</div>
                    <div>
                        <div class="hbf-label">PageSpeed Score</div>
                        <div class="hbf-value">98 / 100</div>
                    </div>
                </div>

                <div class="hero-mockup">
                    <div class="mockup-bar">
                        <div class="mockup-dot" style="background:#FF5F57"></div>
                        <div class="mockup-dot" style="background:#FEBC2E"></div>
                        <div class="mockup-dot" style="background:#28C840"></div>
                        <div class="mockup-url">devark.studio/client-project</div>
                    </div>
                    <div class="mockup-screen">
                        <div class="mockup-content">
                            <div class="mc-nav">
                                <div class="mc-nav-dot"></div>
                                <div class="mc-nav-dot active"></div>
                                <div class="mc-nav-dot"></div>
                                <div class="mc-nav-dot"></div>
                                <div style="flex:1"></div>
                                <div style="height:20px;width:70px;background:var(--blue);border-radius:5px;opacity:0.8"></div>
                            </div>
                            <div class="mc-hero-block">
                                <div class="mc-line title"></div>
                                <div class="mc-line sub"></div>
                                <div class="mc-line" style="width:40%"></div>
                                <div class="mc-btn"></div>
                            </div>
                            <div class="mc-cards">
                                <div class="mc-card">
                                    <div class="mc-line" style="background:var(--blue-light);opacity:0.4;height:6px;width:50%"></div>
                                    <div class="mc-line sm"></div>
                                    <div class="mc-line sm" style="width:60%"></div>
                                </div>
                                <div class="mc-card" style="background:rgba(26,79,224,0.1);border-color:rgba(26,79,224,0.2)">
                                    <div class="mc-line" style="background:var(--blue-light);opacity:0.6;height:6px;width:50%"></div>
                                    <div class="mc-line sm"></div>
                                    <div class="mc-line sm" style="width:70%"></div>
                                </div>
                                <div class="mc-card">
                                    <div class="mc-line" style="background:var(--blue-light);opacity:0.4;height:6px;width:50%"></div>
                                    <div class="mc-line sm"></div>
                                    <div class="mc-line sm" style="width:55%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="hero-badge-float badge-br">
                    <div class="hbf-icon">🚀</div>
                    <div>
                        <div class="hbf-label">Projects Shipped</div>
                        <div class="hbf-value">120+ Clients</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-scroll">
            <div class="scroll-mouse">
                <div class="scroll-wheel"></div>
            </div>
            Scroll
        </div>
    </section>

    <!-- ═══════════ MARQUEE ═══════════ -->
    <div class="marquee-wrap">
        <div class="marquee-track">
            <span class="marquee-item">Web Development<span class="sep">◆</span></span>
            <span class="marquee-item">UI/UX Design<span class="sep">◆</span></span>
            <span class="marquee-item">E-Commerce<span class="sep">◆</span></span>
            <span class="marquee-item">Next.js<span class="sep">◆</span></span>
            <span class="marquee-item">Laravel<span class="sep">◆</span></span>
            <span class="marquee-item">Mobile-First<span class="sep">◆</span></span>
            <span class="marquee-item">API Integration<span class="sep">◆</span></span>
            <span class="marquee-item">CMS Solutions<span class="sep">◆</span></span>
            <span class="marquee-item">Performance SEO<span class="sep">◆</span></span>
            <span class="marquee-item">Brand Identity<span class="sep">◆</span></span>
            <!-- duplicate for seamless loop -->
            <span class="marquee-item">Web Development<span class="sep">◆</span></span>
            <span class="marquee-item">UI/UX Design<span class="sep">◆</span></span>
            <span class="marquee-item">E-Commerce<span class="sep">◆</span></span>
            <span class="marquee-item">Next.js<span class="sep">◆</span></span>
            <span class="marquee-item">Laravel<span class="sep">◆</span></span>
            <span class="marquee-item">Mobile-First<span class="sep">◆</span></span>
            <span class="marquee-item">API Integration<span class="sep">◆</span></span>
            <span class="marquee-item">CMS Solutions<span class="sep">◆</span></span>
            <span class="marquee-item">Performance SEO<span class="sep">◆</span></span>
            <span class="marquee-item">Brand Identity<span class="sep">◆</span></span>
        </div>
    </div>

    <!-- ═══════════ STATS ═══════════ -->
    <section class="section-dark" style="padding-top:5rem;padding-bottom:5rem">
        <div class="container">
            <div class="stats-row reveal">
                <div class="stat-cell">
                    <div class="stat-number"><span class="stat-val" data-target="120">0</span><span class="stat-suf">+</span></div>
                    <div class="stat-label">Projects Delivered</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number"><span class="stat-val" data-target="8">0</span><span class="stat-suf">yr</span></div>
                    <div class="stat-label">Industry Experience</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number"><span class="stat-val" data-target="98">0</span><span class="stat-suf">%</span></div>
                    <div class="stat-label">Client Satisfaction</div>
                </div>
                <div class="stat-cell">
                    <div class="stat-number"><span class="stat-val" data-target="14">0</span><span class="stat-suf">+</span></div>
                    <div class="stat-label">Countries Served</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════ SERVICES ═══════════ -->
    <section class="section-mid" id="services">
        <div class="container">
            <div class="reveal" style="margin-bottom:3rem">
                <div class="eyebrow" style="margin-bottom:1rem">What We Do</div>
                <h2 style="font-family:'Clash Display',sans-serif;font-size:clamp(2rem,4vw,3rem);font-weight:700;letter-spacing:-0.03em;line-height:1.1;max-width:520px">
                    Every Service You Need to Win Online
                </h2>
            </div>
            <div class="services-grid">
                <div class="service-row reveal d1">
                    <div>
                        <div class="service-num">01</div>
                        <div class="service-name">UI / UX Design</div>
                    </div>
                    <div>
                        <div class="service-desc">Pixel-perfect interfaces built for conversion and usability. Every screen is designed to guide your users toward action.</div>
                        <div class="service-tags"><span class="service-tag">Figma</span><span class="service-tag">Prototyping</span><span class="service-tag">Design Systems</span></div>
                    </div>
                    <div class="service-arrow"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg></div>
                </div>
                <div class="service-row reveal d2">
                    <div>
                        <div class="service-num">02</div>
                        <div class="service-name">Web Development</div>
                    </div>
                    <div>
                        <div class="service-desc">Custom builds in Next.js, Laravel, and modern stacks. Fast, accessible, SEO-ready, and built to grow with your business.</div>
                        <div class="service-tags"><span class="service-tag">Next.js</span><span class="service-tag">Laravel</span><span class="service-tag">Tailwind</span></div>
                    </div>
                    <div class="service-arrow"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg></div>
                </div>
                <div class="service-row reveal d1">
                    <div>
                        <div class="service-num">03</div>
                        <div class="service-name">E-Commerce</div>
                    </div>
                    <div>
                        <div class="service-desc">Scalable online stores with seamless checkout, inventory management, and payment integrations that convert browsers into buyers.</div>
                        <div class="service-tags"><span class="service-tag">Stripe</span><span class="service-tag">WooCommerce</span><span class="service-tag">Shopify</span></div>
                    </div>
                    <div class="service-arrow"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg></div>
                </div>
                <div class="service-row reveal d2">
                    <div>
                        <div class="service-num">04</div>
                        <div class="service-name">Performance & SEO</div>
                    </div>
                    <div>
                        <div class="service-desc">Core Web Vitals optimization, technical SEO audits, CDN setup, and monitoring — because a fast site is a profitable site.</div>
                        <div class="service-tags"><span class="service-tag">Lighthouse</span><span class="service-tag">Analytics</span><span class="service-tag">CDN</span></div>
                    </div>
                    <div class="service-arrow"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 12h14M12 5l7 7-7 7" />
                        </svg></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════ WORK ═══════════ -->
    <section class="section-dark" id="work">
        <div class="container">
            <div class="reveal" style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:2.5rem;flex-wrap:wrap;gap:1rem">
                <div>
                    <div class="eyebrow" style="margin-bottom:1rem">Selected Work</div>
                    <h2 style="font-family:'Clash Display',sans-serif;font-size:clamp(2rem,4vw,3rem);font-weight:700;letter-spacing:-0.03em;line-height:1.1">Projects We're Proud Of</h2>
                </div>
                <a href="templates.html" class="btn-ghost" style="font-size:0.85rem">All Templates →</a>
            </div>

            <div class="work-bento">
                <!-- Big card -->
                <a href="template-single.html?id=1" class="wcard big">
                    <div class="wcard-img">
                        <div class="wcard-img-inner proj-vault">
                            <div class="proj-vault-inner">
                                <div class="proj-vault-logo">Vault</div>
                                <div class="proj-vault-sub">FINANCE PLATFORM</div>
                                <div class="proj-vault-bars">
                                    <div class="pvb"></div>
                                    <div class="pvb"></div>
                                    <div class="pvb"></div>
                                    <div class="pvb"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wcard-overlay">
                        <div class="wcard-cat">Fintech · Dashboard · 2024</div>
                        <div class="wcard-title">Vault Finance Platform</div>
                        <div class="wcard-sub">Full-stack dashboard with real-time analytics and user onboarding</div>
                        <div class="wcard-link">View Project <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5l7 7-7 7" />
                            </svg></div>
                    </div>
                </a>

                <!-- Small top -->
                <a href="template-single.html?id=7" class="wcard sm">
                    <div class="wcard-img">
                        <div class="wcard-img-inner proj-luminae">
                            <div class="proj-luminae-inner">
                                <div class="pli-header">Luminae</div>
                                <div class="pli-card">
                                    <div class="pli-dot" style="background:linear-gradient(135deg,#a78bfa,#7c3aed)"></div>
                                    <div class="pli-lines">
                                        <div class="pli-line" style="width:60%"></div>
                                        <div class="pli-line" style="width:80%"></div>
                                    </div>
                                </div>
                                <div class="pli-card">
                                    <div class="pli-dot" style="background:linear-gradient(135deg,#34d399,#059669)"></div>
                                    <div class="pli-lines">
                                        <div class="pli-line" style="width:50%"></div>
                                        <div class="pli-line" style="width:70%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wcard-overlay">
                        <div class="wcard-cat">E-Commerce · Skincare</div>
                        <div class="wcard-title">Luminae Beauty Store</div>
                        <div class="wcard-link">View Project <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5l7 7-7 7" />
                            </svg></div>
                    </div>
                </a>

                <!-- Small bottom -->
                <a href="template-single.html?id=1" class="wcard sm">
                    <div class="wcard-img">
                        <div class="wcard-img-inner proj-hire">
                            <div class="proj-hire-inner">
                                <div class="phi-title">Hire.ng</div>
                                <div class="phi-job active">
                                    <div class="phi-job-name">Senior Frontend Engineer</div>
                                    <div class="phi-job-meta">Remote · Full-time · $80k–$110k</div>
                                </div>
                                <div class="phi-job">
                                    <div class="phi-job-name">Product Designer</div>
                                    <div class="phi-job-meta">Lagos · Contract</div>
                                </div>
                                <div class="phi-job">
                                    <div class="phi-job-name">Backend Developer</div>
                                    <div class="phi-job-meta">Remote · Full-time</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="wcard-overlay">
                        <div class="wcard-cat">Portal · Recruitment</div>
                        <div class="wcard-title">Hire.ng Job Platform</div>
                        <div class="wcard-link">View Project <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5l7 7-7 7" />
                            </svg></div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- ═══════════ TECH STACK ═══════════ -->
    <section class="section-mid" style="padding-top:4rem;padding-bottom:4rem">
        <div class="container">
            <div class="reveal" style="text-align:center;margin-bottom:2.5rem">
                <div class="eyebrow" style="justify-content:center;margin-bottom:0.75rem">Our Stack</div>
                <h3 style="font-family:'Clash Display',sans-serif;font-size:1.3rem;font-weight:700;color:var(--muted)">Technologies we master</h3>
            </div>
            <div class="tech-scroll-outer">
                <div class="tech-scroll">
                    <div class="tech-pill-item"><span class="tech-icon">⚛️</span><span class="tech-name">React</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">▲</span><span class="tech-name">Next.js</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🐘</span><span class="tech-name">PHP / Laravel</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🎨</span><span class="tech-name">Tailwind CSS</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🏔️</span><span class="tech-name">Alpine.js</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🔥</span><span class="tech-name">GSAP</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🗄️</span><span class="tech-name">MySQL</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🟢</span><span class="tech-name">Node.js</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🔷</span><span class="tech-name">TypeScript</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🐋</span><span class="tech-name">Docker</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">☁️</span><span class="tech-name">Vercel</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">💳</span><span class="tech-name">Stripe</span></div>
                    <!-- duplicate -->
                    <div class="tech-pill-item"><span class="tech-icon">⚛️</span><span class="tech-name">React</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">▲</span><span class="tech-name">Next.js</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🐘</span><span class="tech-name">PHP / Laravel</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🎨</span><span class="tech-name">Tailwind CSS</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🏔️</span><span class="tech-name">Alpine.js</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🔥</span><span class="tech-name">GSAP</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🗄️</span><span class="tech-name">MySQL</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🟢</span><span class="tech-name">Node.js</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🔷</span><span class="tech-name">TypeScript</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">🐋</span><span class="tech-name">Docker</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">☁️</span><span class="tech-name">Vercel</span></div>
                    <div class="tech-pill-item"><span class="tech-icon">💳</span><span class="tech-name">Stripe</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════ PROCESS ═══════════ -->
    <section class="section-white">
        <div class="container">
            <div class="process-layout">
                <div class="process-left reveal">
                    <div class="eyebrow dark" style="margin-bottom:1rem">How We Work</div>
                    <h2 style="font-family:'Clash Display',sans-serif;font-size:clamp(2rem,3.5vw,2.8rem);font-weight:700;letter-spacing:-0.03em;color:var(--navy);line-height:1.1;margin-bottom:1.5rem">
                        A Clear Process.<br>Zero Surprises.
                    </h2>
                    <p style="color:#4A5568;font-size:0.95rem;line-height:1.75;max-width:380px">
                        From brief to launch, every phase is defined, communicated, and executed with precision. You always know where your project stands.
                    </p>
                    <div class="process-visual" style="margin-top:2.5rem">
                        <div class="pv-ring pv-ring-1"></div>
                        <div class="pv-ring pv-ring-2"></div>
                        <div class="pv-center" id="pvCenter">
                            <span class="pv-num" id="pvNum">01</span>
                            <span class="pv-label" id="pvLabel">Discovery</span>
                        </div>
                    </div>
                </div>
                <div class="process-right">
                    <div class="process-steps">
                        <div class="pstep reveal" data-step="01" data-label="Discovery">
                            <div class="pstep-num">01</div>
                            <div>
                                <div class="pstep-title">Discovery & Strategy</div>
                                <div class="pstep-desc">We deeply understand your goals, audience, and competitive landscape. Every decision from here is rooted in data and clarity.</div>
                            </div>
                        </div>
                        <div class="pstep reveal d1" data-step="02" data-label="Design">
                            <div class="pstep-num">02</div>
                            <div>
                                <div class="pstep-title">Design & Prototyping</div>
                                <div class="pstep-desc">High-fidelity wireframes and interactive prototypes in Figma. You approve every screen before a single line of code is written.</div>
                            </div>
                        </div>
                        <div class="pstep reveal d2" data-step="03" data-label="Development">
                            <div class="pstep-num">03</div>
                            <div>
                                <div class="pstep-title">Development & Testing</div>
                                <div class="pstep-desc">Agile sprints, daily commits, and rigorous QA across devices. We build in the open and keep you looped in the whole way.</div>
                            </div>
                        </div>
                        <div class="pstep reveal d3" data-step="04" data-label="Launch">
                            <div class="pstep-num">04</div>
                            <div>
                                <div class="pstep-title">Launch & Growth</div>
                                <div class="pstep-desc">Staged deployment, performance monitoring, and post-launch support. We don't disappear after go-live.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════ TESTIMONIALS ═══════════ -->
    <section class="section-dark">
        <div class="container">
            <div class="reveal" style="margin-bottom:3rem">
                <div class="eyebrow" style="margin-bottom:1rem">Client Stories</div>
                <h2 style="font-family:'Clash Display',sans-serif;font-size:clamp(2rem,4vw,2.8rem);font-weight:700;letter-spacing:-0.03em;line-height:1.1">
                    Don't Take Our Word for It
                </h2>
            </div>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem" class="tgrid">
                <div class="tcard reveal d1">
                    <div class="tcard-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
                    <blockquote>"Devark transformed our online presence completely. The site they built outperformed every competitor benchmark. Extraordinary attention to detail."</blockquote>
                    <div class="tcard-author">
                        <div class="tcard-av">AO</div>
                        <div>
                            <div class="tcard-name">Adaeze Okafor</div>
                            <div class="tcard-role">CEO, Luminae Beauty</div>
                        </div>
                    </div>
                </div>
                <div class="tcard reveal d2">
                    <div class="tcard-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
                    <blockquote>"Devark doesn't just build websites — they solve business problems. Our recruitment portal saw 3× more applications in the first month alone."</blockquote>
                    <div class="tcard-author">
                        <div class="tcard-av" style="background:linear-gradient(135deg,#0D9488,#34D399)">MN</div>
                        <div>
                            <div class="tcard-name">Malik Nduka</div>
                            <div class="tcard-role">Founder, Hire.ng</div>
                        </div>
                    </div>
                </div>
                <div class="tcard reveal d3">
                    <div class="tcard-stars"><span>★</span><span>★</span><span>★</span><span>★</span><span>★</span></div>
                    <blockquote>"The Vault dashboard reduced our support tickets by 40% because the UX is so intuitive. Professional, fast, and genuinely talented team."</blockquote>
                    <div class="tcard-author">
                        <div class="tcard-av" style="background:linear-gradient(135deg,#7C3AED,#A78BFA)">JA</div>
                        <div>
                            <div class="tcard-name">James Achebe</div>
                            <div class="tcard-role">CTO, Vault Finance</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════ CTA ═══════════ -->
    <div class="cta-section">
        <h2 class="reveal">Ready to Build Something Extraordinary?</h2>
        <p class="reveal">First consultation is always free. Let's define your vision together.</p>
        <div class="cta-btns reveal">
            <a href="#" class="btn-primary" style="font-size:1rem;padding:0.9rem 2rem">
                Start a Conversation
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </a>
            <a href="careers.html" class="btn-ghost" style="font-size:1rem;padding:0.9rem 2rem">Join the Team</a>
        </div>
    </div>

    <!-- ═══════════ FOOTER ═══════════ -->
    <footer>
        <div class="container">
            <div class="footer-top">
                <div class="footer-brand">
                    <a href="index.html" class="nav-logo">Devark<span class="dot">.</span></a>
                    <p>We build digital products that perform, convert, and scale. Based everywhere. Working globally.</p>
                    <div class="footer-social">
                        <a href="#" title="Twitter">𝕏</a>
                        <a href="#" title="LinkedIn">in</a>
                        <a href="#" title="GitHub">⌥</a>
                        <a href="#" title="Dribbble">◉</a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <a href="#">About Us</a>
                    <a href="careers.html">Careers</a>
                    <a href="#">Blog</a>
                    <a href="#">Contact</a>
                </div>
                <div class="footer-col">
                    <h4>Services</h4>
                    <a href="#">Web Design</a>
                    <a href="#">Development</a>
                    <a href="#">E-Commerce</a>
                    <a href="#">SEO</a>
                </div>
                <div class="footer-col">
                    <h4>Resources</h4>
                    <a href="templates.html">Templates</a>
                    <a href="#">Case Studies</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Use</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Devark Studio. All rights reserved.</p>
                <p>Built with purpose in Lagos &amp; beyond.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/"></script>

    <!-- ═══════════ SCRIPTS ═══════════ -->
    <script>
        // ── NAV scroll
        const nav = document.getElementById('mainNav');
        window.addEventListener('scroll', () => nav.classList.toggle('scrolled', window.scrollY > 50));

        // ── Mobile menu
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        hamburger.addEventListener('click', () => {
            const open = mobileMenu.classList.toggle('open');
            const sp = hamburger.querySelectorAll('span');
            sp[0].style.transform = open ? 'rotate(45deg) translate(5px,5px)' : '';
            sp[1].style.opacity = open ? '0' : '';
            sp[2].style.transform = open ? 'rotate(-45deg) translate(5px,-5px)' : '';
        });

        // ── Scroll reveals
        const revealEls = document.querySelectorAll('.reveal');
        const revealObs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('in');
                    revealObs.unobserve(e.target);
                }
            });
        }, {
            threshold: 0.1
        });
        revealEls.forEach(el => revealObs.observe(el));

        // ── Typed text
        const TYPED_STRINGS = ['fast websites.', 'beautiful UIs.', 'scalable APIs.', 'e-commerce stores.', 'SaaS platforms.'];
        let tIdx = 0,
            cIdx = 0,
            deleting = false;
        const typedEl = document.getElementById('typedText');

        function typeLoop() {
            const str = TYPED_STRINGS[tIdx];
            if (!deleting) {
                typedEl.textContent = str.slice(0, ++cIdx);
                if (cIdx === str.length) {
                    deleting = true;
                    setTimeout(typeLoop, 1800);
                    return;
                }
            } else {
                typedEl.textContent = str.slice(0, --cIdx);
                if (cIdx === 0) {
                    deleting = false;
                    tIdx = (tIdx + 1) % TYPED_STRINGS.length;
                    setTimeout(typeLoop, 300);
                    return;
                }
            }
            setTimeout(typeLoop, deleting ? 55 : 85);
        }
        typeLoop();

        // ── Stats counter (IntersectionObserver — no GSAP dependency)
        function animateCounter(el, target, duration) {
            const start = performance.now();

            function step(now) {
                const p = Math.min((now - start) / duration, 1);
                const ease = 1 - Math.pow(1 - p, 3);
                el.textContent = Math.round(ease * target);
                if (p < 1) requestAnimationFrame(step);
                else el.textContent = target;
            }
            requestAnimationFrame(step);
        }
        const statObs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    const el = e.target;
                    animateCounter(el, parseInt(el.dataset.target), 1800);
                    statObs.unobserve(el);
                }
            });
        }, {
            threshold: 0.5
        });
        document.querySelectorAll('.stat-val').forEach(el => statObs.observe(el));

        // ── Process step hover → update visual
        document.querySelectorAll('.pstep').forEach(step => {
            step.addEventListener('mouseenter', () => {
                document.getElementById('pvNum').textContent = step.dataset.step;
                document.getElementById('pvLabel').textContent = step.dataset.label;
            });
        });

        // ── Particle canvas
        (function initParticles() {
            const canvas = document.getElementById('particleCanvas');
            const ctx = canvas.getContext('2d');
            let W, H, particles = [];

            function resize() {
                W = canvas.width = canvas.offsetWidth;
                H = canvas.height = canvas.offsetHeight;
            }

            function Particle() {
                this.reset = function() {
                    this.x = Math.random() * W;
                    this.y = Math.random() * H;
                    this.r = Math.random() * 1.4 + 0.3;
                    this.vx = (Math.random() - 0.5) * 0.25;
                    this.vy = (Math.random() - 0.5) * 0.25;
                    this.alpha = Math.random() * 0.45 + 0.1;
                };
                this.reset();
            }

            for (let i = 0; i < 90; i++) particles.push(new Particle());

            function draw() {
                ctx.clearRect(0, 0, W, H);
                particles.forEach(p => {
                    p.x += p.vx;
                    p.y += p.vy;
                    if (p.x < 0 || p.x > W || p.y < 0 || p.y > H) p.reset();
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fillStyle = `rgba(79, 142, 247, ${p.alpha})`;
                    ctx.fill();
                });

                // draw lines between close particles
                ctx.strokeStyle = 'rgba(26,79,224,0.12)';
                ctx.lineWidth = 0.6;
                for (let i = 0; i < particles.length; i++) {
                    for (let j = i + 1; j < particles.length; j++) {
                        const dx = particles[i].x - particles[j].x;
                        const dy = particles[i].y - particles[j].y;
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < 100) {
                            ctx.globalAlpha = (1 - dist / 100) * 0.25;
                            ctx.beginPath();
                            ctx.moveTo(particles[i].x, particles[i].y);
                            ctx.lineTo(particles[j].x, particles[j].y);
                            ctx.stroke();
                        }
                    }
                }
                ctx.globalAlpha = 1;
                requestAnimationFrame(draw);
            }

            window.addEventListener('resize', resize);
            resize();
            draw();
        })();

        // ── GSAP hero entrance (if loaded)
        window.addEventListener('load', () => {
            if (typeof gsap === 'undefined') return;
            gsap.registerPlugin(ScrollTrigger);

            const tl = gsap.timeline({
                defaults: {
                    ease: 'power3.out'
                }
            });
            tl.from('#hp', {
                    opacity: 0,
                    y: 18,
                    duration: 0.55
                })
                .from('#ht', {
                    opacity: 0,
                    y: 14,
                    duration: 0.45
                }, '-=0.1')
                .from('#hh1', {
                    opacity: 0,
                    y: 40,
                    duration: 0.75
                }, '-=0.2')
                .from('#hs', {
                    opacity: 0,
                    y: 22,
                    duration: 0.6
                }, '-=0.4')
                .from('#ha', {
                    opacity: 0,
                    y: 16,
                    duration: 0.5
                }, '-=0.35')
                .from('#hsp', {
                    opacity: 0,
                    y: 12,
                    duration: 0.5
                }, '-=0.3')
                .from('.hero-mockup', {
                    opacity: 0,
                    x: 40,
                    duration: 0.9
                }, '-=0.9')
                .from('.badge-tl', {
                    opacity: 0,
                    scale: 0.8,
                    duration: 0.5
                }, '-=0.4')
                .from('.badge-br', {
                    opacity: 0,
                    scale: 0.8,
                    duration: 0.5
                }, '-=0.3');

            // Parallax scrolling on aurora blobs
            gsap.to('.aurora-blob:nth-child(1)', {
                y: -80,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1.5
                }
            });
            gsap.to('.aurora-blob:nth-child(2)', {
                y: -50,
                x: 30,
                ease: 'none',
                scrollTrigger: {
                    trigger: '.hero',
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 2
                }
            });

            // Service rows stagger on scroll
            gsap.from('.service-row', {
                opacity: 0,
                x: -30,
                stagger: 0.12,
                duration: 0.7,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: '#services',
                    start: 'top 75%'
                }
            });

            // Work cards
            gsap.from('.wcard', {
                opacity: 0,
                y: 30,
                stagger: 0.15,
                duration: 0.75,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: '#work',
                    start: 'top 70%'
                }
            });

            // Testimonials
            gsap.from('.tcard', {
                opacity: 0,
                y: 25,
                stagger: 0.12,
                duration: 0.7,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: '.tgrid',
                    start: 'top 75%'
                }
            });
        });
    </script>
</body>

</html>