<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Template Detail — Devark Studio</title>
    <link rel="stylesheet" href="../assets/css/main.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <style>
        .tmpl-hero-single {
            padding: 100px 5vw 4rem;
            background: var(--navy);
            position: relative;
            overflow: hidden;
        }

        .tmpl-hero-single::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(27, 79, 216, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: var(--muted);
            margin-bottom: 2rem;
            font-family: 'JetBrains Mono', monospace;
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
            transition: color 0.2s;
        }

        .breadcrumb a:hover {
            color: var(--white);
        }

        .breadcrumb span {
            color: var(--border);
        }

        .single-layout {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 3rem;
            align-items: start;
        }

        /* Preview pane */
        .preview-main {
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            position: relative;
        }

        .preview-bar {
            background: rgba(255, 255, 255, 0.04);
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            border-bottom: 1px solid var(--border);
        }

        .preview-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .preview-url {
            flex: 1;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 6px;
            padding: 0.3rem 0.75rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.7rem;
            color: var(--muted);
            margin-left: 0.5rem;
        }

        .preview-screen {
            height: 480px;
            position: relative;
            overflow: hidden;
            cursor: zoom-in;
        }

        .preview-inner {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.4s ease;
        }

        .preview-screen:hover .preview-inner {
            transform: scale(1.02);
        }

        /* Thumbnail strip */
        .thumbs {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .thumb {
            width: 90px;
            height: 60px;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid var(--border);
            overflow: hidden;
            transition: border-color 0.2s;
            flex-shrink: 0;
        }

        .thumb.active,
        .thumb:hover {
            border-color: var(--blue-light);
        }

        .thumb-inner {
            width: 100%;
            height: 100%;
        }

        /* Sidebar */
        .sidebar {
            position: sticky;
            top: 88px;
        }

        .sidebar-card {
            background: rgba(255, 255, 255, 0.025);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .price-display {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            color: var(--white);
            margin-bottom: 0.25rem;
        }

        .price-display.free {
            color: #34D399;
        }

        .price-sub {
            font-size: 0.8rem;
            color: var(--muted);
            margin-bottom: 1.5rem;
        }

        .feature-list {
            list-style: none;
            margin: 1.25rem 0;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.85rem;
            padding: 0.4rem 0;
            border-bottom: 1px solid var(--border);
            color: #CBD5E1;
        }

        .feature-list li:last-child {
            border-bottom: none;
        }

        .feature-list li::before {
            content: '✓';
            color: #34D399;
            font-weight: 700;
            font-size: 0.8rem;
            flex-shrink: 0;
        }

        /* Tech stack pills */
        .tech-pills {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-top: 0.75rem;
        }

        .tech-pill {
            background: rgba(27, 79, 216, 0.1);
            border: 1px solid rgba(27, 79, 216, 0.25);
            border-radius: 6px;
            padding: 0.3rem 0.7rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem;
            color: var(--blue-light);
        }

        /* Tabs */
        .tab-row {
            display: flex;
            gap: 0;
            border-bottom: 1px solid var(--border);
            margin-bottom: 2rem;
        }

        .tab-btn {
            background: none;
            border: none;
            color: var(--muted);
            padding: 0.75rem 1.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
            margin-bottom: -1px;
            font-family: 'Inter', sans-serif;
        }

        .tab-btn.active {
            color: var(--white);
            border-bottom-color: var(--blue-light);
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        /* Related */
        .related-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .related-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            text-decoration: none;
            color: var(--white);
            display: block;
            transition: all 0.3s;
        }

        .related-card:hover {
            border-color: rgba(27, 79, 216, 0.4);
            transform: translateY(-3px);
        }

        .related-thumb {
            height: 120px;
        }

        .related-meta {
            padding: 1rem;
        }

        .related-meta h4 {
            font-family: 'Syne', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .related-meta p {
            font-size: 0.75rem;
            color: var(--muted);
        }

        @media(max-width:900px) {
            .single-layout {
                grid-template-columns: 1fr;
            }

            .sidebar {
                position: static;
            }

            .related-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width:640px) {
            .related-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <?php include "../includes/nav.php"; ?>

    <!-- ── HERO ── -->
    <section class="tmpl-hero-single">
        <div class="container">
            <div class="breadcrumb reveal">
                <a href="index.html">Home</a>
                <span>/</span>
                <a href="templates.html">Templates</a>
                <span>/</span>
                <span id="bcName" style="color:var(--white)">Loading…</span>
            </div>
            <div class="single-layout">
                <!-- LEFT: Preview -->
                <div id="previewCol">
                    <div class="preview-main reveal">
                        <div class="preview-bar">
                            <div class="preview-dot" style="background:#FF5F57"></div>
                            <div class="preview-dot" style="background:#FEBC2E"></div>
                            <div class="preview-dot" style="background:#28C840"></div>
                            <div class="preview-url" id="previewUrl">devark.studio/preview</div>
                        </div>
                        <div class="preview-screen">
                            <div class="preview-inner" id="previewMain"></div>
                        </div>
                    </div>
                    <div class="thumbs" id="thumbsRow"></div>

                    <!-- Tabs -->
                    <div style="margin-top:3rem">
                        <div class="tab-row">
                            <button class="tab-btn active" data-tab="overview">Overview</button>
                            <button class="tab-btn" data-tab="features">Features</button>
                            <button class="tab-btn" data-tab="tech">Tech Stack</button>
                            <button class="tab-btn" data-tab="support">Support</button>
                        </div>
                        <div class="tab-pane active" id="tab-overview">
                            <div id="tabOverviewContent"></div>
                        </div>
                        <div class="tab-pane" id="tab-features">
                            <div id="tabFeaturesContent"></div>
                        </div>
                        <div class="tab-pane" id="tab-tech">
                            <div id="tabTechContent"></div>
                        </div>
                        <div class="tab-pane" id="tab-support">
                            <div style="padding:1rem 0">
                                <h3 class="font-display" style="font-size:1.1rem;font-weight:700;margin-bottom:0.75rem">What's Included</h3>
                                <ul class="feature-list" style="margin:0">
                                    <li>6 months of email support</li>
                                    <li>Free lifetime bug-fix updates</li>
                                    <li>Detailed documentation & video walkthrough</li>
                                    <li>Commercial license included</li>
                                    <li>Access to Devark Slack community</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Sidebar -->
                <div class="sidebar" id="sidebarCol">
                    <div class="sidebar-card reveal">
                        <div class="price-display" id="sidebarPrice">—</div>
                        <div class="price-sub" id="sidebarPriceSub">One-time purchase</div>
                        <a href="#" class="btn-primary" style="width:100%;justify-content:center;margin-bottom:0.75rem" id="buyBtn">
                            Purchase Template
                        </a>
                        <a href="#" class="btn-ghost" style="width:100%;justify-content:center" id="previewBtn">
                            Live Preview ↗
                        </a>
                        <ul class="feature-list" style="margin-top:1.25rem" id="sidebarFeatures"></ul>
                    </div>
                    <div class="sidebar-card reveal">
                        <div class="eyebrow" style="font-size:0.65rem;margin-bottom:0.75rem">About This Template</div>
                        <div id="sidebarMeta" style="font-size:0.85rem;color:#CBD5E1;line-height:1.6"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── RELATED ── -->
    <section class="section-dark" style="padding-top:3rem">
        <div class="container">
            <div class="reveal" style="margin-bottom:2rem">
                <div class="eyebrow" style="margin-bottom:0.75rem">More Templates</div>
                <h2 class="font-display" style="font-size:1.8rem;font-weight:800">You Might Also Like</h2>
            </div>
            <div class="related-grid" id="relatedGrid"></div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="index.html" class="nav-logo" style="margin-bottom:1rem;display:inline-flex">Devark<span style="color:var(--blue-light)">.</span></a>
                    <p style="font-size:0.85rem;color:var(--muted);line-height:1.6;max-width:260px;margin-top:0.75rem">Premium web templates and custom development for ambitious brands.</p>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <a href="index.html">Home</a>
                    <a href="careers.html">Careers</a>
                </div>
                <div class="footer-col">
                    <h4>Templates</h4>
                    <a href="templates.html">All Templates</a>
                    <a href="#">E-Commerce</a>
                </div>
                <div class="footer-col">
                    <h4>Support</h4>
                    <a href="#">Docs</a>
                    <a href="#">Contact</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Devark Studio.</p>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
    <script>
        const TEMPLATES = [{
                id: 1,
                name: 'Nexus Business',
                category: 'business',
                tags: ['Business', 'Corporate'],
                desc: 'Clean corporate site with services, team, testimonials, and contact sections.',
                price: 49,
                color: 'linear-gradient(135deg,#0A2463,#1B4FD8)',
                icon: '🏢',
                pages: 8,
                updated: 'Jun 2025',
                version: '2.1'
            },
            {
                id: 2,
                name: 'CartFlow Store',
                category: 'ecommerce',
                tags: ['E-Commerce', 'Shop'],
                desc: 'Full-featured WooCommerce-ready storefront with product grid, cart, and checkout flow.',
                price: 79,
                color: 'linear-gradient(135deg,#030A1C,#2563EB)',
                icon: '🛒',
                pages: 12,
                updated: 'May 2025',
                version: '3.0'
            },
            {
                id: 3,
                name: 'Folio Pro',
                category: 'portfolio',
                tags: ['Portfolio', 'Creative'],
                desc: 'Minimal portfolio with animated case studies, smooth transitions, and contact form.',
                price: 0,
                color: 'linear-gradient(135deg,#05122b,#0A3060)',
                icon: '🎨',
                pages: 6,
                updated: 'Jun 2025',
                version: '1.4'
            },
            {
                id: 4,
                name: 'LaunchPad SaaS',
                category: 'saas',
                tags: ['SaaS', 'Startup'],
                desc: 'Modern SaaS landing with pricing table, feature highlights, and testimonials.',
                price: 59,
                color: 'linear-gradient(135deg,#1a0a40,#2563EB)',
                icon: '🚀',
                pages: 7,
                updated: 'Apr 2025',
                version: '2.2'
            },
            {
                id: 5,
                name: 'Meridian Blog',
                category: 'blog',
                tags: ['Blog', 'Magazine'],
                desc: 'Editorial-style blog with hero slideshow, category navigation, and newsletter signup.',
                price: 39,
                color: 'linear-gradient(135deg,#030A1C,#0D3A6E)',
                icon: '📝',
                pages: 9,
                updated: 'May 2025',
                version: '1.8'
            },
            {
                id: 6,
                name: 'Spark Landing',
                category: 'landing',
                tags: ['Landing', 'Marketing'],
                desc: 'High-converting single page with bold hero, social proof, and conversion-focused CTA.',
                price: 29,
                color: 'linear-gradient(135deg,#0A2463,#3B82F6)',
                icon: '⚡',
                pages: 1,
                updated: 'Jun 2025',
                version: '1.2'
            },
            {
                id: 7,
                name: 'Luminae Skincare',
                category: 'ecommerce',
                tags: ['E-Commerce', 'Beauty'],
                desc: 'Botanical e-commerce theme with warm tones, product showcases, and subscription model.',
                price: 89,
                color: 'linear-gradient(135deg,#1e0a30,#4C1D95)',
                icon: '🌿',
                pages: 14,
                updated: 'Jun 2025',
                version: '2.0'
            },
            {
                id: 8,
                name: 'Vantage Agency',
                category: 'business',
                tags: ['Agency', 'Creative'],
                desc: 'Dark agency theme with animated hero, work showcase grid, and team section.',
                price: 69,
                color: 'linear-gradient(135deg,#030A1C,#1B4FD8)',
                icon: '💼',
                pages: 8,
                updated: 'May 2025',
                version: '1.6'
            },
            {
                id: 9,
                name: 'Pitch Deck Page',
                category: 'landing',
                tags: ['Landing', 'Startup'],
                desc: 'One-page startup site with investor-ready pitch sections and data visualizations.',
                price: 0,
                color: 'linear-gradient(135deg,#0a0a1a,#1B4FD8)',
                icon: '📊',
                pages: 1,
                updated: 'Apr 2025',
                version: '1.0'
            },
            {
                id: 10,
                name: 'Architect Studio',
                category: 'portfolio',
                tags: ['Portfolio', 'Architecture'],
                desc: 'Bold grid portfolio for architecture and interior design firms with project filters.',
                price: 49,
                color: 'linear-gradient(135deg,#111827,#1E3A5F)',
                icon: '🏛️',
                pages: 7,
                updated: 'Mar 2025',
                version: '1.3'
            },
            {
                id: 11,
                name: 'TechFlow SaaS',
                category: 'saas',
                tags: ['SaaS', 'Tech'],
                desc: 'Feature-rich SaaS template with dashboard preview, integrations section, and onboarding flow.',
                price: 79,
                color: 'linear-gradient(135deg,#050e25,#1B4FD8)',
                icon: '🔧',
                pages: 10,
                updated: 'Jun 2025',
                version: '2.5'
            },
            {
                id: 12,
                name: 'Chronicle Blog',
                category: 'blog',
                tags: ['Blog', 'News'],
                desc: 'News-style blog with category filters, featured article grid, and newsletter integration.',
                price: 35,
                color: 'linear-gradient(135deg,#030A1C,#0A2463)',
                icon: '📰',
                pages: 8,
                updated: 'May 2025',
                version: '1.1'
            },
        ];

        const TECH_MAP = {
            business: ['HTML5', 'Tailwind CSS', 'Alpine.js', 'GSAP'],
            ecommerce: ['Next.js', 'Tailwind CSS', 'Stripe API', 'Zustand'],
            portfolio: ['HTML5', 'Tailwind CSS', 'GSAP', 'Vanilla JS'],
            saas: ['React', 'Tailwind CSS', 'Framer Motion', 'Headless UI'],
            blog: ['Next.js', 'Tailwind CSS', 'MDX', 'Vercel'],
            landing: ['HTML5', 'Tailwind CSS', 'GSAP', 'Alpine.js'],
        };

        const FEATURES_MAP = {
            business: ['8 fully designed pages', 'Contact form with validation', 'Google Maps integration', 'Testimonials slider', 'Team member section', 'Newsletter signup'],
            ecommerce: ['Product catalog with filters', 'Shopping cart & wishlist', 'Stripe checkout flow', 'Order confirmation emails', 'Admin dashboard', 'Inventory management'],
            portfolio: ['Animated case study grid', 'Project filter by category', 'Smooth page transitions', 'Contact form', 'Social links', 'Dark/light mode'],
            saas: ['Pricing table with toggle', 'Feature comparison table', 'Testimonials carousel', 'FAQ accordion', 'CTA sections', 'Dashboard screenshot section'],
            blog: ['Hero slideshow', 'Category navigation', 'Author profiles', 'Related articles', 'Newsletter popup', 'Search functionality'],
            landing: ['Single page design', 'Above-fold conversion zone', 'Social proof section', 'FAQ accordion', 'Mobile-optimized CTAs', 'Cookie banner'],
        };

        // Get template ID from URL
        const urlParams = new URLSearchParams(window.location.search);
        const id = parseInt(urlParams.get('id')) || 1;
        const tmpl = TEMPLATES.find(t => t.id === id) || TEMPLATES[0];

        // Populate page
        document.title = `${tmpl.name} — Devark Studio`;
        document.getElementById('bcName').textContent = tmpl.name;
        document.getElementById('previewUrl').textContent = `devark.studio/preview/${tmpl.name.toLowerCase().replace(/\s+/g,'-')}`;

        // Price
        const priceEl = document.getElementById('sidebarPrice');
        priceEl.textContent = tmpl.price === 0 ? 'Free' : `$${tmpl.price}`;
        if (tmpl.price === 0) {
            priceEl.classList.add('free');
            document.getElementById('buyBtn').textContent = 'Download Free';
            document.getElementById('sidebarPriceSub').textContent = 'No credit card required';
        }

        // Main preview
        const SCREENS = [{
                label: 'Homepage',
                mockup: `<div style="width:100%;height:100%;background:${tmpl.color};display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;padding:24px;text-align:center"><div style="font-size:4rem">${tmpl.icon}</div><div style="font-family:'Syne',sans-serif;font-size:1.6rem;font-weight:800;color:white;line-height:1.1">${tmpl.name}</div><div style="font-size:0.8rem;color:rgba(255,255,255,0.6);max-width:220px">Hero section preview</div><div style="display:flex;gap:8px;margin-top:8px"><div style="height:32px;padding:0 14px;background:rgba(255,255,255,0.15);border-radius:6px;display:flex;align-items:center;font-size:0.7rem;color:white;font-weight:600">Get Started</div><div style="height:32px;padding:0 14px;background:transparent;border:1px solid rgba(255,255,255,0.3);border-radius:6px;display:flex;align-items:center;font-size:0.7rem;color:rgba(255,255,255,0.7)">Learn More</div></div></div>`
            },
            {
                label: 'About',
                mockup: `<div style="width:100%;height:100%;background:linear-gradient(180deg,${tmpl.color.replace('135deg','180deg')});display:flex;flex-direction:column;padding:24px;gap:12px"><div style="font-family:'Syne',sans-serif;font-size:1rem;font-weight:800;color:white">About Page</div><div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;flex:1"><div style="background:rgba(255,255,255,0.07);border-radius:8px;padding:12px"><div style="height:6px;background:rgba(255,255,255,0.15);border-radius:3px;width:60%;margin-bottom:6px"></div><div style="height:4px;background:rgba(255,255,255,0.08);border-radius:3px;width:80%;margin-bottom:4px"></div><div style="height:4px;background:rgba(255,255,255,0.08);border-radius:3px;width:70%"></div></div><div style="background:rgba(27,79,216,0.2);border-radius:8px;border:1px solid rgba(27,79,216,0.3)"></div></div></div>`
            },
            {
                label: 'Services',
                mockup: `<div style="width:100%;height:100%;background:#030A1C;display:flex;flex-direction:column;padding:24px;gap:12px"><div style="font-family:'Syne',sans-serif;font-size:0.9rem;font-weight:700;color:white;margin-bottom:4px">Services Section</div><div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;flex:1"><div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:8px;padding:10px;display:flex;flex-direction:column;gap:6px"><div style="width:24px;height:24px;background:rgba(27,79,216,0.2);border-radius:5px"></div><div style="height:5px;background:rgba(255,255,255,0.12);border-radius:3px;width:70%"></div><div style="height:3px;background:rgba(255,255,255,0.06);border-radius:2px;width:90%"></div></div><div style="background:rgba(27,79,216,0.08);border:1px solid rgba(27,79,216,0.2);border-radius:8px;padding:10px;display:flex;flex-direction:column;gap:6px"><div style="width:24px;height:24px;background:rgba(27,79,216,0.3);border-radius:5px"></div><div style="height:5px;background:rgba(255,255,255,0.12);border-radius:3px;width:60%"></div><div style="height:3px;background:rgba(255,255,255,0.06);border-radius:2px;width:80%"></div></div><div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:8px;padding:10px;display:flex;flex-direction:column;gap:6px"><div style="width:24px;height:24px;background:rgba(27,79,216,0.2);border-radius:5px"></div><div style="height:5px;background:rgba(255,255,255,0.12);border-radius:3px;width:75%"></div><div style="height:3px;background:rgba(255,255,255,0.06);border-radius:2px;width:85%"></div></div></div></div>`
            },
            {
                label: 'Contact',
                mockup: `<div style="width:100%;height:100%;background:linear-gradient(180deg,#0A2463,#030A1C);display:flex;flex-direction:column;padding:24px;gap:10px"><div style="font-family:'Syne',sans-serif;font-size:0.9rem;font-weight:700;color:white">Contact Page</div><div style="display:flex;flex-direction:column;gap:8px;flex:1"><div style="height:36px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:6px"></div><div style="height:36px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:6px"></div><div style="flex:1;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:6px"></div><div style="height:36px;background:var(--blue);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:0.75rem;color:white;font-weight:600">Send Message</div></div></div>`
            }
        ];

        function setPreview(idx) {
            document.getElementById('previewMain').innerHTML = SCREENS[idx].mockup;
            document.querySelectorAll('.thumb').forEach((t, i) => t.classList.toggle('active', i === idx));
        }

        // Thumbnails
        const thumbsRow = document.getElementById('thumbsRow');
        SCREENS.forEach((s, i) => {
            const div = document.createElement('div');
            div.className = 'thumb' + (i === 0 ? ' active' : '');
            div.innerHTML = `<div class="thumb-inner" style="background:${tmpl.color};display:flex;align-items:center;justify-content:center;font-size:1.2rem">${tmpl.icon}</div>`;
            div.addEventListener('click', () => setPreview(i));
            div.title = s.label;
            thumbsRow.appendChild(div);
        });
        setPreview(0);

        // Sidebar features
        const features = FEATURES_MAP[tmpl.category] || FEATURES_MAP.business;
        document.getElementById('sidebarFeatures').innerHTML = features.slice(0, 4).map(f => `<li>${f}</li>`).join('');

        // Sidebar meta
        document.getElementById('sidebarMeta').innerHTML = `
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem">
    <div><div style="font-size:0.7rem;color:var(--muted);margin-bottom:2px">Pages</div><div style="font-weight:600;color:white">${tmpl.pages}</div></div>
    <div><div style="font-size:0.7rem;color:var(--muted);margin-bottom:2px">Version</div><div style="font-weight:600;color:white">${tmpl.version}</div></div>
    <div><div style="font-size:0.7rem;color:var(--muted);margin-bottom:2px">Updated</div><div style="font-weight:600;color:white">${tmpl.updated}</div></div>
    <div><div style="font-size:0.7rem;color:var(--muted);margin-bottom:2px">License</div><div style="font-weight:600;color:white">Commercial</div></div>
  </div>
  <div style="margin-top:1rem">
    <div style="font-size:0.7rem;color:var(--muted);margin-bottom:6px">Category</div>
    ${tmpl.tags.map(tag => `<span class="tech-pill">${tag}</span>`).join(' ')}
  </div>
`;

        // Tab overview
        document.getElementById('tabOverviewContent').innerHTML = `
  <p style="color:#CBD5E1;line-height:1.7;margin-bottom:1.5rem">${tmpl.desc}</p>
  <p style="color:#CBD5E1;line-height:1.7">Built with performance and conversions in mind, this template ships with fully accessible markup, optimized images, and clean semantic HTML. Whether you're launching a new brand or refreshing an existing one, this template gives you a head start without sacrificing uniqueness.</p>
`;

        // Tab features
        document.getElementById('tabFeaturesContent').innerHTML = `
  <ul class="feature-list">${features.map(f => `<li>${f}</li>`).join('')}</ul>
`;

        // Tab tech
        const techs = TECH_MAP[tmpl.category] || ['HTML5', 'CSS3', 'JavaScript'];
        document.getElementById('tabTechContent').innerHTML = `
  <div style="margin-bottom:1.25rem"><p style="color:#CBD5E1;font-size:0.875rem;line-height:1.6;margin-bottom:1rem">This template is built with the following modern technologies:</p><div class="tech-pills">${techs.map(t=>`<span class="tech-pill">${t}</span>`).join('')}</div></div>
  <ul class="feature-list"><li>Zero external dependencies beyond listed stack</li><li>Fully documented codebase</li><li>Modular component structure</li><li>Browser-tested: Chrome, Firefox, Safari, Edge</li></ul>
`;

        // Tabs functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
            });
        });

        // Related
        const related = TEMPLATES.filter(t => t.id !== tmpl.id && (t.category === tmpl.category || Math.random() > 0.5)).slice(0, 3);
        document.getElementById('relatedGrid').innerHTML = related.map(t => `
  <a href="template-single.html?id=${t.id}" class="related-card reveal">
    <div class="related-thumb" style="background:${t.color};display:flex;align-items:center;justify-content:center;font-size:2rem">${t.icon}</div>
    <div class="related-meta">
      <h4>${t.name}</h4>
      <p style="margin-bottom:0.4rem">${t.tags.join(' · ')}</p>
      <span class="font-display" style="font-size:0.85rem;font-weight:700;color:${t.price===0?'#34D399':'var(--blue-light)'}">${t.price===0?'Free':'$'+t.price}</span>
    </div>
  </a>
`).join('');

        // GSAP
        window.addEventListener('load', () => {
            if (typeof gsap === 'undefined') return;
            gsap.from('.preview-main', {
                opacity: 0,
                y: 30,
                duration: 0.8,
                ease: 'power3.out',
                delay: 0.2
            });
            gsap.from('.sidebar-card', {
                opacity: 0,
                x: 20,
                duration: 0.7,
                ease: 'power3.out',
                stagger: 0.15,
                delay: 0.4
            });
        });
    </script>
</body>

</html>