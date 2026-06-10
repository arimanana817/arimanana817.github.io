<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I.S.P - Sécurité Professionnelle | Protection & Services</title>
    <meta name="description" content="I.S.P - Votre partenaire en sécurité professionnelle : gardiennage, surveillance électronique, sécurité incendie et services domestiques.">
    <meta name="keywords" content="sécurité, gardiennage, surveillance, protection, Madagascar, ISP">

    <link rel="icon" href="Admin/assets/img/logo-isp.svg">
    <meta name="theme-color" content="#0a192f">
    <script>if(localStorage.getItem('theme')==='light'){document.documentElement.classList.add('light-mode')}</script>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/solid.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/brands.min.css">
    <link rel="stylesheet" href="assets/css/acceuil.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="logo" onclick="window.location.hash='#home'">
            <div class="logo-icon">
                <img src="Admin/assets/img/logo-isp.svg" alt="I.S.P" width="45" height="45">
            </div>
            <span class="logo-text"><span class="sigle">I.S.P</span></span>
        </div>

        <ul class="nav-links" id="navLinks">
            <li><a href="#home">Accueil</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#about">À propos</a></li>
            <li><a href="#contact">Contact</a></li>
            <li>
                <a href="#" onclick="event.preventDefault(); toggleTheme()">
                    <i class="fas fa-moon" id="themeIcon"></i>
                </a>
            </li>
            <li>
                <a href="Admin/login.html" class="alert-button">
                    <i class="fas fa-shield-alt"></i> Espace client
                </a>
            </li>
        </ul>

        <div class="hamburger" id="hamburger" onclick="toggleMenu()">
            <span></span><span></span><span></span><span></span>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="hero-particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>

        <div class="hero-background">
            <div class="hero-overlay"></div>
        </div>

        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-shield-halved"></i> Sécurité Professionnelle
            </div>
            <h1 class="hero-title">Votre sécurité,<br>notre <span style="color: var(--accent-blue);">mission</span></h1>
            <p class="hero-subtitle">I.S.P vous offre des solutions de sécurité complètes : gardiennage, surveillance électronique, sécurité incendie et services domestiques. Une équipe qualifiée pour votre tranquillité.</p>
            <div class="hero-buttons">
                <a href="#services" class="hero-btn btn-primary">
                    <span>Nos services</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="#contact" class="hero-btn btn-secondary">
                    <span>Nous contacter</span>
                    <i class="fas fa-phone"></i>
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat-item">
                    <span class="hero-stat-number" data-target="150">0</span>
                    <span class="hero-stat-label">Agents</span>
                </div>
                <div class="hero-stat-item">
                    <span class="hero-stat-number" data-target="500">0</span>
                    <span class="hero-stat-label">Clients</span>
                </div>
                <div class="hero-stat-item">
                    <span class="hero-stat-number" data-target="10">0</span>
                    <span class="hero-stat-label">Années</span>
                </div>
            </div>
        </div>

        <div class="hero-scroll-indicator" onclick="document.getElementById('services').scrollIntoView({behavior:'smooth'})">
            <div class="scroll-arrow"></div>
            <span>Découvrir</span>
        </div>

        <div class="decoration-circle"></div>
        <div class="decoration-dots">
            <span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section" id="services">
        <div class="services-header">
            <span class="services-subtitle">Nos services</span>
            <h2 class="services-title">Solutions de sécurité adaptées</h2>
            <p class="services-description">Des services professionnels pour protéger vos biens et vos proches</p>
        </div>

        <div class="services-filter">
            <button class="filter-btn active" data-filter="all"><i class="fas fa-th"></i> Tous</button>
            <button class="filter-btn" data-filter="human"><i class="fas fa-user-shield"></i> Sécurité Humaine</button>
            <button class="filter-btn" data-filter="electronic"><i class="fas fa-camera"></i> Électronique</button>
            <button class="filter-btn" data-filter="logistics"><i class="fas fa-truck"></i> Logistique</button>
            <button class="filter-btn" data-filter="domestic"><i class="fas fa-home"></i> Domestique</button>
        </div>

        <div class="services-grid" id="servicesGrid">
            <div class="service-card" data-category="human">
                <div class="service-card-inner">
                    <div class="service-card-badge">Populaire</div>
                    <div class="service-card-image" style="background: linear-gradient(135deg, #1a3a5c, #2a5a8c);">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="service-card-content">
                        <div class="service-card-icon"><i class="fas fa-user-shield"></i></div>
                        <h3 class="service-card-title">Gardiennage</h3>
                        <p class="service-card-description">Agents de sécurité qualifiés pour la protection de vos sites, commerces et événements.</p>
                        <ul class="service-card-features">
                            <li><i class="fas fa-check-circle"></i> Agents formés et certifiés</li>
                            <li><i class="fas fa-check-circle"></i> Surveillance 24h/24 et 7j/7</li>
                            <li><i class="fas fa-check-circle"></i> Rapport d'intervention</li>
                        </ul>
                        <div class="service-card-footer">
                            <a href="#contact" class="service-card-link">
                                <span class="link-text">Demander un devis</span>
                                <span class="link-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                                <span class="link-circle"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service-card" data-category="electronic">
                <div class="service-card-inner">
                    <div class="service-card-image" style="background: linear-gradient(135deg, #1a3a5c, #2a5a8c);">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="service-card-content">
                        <div class="service-card-icon"><i class="fas fa-camera"></i></div>
                        <h3 class="service-card-title">Vidéosurveillance</h3>
                        <p class="service-card-description">Installation et maintenance de systèmes de vidéosurveillance dernière génération.</p>
                        <ul class="service-card-features">
                            <li><i class="fas fa-check-circle"></i> Caméras HD jour/nuit</li>
                            <li><i class="fas fa-check-circle"></i> Accès à distance</li>
                            <li><i class="fas fa-check-circle"></i> Détection intelligente</li>
                        </ul>
                        <div class="service-card-footer">
                            <a href="#contact" class="service-card-link">
                                <span class="link-text">Demander un devis</span>
                                <span class="link-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                                <span class="link-circle"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service-card" data-category="human">
                <div class="service-card-inner">
                    <div class="service-card-image" style="background: linear-gradient(135deg, #2d1b3d, #5a2a5c);">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="service-card-content">
                        <div class="service-card-icon"><i class="fas fa-fire-extinguisher"></i></div>
                        <h3 class="service-card-title">Sécurité Incendie</h3>
                        <p class="service-card-description">Prévention et protection contre les risques d'incendie pour vos locaux.</p>
                        <ul class="service-card-features">
                            <li><i class="fas fa-check-circle"></i> Systèmes d'alarme</li>
                            <li><i class="fas fa-check-circle"></i> Extincteurs et RIA</li>
                            <li><i class="fas fa-check-circle"></i> Formation du personnel</li>
                        </ul>
                        <div class="service-card-footer">
                            <a href="#contact" class="service-card-link">
                                <span class="link-text">Demander un devis</span>
                                <span class="link-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                                <span class="link-circle"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service-card" data-category="electronic">
                <div class="service-card-inner">
                    <div class="service-card-image" style="background: linear-gradient(135deg, #1a3a3a, #2a6a5c);">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="service-card-content">
                        <div class="service-card-icon"><i class="fas fa-bell"></i></div>
                        <h3 class="service-card-title">Systèmes d'Alarme</h3>
                        <p class="service-card-description">Alarmes connectées pour la protection de vos biens et votre tranquillité.</p>
                        <ul class="service-card-features">
                            <li><i class="fas fa-check-circle"></i> Détecteurs de mouvement</li>
                            <li><i class="fas fa-check-circle"></i> Alertes sur smartphone</li>
                            <li><i class="fas fa-check-circle"></i> Télésurveillance 24/7</li>
                        </ul>
                        <div class="service-card-footer">
                            <a href="#contact" class="service-card-link">
                                <span class="link-text">Demander un devis</span>
                                <span class="link-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                                <span class="link-circle"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service-card" data-category="logistics">
                <div class="service-card-inner">
                    <div class="service-card-image" style="background: linear-gradient(135deg, #2a1a1a, #5a2a2a);">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="service-card-content">
                        <div class="service-card-icon"><i class="fas fa-truck"></i></div>
                        <h3 class="service-card-title">Services Logistiques</h3>
                        <p class="service-card-description">Solutions logistiques sécurisées pour le transport et la gestion de vos biens.</p>
                        <ul class="service-card-features">
                            <li><i class="fas fa-check-circle"></i> Transport sécurisé</li>
                            <li><i class="fas fa-check-circle"></i> Gestion de flotte</li>
                            <li><i class="fas fa-check-circle"></i> Suivi en temps réel</li>
                        </ul>
                        <div class="service-card-footer">
                            <a href="#contact" class="service-card-link">
                                <span class="link-text">Demander un devis</span>
                                <span class="link-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                                <span class="link-circle"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="service-card" data-category="domestic">
                <div class="service-card-inner">
                    <div class="service-card-image" style="background: linear-gradient(135deg, #1a2a3a, #3a5a7a);">
                        <div class="image-overlay"></div>
                    </div>
                    <div class="service-card-content">
                        <div class="service-card-icon"><i class="fas fa-home"></i></div>
                        <h3 class="service-card-title">Services Domestiques</h3>
                        <p class="service-card-description">Solutions de sécurité pour votre domicile et votre famille.</p>
                        <ul class="service-card-features">
                            <li><i class="fas fa-check-circle"></i> Gardiennage résidentiel</li>
                            <li><i class="fas fa-check-circle"></i> Domotique sécurisée</li>
                            <li><i class="fas fa-check-circle"></i> Assistance 24/7</li>
                        </ul>
                        <div class="service-card-footer">
                            <a href="#contact" class="service-card-link">
                                <span class="link-text">Demander un devis</span>
                                <span class="link-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                                <span class="link-circle"></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About / Contact Section -->
    <section class="solutions-section" id="about" style="padding-bottom: 2rem;">
        <div class="services-header">
            <span class="services-subtitle">À propos</span>
            <h2 class="services-title">Qui sommes-nous ?</h2>
            <p class="services-description" style="max-width: 700px;">
                <strong>I.S.P (International Security Protection)</strong> est une entreprise leader dans le domaine de la sécurité professionnelle à Madagascar. 
                Forts de plus de 10 ans d'expérience, nous mettons notre expertise au service de particuliers et d'entreprises.
            </p>
            <div style="max-width: 700px; margin: 2rem auto 0; text-align: left; color: var(--text-muted); line-height: 1.8;">
                <p style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--accent-green); margin-right: 0.5rem;"></i> Plus de <strong>150 agents</strong> qualifiés et formés</p>
                <p style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--accent-green); margin-right: 0.5rem;"></i> <strong>500+ clients</strong> satisfaits à travers Madagascar</p>
                <p style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--accent-green); margin-right: 0.5rem;"></i> Services certifiés aux <strong>normes internationales</strong></p>
                <p style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--accent-green); margin-right: 0.5rem;"></i> Intervention rapide <strong>24h/24 et 7j/7</strong></p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="solutions-section" id="contact" style="background: var(--bg-color);">
        <div class="services-header">
            <span class="services-subtitle">Contact</span>
            <h2 class="services-title">Parlons de votre sécurité</h2>
            <p class="services-description">Contactez-nous pour un devis personnalisé</p>
        </div>

        <div style="max-width: 800px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
            <div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="footer-contact-text">
                        <strong>Adresse</strong>
                        Villa Kintana Terrain Barcelone Anosiala<br>Ambonhidratrimo 105
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fas fa-phone"></i></div>
                    <div class="footer-contact-text">
                        <strong>Téléphone</strong>
                        034 11 70 118
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="footer-contact-text">
                        <strong>Email</strong>
                        isp.randria@gmail.com
                    </div>
                </div>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div>
                <form action="assets/contact_handler.php" method="POST" class="contact-form">
                    <input type="text" name="name" placeholder="Votre nom" required>
                    <input type="email" name="email" placeholder="Votre email" required>
                    <input type="text" name="subject" placeholder="Sujet" required>
                    <textarea name="message" placeholder="Votre message" rows="4" required></textarea>
                    <button type="submit" class="hero-btn btn-primary" style="justify-content: center;">
                        <i class="fas fa-paper-plane"></i> Envoyer
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-wave"></div>
        <div class="footer-content">
            <div class="footer-column">
                <h3><i class="fas fa-shield-halved" style="color: var(--accent-blue); margin-right: 0.5rem;"></i> I.S.P</h3>
                <p style="color: var(--text-muted); line-height: 1.6;">Votre partenaire de confiance en sécurité professionnelle depuis plus de 10 ans.</p>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Liens rapides</h3>
                <ul class="footer-links">
                    <li><a href="#home"><i class="fas fa-chevron-right"></i> Accueil</a></li>
                    <li><a href="#services"><i class="fas fa-chevron-right"></i> Services</a></li>
                    <li><a href="#about"><i class="fas fa-chevron-right"></i> À propos</a></li>
                    <li><a href="#contact"><i class="fas fa-chevron-right"></i> Contact</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Services</h3>
                <ul class="footer-links">
                    <li><a href="#services"><i class="fas fa-chevron-right"></i> Gardiennage</a></li>
                    <li><a href="#services"><i class="fas fa-chevron-right"></i> Vidéosurveillance</a></li>
                    <li><a href="#services"><i class="fas fa-chevron-right"></i> Sécurité Incendie</a></li>
                    <li><a href="#services"><i class="fas fa-chevron-right"></i> Alarme</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact</h3>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="footer-contact-text">
                        <strong>Adresse</strong>
                        Villa Kintana, Anosiala<br>Ambonhidratrimo 105
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fas fa-phone"></i></div>
                    <div class="footer-contact-text">
                        <strong>Téléphone</strong>
                        034 11 70 118
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="footer-contact-text">
                        <strong>Email</strong>
                        isp.randria@gmail.com
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <a href="#home" class="footer-logo">
                <i class="fas fa-shield-halved"></i> I.S.P
            </a>
            <span>&copy; <?= date('Y') ?> I.S.P - Sécurité Professionnelle. Tous droits réservés.</span>
            <div class="footer-legal-links">
                <a href="#">Mentions légales</a>
                <a href="#">Politique de confidentialité</a>
            </div>
        </div>
    </footer>

    <script>
        // Menu hamburger
        function toggleMenu() {
            document.getElementById('navLinks').classList.toggle('active');
            document.getElementById('hamburger').classList.toggle('open');
        }

        document.getElementById('navLinks').querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('navLinks').classList.remove('active');
                document.getElementById('hamburger').classList.remove('open');
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Theme toggle
        function toggleTheme() {
            document.documentElement.classList.toggle('light-mode');
            const icon = document.getElementById('themeIcon');
            if (document.documentElement.classList.contains('light-mode')) {
                icon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'light');
            } else {
                icon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'dark');
            }
        }

        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('light-mode');
            document.getElementById('themeIcon').className = 'fas fa-sun';
        }

        // Service filter
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const filter = this.dataset.filter;
                document.querySelectorAll('.service-card').forEach(card => {
                    if (filter === 'all' || card.dataset.category === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Animated counters
        function animateCounters() {
            document.querySelectorAll('.hero-stat-number').forEach(counter => {
                const target = parseInt(counter.dataset.target);
                let current = 0;
                const increment = Math.ceil(target / 60);
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    counter.textContent = current + '+';
                }, 30);
            });
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.disconnect();
                }
            });
        });
        observer.observe(document.querySelector('.hero-stats'));

        // Smooth scroll for all anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });
    </script>
</body>
</html>