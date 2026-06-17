<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Careers — Devark Studio</title>
    <link rel="stylesheet" href="../assets/css/main.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <style>
        /* ── HERO ── */
        .careers-hero {
            min-height: 60vh;
            display: flex;
            align-items: center;
            padding: 0 5vw;
            padding-top: 68px;
            background: linear-gradient(160deg, #030A1C 0%, #050E30 50%, #030A1C 100%);
            position: relative;
            overflow: hidden;
        }

        .careers-hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--blue), transparent);
        }

        .careers-hero-content {
            position: relative;
            z-index: 2;
            max-width: 700px;
        }

        .careers-hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: clamp(2.2rem, 5vw, 4rem);
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -0.02em;
            margin-bottom: 1.25rem;
        }

        .careers-hero p {
            font-size: 1.05rem;
            color: var(--muted);
            line-height: 1.7;
            max-width: 500px;
        }

        /* Floating shapes */
        .hero-shape {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            background: radial-gradient(circle, rgba(27, 79, 216, 0.08) 0%, transparent 70%);
        }

        /* ── CULTURE ── */
        .culture-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .culture-card {
            text-align: center;
            padding: 2rem 1.5rem;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.02);
            transition: all 0.3s;
        }

        .culture-card:hover {
            border-color: rgba(27, 79, 216, 0.35);
            background: rgba(27, 79, 216, 0.06);
        }

        .culture-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .culture-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .culture-card p {
            font-size: 0.8rem;
            color: var(--muted);
            line-height: 1.5;
        }

        /* ── PERKS ── */
        .perks-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .perk-item {
            display: flex;
            gap: 1rem;
            align-items: flex-start;
            padding: 1.5rem;
            border-radius: 10px;
            border: 1px solid var(--border-dark);
        }

        .perk-icon {
            font-size: 1.5rem;
            min-width: 36px;
        }

        .perk-item h4 {
            font-family: 'Syne', sans-serif;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 0.3rem;
        }

        .perk-item p {
            font-size: 0.8rem;
            color: #475569;
            line-height: 1.5;
        }

        /* ── JOBS ── */
        .job-filters {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .job-filter-btn {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border);
            color: var(--muted);
            border-radius: 6px;
            padding: 0.4rem 0.875rem;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .job-filter-btn:hover,
        .job-filter-btn.active {
            background: var(--blue);
            border-color: var(--blue);
            color: white;
        }

        .job-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem 2rem;
            margin-bottom: 1rem;
            background: rgba(255, 255, 255, 0.02);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            transition: all 0.3s;
            cursor: pointer;
        }

        .job-card:hover {
            border-color: rgba(27, 79, 216, 0.35);
            background: rgba(27, 79, 216, 0.05);
        }

        .job-info {
            flex: 1;
        }

        .job-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-bottom: 0.5rem;
        }

        .job-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: rgba(27, 79, 216, 0.12);
            color: var(--blue-light);
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
        }

        .job-type {
            font-size: 0.75rem;
            color: var(--muted);
        }

        .job-location {
            font-size: 0.75rem;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .job-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .job-card p {
            font-size: 0.85rem;
            color: var(--muted);
            line-height: 1.5;
        }

        .job-arrow {
            color: var(--muted);
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .job-card:hover .job-arrow {
            color: var(--blue-light);
            transform: translateX(4px);
        }

        /* ── APPLY MODAL ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(3, 10, 28, 0.85);
            backdrop-filter: blur(8px);
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .modal-overlay.open {
            opacity: 1;
            pointer-events: all;
        }

        .modal {
            background: #0D1830;
            border: 1px solid var(--border);
            border-radius: 16px;
            width: 100%;
            max-width: 540px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 2.5rem;
            transform: translateY(20px);
            transition: transform 0.3s;
        }

        .modal-overlay.open .modal {
            transform: translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 1.5rem;
            line-height: 1;
            padding: 0;
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: var(--white);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 0.5rem;
            letter-spacing: 0.05em;
        }

        .form-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.7rem 1rem;
            color: var(--white);
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            border-color: var(--blue-light);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-input::placeholder {
            color: var(--muted);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .file-drop {
            border: 2px dashed var(--border);
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .file-drop:hover {
            border-color: var(--blue);
        }

        .file-drop-icon {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }

        .file-drop p {
            font-size: 0.8rem;
            color: var(--muted);
        }

        .file-drop span {
            color: var(--blue-light);
            font-weight: 600;
        }

        /* ── NO ROLE ── */
        .no-role-card {
            border: 1px dashed var(--border);
            border-radius: 12px;
            padding: 2.5rem;
            text-align: center;
            display: none;
        }

        @media(max-width:900px) {
            .culture-grid {
                grid-template-columns: 1fr 1fr
            }

            .perks-grid {
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:640px) {
            .culture-grid {
                grid-template-columns: 1fr 1fr
            }

            .perks-grid {
                grid-template-columns: 1fr
            }

            .job-card {
                flex-direction: column;
                align-items: flex-start
            }

            .form-row {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>

    <nav id="mainNav">
        <a href="index.html" class="nav-logo">Devark<span>.</span></a>
        <div class="nav-links">
            <a href="index.html">Home</a>
            <a href="templates.html">Templates</a>
            <a href="careers.html" class="active">Careers</a>
            <a href="index.html#services">Services</a>
            <a href="#" class="nav-cta">Start a Project</a>
        </div>
        <button class="nav-hamburger" id="hamburger" aria-label="Toggle menu">
            <span></span><span></span><span></span>
        </button>
    </nav>
    <div class="mobile-menu" id="mobileMenu">
        <a href="index.html">Home</a>
        <a href="templates.html">Templates</a>
        <a href="careers.html">Careers</a>
        <a href="#" class="btn-primary" style="width:fit-content">Start a Project</a>
    </div>

    <!-- ── HERO ── -->
    <section class="careers-hero">
        <div class="hero-shape" style="width:600px;height:600px;top:-200px;right:-200px"></div>
        <div class="hero-shape" style="width:300px;height:300px;bottom:-100px;left:20%"></div>
        <div class="careers-hero-content">
            <div class="eyebrow" style="margin-bottom:1rem" id="chEyebrow">Join the Team</div>
            <h1 id="chTitle">Build the Web.<br><span style="color:var(--blue-light)">Shape the Future.</span></h1>
            <p id="chSub" style="margin-bottom:2rem">We're a small team of designers and engineers who obsess over craft, move fast, and believe great work speaks for itself. Come build with us.</p>
            <a href="#openroles" class="btn-primary">See Open Roles <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M12 5v14M5 12l7 7 7-7" />
                </svg></a>
        </div>
    </section>

    <!-- ── CULTURE ── -->
    <section class="section-dark" style="padding-top:4rem">
        <div class="container">
            <div class="reveal" style="margin-bottom:1rem">
                <div class="eyebrow" style="margin-bottom:1rem">Our Values</div>
                <h2 class="font-display" style="font-size:clamp(1.6rem,3vw,2.4rem);font-weight:800;line-height:1.15;max-width:420px">Why People Love Working Here</h2>
            </div>
            <div class="culture-grid">
                <div class="culture-card reveal reveal-delay-1">
                    <div class="culture-icon">🧠</div>
                    <h3>Ownership</h3>
                    <p>Every team member owns their work end-to-end. No silos, no micromanagement.</p>
                </div>
                <div class="culture-card reveal reveal-delay-2">
                    <div class="culture-icon">🌍</div>
                    <h3>Remote-First</h3>
                    <p>Work from anywhere. We hire the best people, regardless of geography.</p>
                </div>
                <div class="culture-card reveal reveal-delay-3">
                    <div class="culture-icon">⚡</div>
                    <h3>Ship Fast</h3>
                    <p>We move quickly, learn from real feedback, and improve in rapid iterations.</p>
                </div>
                <div class="culture-card reveal reveal-delay-4">
                    <div class="culture-icon">🎯</div>
                    <h3>Impact-Driven</h3>
                    <p>Every project we take on has real business stakes. Your work matters.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ── PERKS (white section) ── -->
    <section class="section-white">
        <div class="container">
            <div class="reveal" style="margin-bottom:2.5rem">
                <div class="eyebrow" style="color:var(--blue);margin-bottom:1rem">
                    <span style="background:var(--blue);display:inline-block;width:20px;height:1px;margin-right:8px"></span>
                    Benefits
                </div>
                <h2 class="font-display" style="font-size:clamp(1.6rem,3vw,2.4rem);font-weight:800;color:var(--navy);line-height:1.15">Perks That Actually Matter</h2>
            </div>
            <div class="perks-grid">
                <div class="perk-item reveal reveal-delay-1">
                    <div class="perk-icon">💰</div>
                    <div>
                        <h4>Competitive Pay</h4>
                        <p>Above-market salaries benchmarked against global rates, paid in your preferred currency.</p>
                    </div>
                </div>
                <div class="perk-item reveal reveal-delay-2">
                    <div class="perk-icon">🏠</div>
                    <div>
                        <h4>Remote Flexibility</h4>
                        <p>Set your own schedule. We care about output, not hours logged online.</p>
                    </div>
                </div>
                <div class="perk-item reveal reveal-delay-3">
                    <div class="perk-icon">📚</div>
                    <div>
                        <h4>Learning Budget</h4>
                        <p>$1,500/year for courses, conferences, books, and anything that makes you sharper.</p>
                    </div>
                </div>
                <div class="perk-item reveal reveal-delay-1">
                    <div class="perk-icon">🏥</div>
                    <div>
                        <h4>Health Coverage</h4>
                        <p>Full health, dental, and vision insurance for you and your dependents.</p>
                    </div>
                </div>
                <div class="perk-item reveal reveal-delay-2">
                    <div class="perk-icon">🖥️</div>
                    <div>
                        <h4>Top-Tier Equipment</h4>
                        <p>MacBook Pro, monitor, and any peripherals you need to do your best work.</p>
                    </div>
                </div>
                <div class="perk-item reveal reveal-delay-3">
                    <div class="perk-icon">✈️</div>
                    <div>
                        <h4>Annual Team Retreat</h4>
                        <p>Once a year, we bring the whole team together somewhere memorable.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── OPEN ROLES ── -->
    <section class="section-dark" id="openroles">
        <div class="container">
            <div class="reveal" style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem">
                <div>
                    <div class="eyebrow" style="margin-bottom:0.75rem">Open Positions</div>
                    <h2 class="font-display" style="font-size:clamp(1.6rem,3vw,2.2rem);font-weight:800;line-height:1.15">We're Hiring</h2>
                </div>
                <span class="font-mono" style="font-size:0.75rem;color:var(--muted)"><span id="jobCount" style="color:var(--white);font-weight:700">6</span> open roles</span>
            </div>

            <div class="job-filters" id="jobFilters">
                <button class="job-filter-btn active" data-dept="all">All Departments</button>
                <button class="job-filter-btn" data-dept="engineering">Engineering</button>
                <button class="job-filter-btn" data-dept="design">Design</button>
                <button class="job-filter-btn" data-dept="marketing">Marketing</button>
                <button class="job-filter-btn" data-dept="operations">Operations</button>
            </div>

            <div id="jobsList"></div>
            <div class="no-role-card" id="noRole">
                <div style="font-size:2rem;margin-bottom:0.75rem">🔭</div>
                <div class="font-display" style="font-size:1rem;font-weight:700;margin-bottom:0.4rem">No roles in this department right now</div>
                <p style="font-size:0.85rem;color:var(--muted);margin-bottom:1.25rem">But we're always growing. Leave your details and we'll reach out when something fits.</p>
                <button class="btn-primary" onclick="openModal({title:'Open Application',dept:'general'})">Send Open Application</button>
            </div>
        </div>
    </section>

    <!-- ── MODAL ── -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal">
            <div class="modal-header">
                <div>
                    <div class="eyebrow" style="font-size:0.65rem;margin-bottom:0.5rem">Apply Now</div>
                    <h2 class="font-display" id="modalTitle" style="font-size:1.3rem;font-weight:800"></h2>
                </div>
                <button class="modal-close" onclick="closeModal()">×</button>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-input" placeholder="Amara" />
                </div>
                <div class="form-group">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-input" placeholder="Okonkwo" />
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-input" placeholder="amara@example.com" />
            </div>
            <div class="form-group">
                <label class="form-label">Portfolio / LinkedIn URL</label>
                <input type="url" class="form-input" placeholder="https://yourportfolio.com" />
            </div>
            <div class="form-group">
                <label class="form-label">Why Devark? (optional)</label>
                <textarea class="form-input" rows="3" placeholder="Tell us what excites you about this role…" style="resize:vertical"></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Resume / CV</label>
                <div class="file-drop" id="fileDrop">
                    <div class="file-drop-icon">📄</div>
                    <p><span>Click to upload</span> or drag & drop</p>
                    <p style="margin-top:0.25rem;font-size:0.7rem">PDF, DOCX up to 5MB</p>
                    <input type="file" style="display:none" id="fileInput" accept=".pdf,.docx" />
                </div>
            </div>
            <button class="btn-primary" style="width:100%;justify-content:center;font-size:1rem" id="submitBtn">
                Submit Application
            </button>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="index.html" class="nav-logo" style="margin-bottom:1rem;display:inline-flex">Devark<span style="color:var(--blue-light)">.</span></a>
                    <p style="font-size:0.85rem;color:var(--muted);line-height:1.6;max-width:260px;margin-top:0.75rem">We build digital products that perform. Join us and make a dent.</p>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <a href="index.html">Home</a>
                    <a href="careers.html">Careers</a>
                    <a href="#">About</a>
                </div>
                <div class="footer-col">
                    <h4>Work With Us</h4>
                    <a href="templates.html">Templates</a>
                    <a href="#">Services</a>
                    <a href="#">Contact</a>
                </div>
                <div class="footer-col">
                    <h4>Legal</h4>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Use</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Devark Studio.</p>
                <p>Equal opportunities employer.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <script>
        const JOBS = [{
                id: 1,
                title: 'Senior Frontend Engineer',
                dept: 'engineering',
                type: 'Full-time',
                location: 'Remote (Global)',
                desc: 'Lead frontend architecture on client-facing builds using Next.js, Tailwind, and GSAP. You have 4+ years of experience and strong opinions about performance.'
            },
            {
                id: 2,
                title: 'Full-Stack Developer (PHP/Next.js)',
                dept: 'engineering',
                type: 'Full-time',
                location: 'Remote (Africa/EU)',
                desc: 'Build and maintain full-stack applications across our client portfolio. You\'re comfortable in both Laravel and Next.js environments.'
            },
            {
                id: 3,
                title: 'UI/UX Designer',
                dept: 'design',
                type: 'Full-time',
                location: 'Remote (Global)',
                desc: 'Design pixel-perfect interfaces in Figma. You think in systems, obsess over micro-interactions, and know when to break the grid.'
            },
            {
                id: 4,
                title: 'Motion Designer',
                dept: 'design',
                type: 'Contract',
                location: 'Remote',
                desc: 'Create scroll-triggered animations, micro-interactions, and branded motion assets. Proficiency in GSAP and After Effects required.'
            },
            {
                id: 5,
                title: 'Growth & SEO Strategist',
                dept: 'marketing',
                type: 'Full-time',
                location: 'Remote (Africa)',
                desc: 'Drive organic growth across our studio and client sites. You combine technical SEO with content strategy and can read a Core Web Vitals report cold.'
            },
            {
                id: 6,
                title: 'Project Manager',
                dept: 'operations',
                type: 'Full-time',
                location: 'Hybrid (Lagos)',
                desc: 'Keep client projects on track, on budget, and on brief. You\'re comfortable with Agile, calm under pressure, and a clear communicator.'
            },
        ];

        let currentDept = 'all';

        function renderJobs() {
            const list = document.getElementById('jobsList');
            const noRole = document.getElementById('noRole');
            const filtered = JOBS.filter(j => currentDept === 'all' || j.dept === currentDept);
            document.getElementById('jobCount').textContent = filtered.length;
            if (filtered.length === 0) {
                list.innerHTML = '';
                noRole.style.display = 'block';
                return;
            }
            noRole.style.display = 'none';
            list.innerHTML = filtered.map(j => `
    <div class="job-card reveal" onclick="openModal(${JSON.stringify(j).replace(/"/g,'&quot;')})">
      <div class="job-info">
        <div class="job-meta">
          <span class="job-tag">${j.dept.charAt(0).toUpperCase()+j.dept.slice(1)}</span>
          <span class="job-type">${j.type}</span>
          <span class="job-location">
            <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
            ${j.location}
          </span>
        </div>
        <h3>${j.title}</h3>
        <p>${j.desc}</p>
      </div>
      <div class="job-arrow">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </div>
    </div>
  `).join('');
            // re-observe
            list.querySelectorAll('.job-card.reveal').forEach(el => {
                const obs = new IntersectionObserver(entries => {
                    entries.forEach(e => {
                        if (e.isIntersecting) {
                            e.target.classList.add('visible');
                            obs.unobserve(e.target);
                        }
                    });
                }, {
                    threshold: 0.05
                });
                obs.observe(el);
            });
        }

        document.getElementById('jobFilters').addEventListener('click', e => {
            const btn = e.target.closest('.job-filter-btn');
            if (!btn) return;
            document.querySelectorAll('.job-filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentDept = btn.dataset.dept;
            renderJobs();
        });

        renderJobs();

        // Modal
        function openModal(job) {
            document.getElementById('modalTitle').textContent = job.title;
            document.getElementById('modalOverlay').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('modalOverlay').classList.remove('open');
            document.body.style.overflow = '';
        }
        document.getElementById('modalOverlay').addEventListener('click', e => {
            if (e.target === document.getElementById('modalOverlay')) closeModal();
        });

        // File drop
        const fileDrop = document.getElementById('fileDrop');
        const fileInput = document.getElementById('fileInput');
        fileDrop.addEventListener('click', () => fileInput.click());
        fileDrop.addEventListener('dragover', e => {
            e.preventDefault();
            fileDrop.style.borderColor = 'var(--blue-light)';
        });
        fileDrop.addEventListener('dragleave', () => {
            fileDrop.style.borderColor = '';
        });
        fileDrop.addEventListener('drop', e => {
            e.preventDefault();
            fileDrop.style.borderColor = '';
            if (e.dataTransfer.files[0]) fileDrop.querySelector('p').textContent = '✓ ' + e.dataTransfer.files[0].name;
        });
        fileInput.addEventListener('change', () => {
            if (fileInput.files[0]) fileDrop.querySelector('p').textContent = '✓ ' + fileInput.files[0].name;
        });

        // Submit
        document.getElementById('submitBtn').addEventListener('click', () => {
            const btn = document.getElementById('submitBtn');
            btn.textContent = '✓ Application Sent!';
            btn.style.background = '#059669';
            setTimeout(() => {
                closeModal();
                btn.textContent = 'Submit Application';
                btn.style.background = '';
            }, 1800);
        });

        // GSAP hero
        window.addEventListener('load', () => {
            if (typeof gsap === 'undefined') return;
            const tl = gsap.timeline({
                defaults: {
                    ease: 'power3.out'
                }
            });
            tl.from('#chEyebrow', {
                    opacity: 0,
                    y: 20,
                    duration: 0.6
                })
                .from('#chTitle', {
                    opacity: 0,
                    y: 35,
                    duration: 0.8
                }, '-=0.2')
                .from('#chSub', {
                    opacity: 0,
                    y: 20,
                    duration: 0.7
                }, '-=0.3')
                .from('.careers-hero .btn-primary', {
                    opacity: 0,
                    y: 15,
                    duration: 0.5
                }, '-=0.3');
        });
    </script>
</body>

</html>