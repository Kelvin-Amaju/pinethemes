<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Templates — Devark Studio</title>
    <link rel="stylesheet" href="../assets/css/main.css" />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <style>
        /* ── TEMPLATES HERO ── */
        .tmpl-hero {
            min-height: 72vh;
            display: flex;
            align-items: center;
            padding: 0 5vw;
            padding-top: 68px;
            position: relative;
            overflow: hidden;
        }

        /* Unique hero: rotating 3D grid of template cards */
        .tmpl-hero-bg {
            position: absolute;
            right: -4vw;
            top: 50%;
            transform: translateY(-50%);
            width: 55vw;
            max-width: 720px;
            height: 85vh;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            perspective: 1000px;
            transform-style: preserve-3d;
            pointer-events: none;
            z-index: 0;
        }

        .tmpl-card-preview {
            border-radius: 10px;
            border: 1px solid var(--border);
            overflow: hidden;
            position: relative;
            animation: floatCard 5s ease-in-out infinite;
        }

        .tmpl-card-preview:nth-child(2) {
            animation-delay: 0.4s;
        }

        .tmpl-card-preview:nth-child(3) {
            animation-delay: 0.8s;
        }

        .tmpl-card-preview:nth-child(4) {
            animation-delay: 1.2s;
        }

        .tmpl-card-preview:nth-child(5) {
            animation-delay: 0.6s;
        }

        .tmpl-card-preview:nth-child(6) {
            animation-delay: 1.6s;
        }

        @keyframes floatCard {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .tmpl-card-preview::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(27, 79, 216, 0.12) 0%, transparent 100%);
        }

        .tmpl-hero-fade {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 30%;
            background: linear-gradient(to right, var(--navy), transparent);
            z-index: 1;
            pointer-events: none;
        }

        .tmpl-hero-fade-left {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 15%;
            background: linear-gradient(to left, transparent, var(--navy));
            z-index: 1;
            pointer-events: none;
        }

        .tmpl-hero-content {
            position: relative;
            z-index: 2;
            max-width: 560px;
        }

        .tmpl-hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(2.2rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.02em;
            margin-bottom: 1.25rem;
        }

        .tmpl-hero p {
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.7;
            margin-bottom: 2rem;
            max-width: 440px;
        }

        /* ── GLOWING SEARCH ── */
        .search-wrap {
            background: rgba(10, 36, 99, 0.25);
            border: 1px solid rgba(27, 79, 216, 0.3);
            border-radius: 100px;
            display: flex;
            align-items: center;
            padding: 0.55rem 0.55rem 0.55rem 1.5rem;
            max-width: 560px;
            width: 100%;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .search-wrap:focus-within {
            border-color: var(--blue-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .search-wrap input {
            flex: 1;
            background: none;
            border: none;
            outline: none;
            color: var(--white);
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
            placeholder-color: var(--muted);
        }

        .search-wrap input::placeholder {
            color: var(--muted);
        }

        .search-btn {
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: 100px;
            padding: 0.55rem 1.25rem;
            font-family: 'Syne', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
            white-space: nowrap;
        }

        .search-btn:hover {
            background: var(--blue-mid);
        }

        /* ── FILTER TABS ── */
        .filter-row {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 2.5rem;
        }

        .filter-btn {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border);
            color: var(--muted);
            border-radius: 100px;
            padding: 0.4rem 1rem;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--blue);
            border-color: var(--blue);
            color: var(--white);
        }

        /* ── TEMPLATE CARDS GRID ── */
        .templates-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .tcard {
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.025);
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: var(--white);
            display: block;
        }

        .tcard:hover {
            border-color: rgba(27, 79, 216, 0.4);
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.3);
        }

        .tcard-thumb {
            height: 200px;
            position: relative;
            overflow: hidden;
        }

        .tcard-thumb-inner {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .tcard-meta {
            padding: 1.25rem;
        }

        .tcard-tags {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
            margin-bottom: 0.75rem;
        }

        .tcard-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--blue-light);
            background: rgba(59, 130, 246, 0.1);
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
        }

        .tcard h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }

        .tcard p {
            font-size: 0.8rem;
            color: var(--muted);
            line-height: 1.5;
        }

        .tcard-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.875rem 1.25rem;
            border-top: 1px solid var(--border);
        }

        .tcard-price {
            font-family: 'Syne', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .tcard-price.free {
            color: #34D399;
        }

        .tcard-cta {
            font-size: 0.75rem;
            color: var(--blue-light);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .no-results {
            text-align: center;
            padding: 4rem;
            color: var(--muted);
            display: none;
        }

        @media(max-width:900px) {
            .templates-grid {
                grid-template-columns: 1fr 1fr
            }

            .tmpl-hero-bg {
                display: none
            }

            .tmpl-hero {
                min-height: auto;
                padding-top: 100px;
                padding-bottom: 3rem
            }
        }

        @media(max-width:640px) {
            .templates-grid {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>

    <?php include '../includes/nav.php'; ?>

    <!-- ── TEMPLATES HERO ── -->
    <section class="tmpl-hero">
        <!-- Background floating card previews -->
        <div class="tmpl-hero-bg" id="tmplBg">
            <div class="tmpl-card-preview" style="background:linear-gradient(135deg,#0A2463,#1B4FD8);height:160px"></div>
            <div class="tmpl-card-preview" style="background:linear-gradient(135deg,#030A1C,#0D3A6E);height:130px;margin-top:30px"></div>
            <div class="tmpl-card-preview" style="background:linear-gradient(135deg,#0F172A,#1E3A5F);height:145px;margin-top:15px"></div>
            <div class="tmpl-card-preview" style="background:linear-gradient(135deg,#1a0a40,#3B1FA0);height:155px"></div>
            <div class="tmpl-card-preview" style="background:linear-gradient(135deg,#030A1C,#0A2463);height:125px;margin-top:20px"></div>
            <div class="tmpl-card-preview" style="background:linear-gradient(135deg,#05122b,#1B4FD8);height:140px;margin-top:10px"></div>
        </div>
        <div class="tmpl-hero-fade"></div>

        <div class="tmpl-hero-content">
            <div class="eyebrow" style="margin-bottom:1rem" id="thEyebrow">Premium Web Templates</div>
            <h1 id="thTitle">Launch Faster.<br><span style="color:var(--blue-light)">Look Better.</span></h1>
            <p id="thSub">Production-ready website templates crafted by Devark Studio. Each template is fully responsive, SEO-optimized, and built for real businesses.</p>
            <div class="search-wrap" id="thSearch">
                <svg width="16" height="16" fill="none" stroke="var(--muted)" stroke-width="2" viewBox="0 0 24 24" style="margin-right:8px;flex-shrink:0">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.35-4.35" />
                </svg>
                <input type="text" placeholder="Search templates by name or category..." id="searchInput" />
                <button class="search-btn" id="searchBtn">Search</button>
            </div>
        </div>
    </section>

    <!-- ── TEMPLATES MAIN ── -->
    <section class="section-dark" style="padding-top:3rem">
        <div class="container">
            <!-- Count + Filters -->
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem">
                <div>
                    <span id="countLabel" class="font-mono" style="font-size:0.8rem;color:var(--muted)">Showing <strong style="color:var(--white)" id="countNum">12</strong> templates</span>
                </div>
            </div>
            <div class="filter-row" id="filterRow">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="business">Business</button>
                <button class="filter-btn" data-filter="ecommerce">E-Commerce</button>
                <button class="filter-btn" data-filter="portfolio">Portfolio</button>
                <button class="filter-btn" data-filter="saas">SaaS</button>
                <button class="filter-btn" data-filter="blog">Blog</button>
                <button class="filter-btn" data-filter="landing">Landing Page</button>
            </div>

            <!-- Templates Grid -->
            <div class="templates-grid" id="templatesGrid"></div>
            <div class="no-results" id="noResults">
                <div style="font-size:2rem;margin-bottom:1rem">🔍</div>
                <div class="font-display" style="font-size:1.1rem;font-weight:700;margin-bottom:0.5rem">No templates found</div>
                <p style="font-size:0.875rem">Try a different search term or category</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <div class="cta-band" style="background:linear-gradient(135deg,var(--deep),#0D3280,var(--deep));padding:4rem 5vw;text-align:center;position:relative">
        <div style="position:relative;z-index:1">
            <h2 class="font-display reveal" style="font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;margin-bottom:0.75rem">Need Something Custom?</h2>
            <p class="reveal" style="color:#93C5FD;margin-bottom:1.5rem;max-width:400px;margin-left:auto;margin-right:auto">Our team builds fully bespoke websites tailored to your brand and goals.</p>
            <a href="#" class="btn-primary reveal">Get a Custom Quote</a>
        </div>
    </div>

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
                    <a href="#">About</a>
                </div>
                <div class="footer-col">
                    <h4>Templates</h4>
                    <a href="#">Business</a>
                    <a href="#">E-Commerce</a>
                    <a href="#">Portfolio</a>
                </div>
                <div class="footer-col">
                    <h4>Support</h4>
                    <a href="#">Documentation</a>
                    <a href="#">Contact</a>
                    <a href="#">License</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Devark Studio.</p>
                <p>All templates include 6-month support.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script>
        const TEMPLATES = [{
                id: 1,
                name: 'Nexus Business',
                category: 'business',
                tags: ['Business', 'Corporate'],
                desc: 'Clean corporate site with services, team, and contact sections.',
                price: 49,
                color: 'linear-gradient(135deg,#0A2463,#1B4FD8)',
                icon: '🏢'
            },
            {
                id: 2,
                name: 'CartFlow Store',
                category: 'ecommerce',
                tags: ['E-Commerce', 'Shop'],
                desc: 'Full-featured WooCommerce-ready storefront with product grid and cart.',
                price: 79,
                color: 'linear-gradient(135deg,#030A1C,#2563EB)',
                icon: '🛒'
            },
            {
                id: 3,
                name: 'Folio Pro',
                category: 'portfolio',
                tags: ['Portfolio', 'Creative'],
                desc: 'Minimal portfolio with animated case studies and smooth transitions.',
                price: 0,
                color: 'linear-gradient(135deg,#05122b,#0A3060)',
                icon: '🎨'
            },
            {
                id: 4,
                name: 'LaunchPad SaaS',
                category: 'saas',
                tags: ['SaaS', 'Startup'],
                desc: 'Modern SaaS landing with pricing, features, and testimonials.',
                price: 59,
                color: 'linear-gradient(135deg,#1a0a40,#2563EB)',
                icon: '🚀'
            },
            {
                id: 5,
                name: 'Meridian Blog',
                category: 'blog',
                tags: ['Blog', 'Magazine'],
                desc: 'Editorial-style blog with hero slideshow and category navigation.',
                price: 39,
                color: 'linear-gradient(135deg,#030A1C,#0D3A6E)',
                icon: '📝'
            },
            {
                id: 6,
                name: 'Spark Landing',
                category: 'landing',
                tags: ['Landing', 'Marketing'],
                desc: 'High-converting single page with bold hero, social proof, and CTA.',
                price: 29,
                color: 'linear-gradient(135deg,#0A2463,#3B82F6)',
                icon: '⚡'
            },
            {
                id: 7,
                name: 'Luminae Skincare',
                category: 'ecommerce',
                tags: ['E-Commerce', 'Beauty'],
                desc: 'Botanical e-commerce theme with warm tones and product showcases.',
                price: 89,
                color: 'linear-gradient(135deg,#1e0a30,#4C1D95)',
                icon: '🌿'
            },
            {
                id: 8,
                name: 'Vantage Agency',
                category: 'business',
                tags: ['Agency', 'Creative'],
                desc: 'Dark agency theme with animated hero and work showcase grid.',
                price: 69,
                color: 'linear-gradient(135deg,#030A1C,#1B4FD8)',
                icon: '💼'
            },
            {
                id: 9,
                name: 'Pitch Deck Page',
                category: 'landing',
                tags: ['Landing', 'Startup'],
                desc: 'One-page startup site with investor-ready pitch sections.',
                price: 0,
                color: 'linear-gradient(135deg,#0a0a1a,#1B4FD8)',
                icon: '📊'
            },
            {
                id: 10,
                name: 'Architect Studio',
                category: 'portfolio',
                tags: ['Portfolio', 'Architecture'],
                desc: 'Bold grid portfolio for architecture and interior design firms.',
                price: 49,
                color: 'linear-gradient(135deg,#111827,#1E3A5F)',
                icon: '🏛️'
            },
            {
                id: 11,
                name: 'TechFlow SaaS',
                category: 'saas',
                tags: ['SaaS', 'Tech'],
                desc: 'Feature-rich SaaS template with dashboard preview and integrations section.',
                price: 79,
                color: 'linear-gradient(135deg,#050e25,#1B4FD8)',
                icon: '🔧'
            },
            {
                id: 12,
                name: 'Chronicle Blog',
                category: 'blog',
                tags: ['Blog', 'News'],
                desc: 'News-style blog with category filters, featured article, and newsletter.',
                price: 35,
                color: 'linear-gradient(135deg,#030A1C,#0A2463)',
                icon: '📰'
            },
        ];

        let currentFilter = 'all';
        let searchTerm = '';

        function renderTemplates() {
            const grid = document.getElementById('templatesGrid');
            const noResults = document.getElementById('noResults');
            let filtered = TEMPLATES.filter(t => {
                const matchCat = currentFilter === 'all' || t.category === currentFilter;
                const matchSearch = !searchTerm || t.name.toLowerCase().includes(searchTerm) || t.tags.some(tag => tag.toLowerCase().includes(searchTerm));
                return matchCat && matchSearch;
            });
            document.getElementById('countNum').textContent = filtered.length;
            if (filtered.length === 0) {
                grid.innerHTML = '';
                noResults.style.display = 'block';
                return;
            }
            noResults.style.display = 'none';
            grid.innerHTML = filtered.map(t => `
    <a href="single.php?id=${t.id}" class="tcard reveal">
      <div class="tcard-thumb">
        <div class="tcard-thumb-inner" style="background:${t.color}">
          <div style="font-size:3rem;opacity:0.8">${t.icon}</div>
          <div style="position:absolute;bottom:12px;left:12px;right:12px;height:6px;background:rgba(255,255,255,0.08);border-radius:3px;overflow:hidden">
            <div style="width:${40+Math.random()*50}%;height:100%;background:rgba(59,130,246,0.5);border-radius:3px"></div>
          </div>
        </div>
      </div>
      <div class="tcard-meta">
        <div class="tcard-tags">${t.tags.map(tag=>`<span class="tcard-tag">${tag}</span>`).join('')}</div>
        <h3>${t.name}</h3>
        <p>${t.desc}</p>
      </div>
      <div class="tcard-footer">
        <div class="tcard-price ${t.price===0?'free':''}">${t.price===0?'Free':'$'+t.price}</div>
        <div class="tcard-cta">Preview <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg></div>
      </div>
    </a>
  `).join('');
            // re-observe new elements
            document.querySelectorAll('.tcard.reveal').forEach(el => {
                const obs = new IntersectionObserver(entries => {
                    entries.forEach(e => {
                        if (e.isIntersecting) {
                            e.target.classList.add('visible');
                            obs.unobserve(e.target);
                        }
                    });
                }, {
                    threshold: 0.08
                });
                obs.observe(el);
            });
        }

        document.getElementById('filterRow').addEventListener('click', e => {
            const btn = e.target.closest('.filter-btn');
            if (!btn) return;
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentFilter = btn.dataset.filter;
            renderTemplates();
        });

        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('input', e => {
            searchTerm = e.target.value.toLowerCase().trim();
            renderTemplates();
        });
        document.getElementById('searchBtn').addEventListener('click', () => {
            searchTerm = searchInput.value.toLowerCase().trim();
            renderTemplates();
        });

        renderTemplates();

        // GSAP hero
        window.addEventListener('load', () => {
            if (typeof gsap === 'undefined') return;
            const tl = gsap.timeline({
                defaults: {
                    ease: 'power3.out'
                }
            });
            tl.from('#thEyebrow', {
                    opacity: 0,
                    y: 20,
                    duration: 0.6
                })
                .from('#thTitle', {
                    opacity: 0,
                    y: 35,
                    duration: 0.8
                }, '-=0.2')
                .from('#thSub', {
                    opacity: 0,
                    y: 20,
                    duration: 0.6
                }, '-=0.3')
                .from('#thSearch', {
                    opacity: 0,
                    y: 20,
                    duration: 0.6
                }, '-=0.3')
                .from('#tmplBg .tmpl-card-preview', {
                    opacity: 0,
                    scale: 0.9,
                    y: 20,
                    stagger: 0.08,
                    duration: 0.6
                }, '-=0.8');
        });
    </script>
</body>

</html>