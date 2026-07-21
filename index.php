<?php require __DIR__ . '/ajax.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-0LY0HY7L01');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Urban Jacket Studio - Discover premium flight bombers, technical windbreakers, sustainable insulation fabrics, and urban layering guidelines.">
    <title>Urban Jacket Studio | Technical Outerwear & Streetwear Jackets</title>
    
    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header Navigation -->
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">Urban<span>Jacket</span></a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="collections.html">Collections</a></li>
                <li><a href="blog/index.html">Blogs</a></li>
                <li><a href="privacy-policy.html">Privacy Policy</a></li>
                <li><a href="terms.html">Terms & Conditions</a></li>
            </ul>
            <button class="menu-btn" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content reveal-item">
                <span class="hero-badge">Technical Streetwear</span>
                <h1>SHIELD THE ELEMENTS. STATEMENT OUTERWEAR.</h1>
                <p class="hero-desc">Explore our curated collections of flight bombers, weatherproof technical windbreakers, and heavy raw denim jackets. Woven with abrasion-resistant shells and insulated for sub-zero protection.</p>
                <div class="hero-btns">
                    <a href="collections.html" class="btn btn-primary">Shop Catalog</a>
                    <a href="blog/index.html" class="btn btn-secondary">Read Journal</a>
                </div>
            </div>
            <div class="hero-image-wrapper reveal-item">
                <div class="hero-image-container">
                    <img src="https://images.unsplash.com/photo-1544441893-675973e31985?auto=format&fit=crop&q=80&w=800" alt="Model wearing premium technical streetwear windbreaker" loading="lazy">
                </div>
            </div>
        </section>

        <!-- Highlights Section -->
        <section id="categories">
            <div class="section-title reveal-item">
                <h2>THE OUTERWEAR PILLARS</h2>
                <p>Abraision-resistant structures, seam-sealed water protection, and recycled thermal linings.</p>
            </div>
            
            <div class="features-grid">
                <!-- Category 1 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <span class="feature-badge">Heritage</span>
                        <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&q=80&w=600" alt="Heritage leather flight bomber jacket close up" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <h3>THE FLIGHT BOMBER</h3>
                        <p class="luxury-desc">Designed with water-repellent nylon shells, ribbed knit collars, and utility sleeve pockets. A classic military flight design updated for modern streets.</p>
                    </div>
                </div>

                <!-- Category 2 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <span class="feature-badge">Technical</span>
                        <img src="https://images.unsplash.com/photo-1548883354-7622d03aca27?auto=format&fit=crop&q=80&w=600" alt="Weatherproof sports windbreaker detailing" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <h3>THE TECH WINDBREAKER</h3>
                        <p class="luxury-desc">Crafted with three-layer laminated waterproof membranes, taped internal seams, and adjustable storm hoods. Ultimate weather shielding.</p>
                    </div>
                </div>

                <!-- Category 3 -->
                <div class="luxury-card reveal-item">
                    <div class="feature-img-wrapper">
                        <span class="feature-badge">Utility</span>
                        <img src="https://images.unsplash.com/photo-1576995853123-5a10305d93c0?auto=format&fit=crop&q=80&w=600" alt="Raw denim rugged jacket fabric close up" loading="lazy">
                    </div>
                    <div class="feature-content">
                        <h3>THE RAW DENIM</h3>
                        <p class="luxury-desc">Crafted from heavy 14oz selvedge denim. Features reinforced double-needle chain stitching, custom brass hardware, and chest utility pockets.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter Section -->
        <section class="newsletter-section reveal-item">
            <div class="luxury-card newsletter-box">
                <h2>JOIN THE NETWORK</h2>
                <p>Subscribe to receive early notifications on limited product drops, material test journals, and styling updates.</p>
                <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Welcome to the Urban Jacket Studio Network!');">
                    <input type="email" class="newsletter-input" placeholder="Enter your email address" required aria-label="Email address">
                    <button type="submit" class="btn btn-accent">Subscribe</button>
                </form>
            </div>
        </section>

        <!-- Blog Highlights Section -->
        <section class="recent-blogs">
            <div class="section-title reveal-item">
                <h2>FROM THE STUDIO JOURNAL</h2>
                <p>Technical analyses of outerwear fabrics, historical garment reviews, and styling guides.</p>
            </div>
            
            <div class="blog-grid">
                <!-- Blog 1 -->
                <div class="luxury-card blog-card reveal-item">
                    <span class="blog-tag">Maintenance</span>
                    <h3>Heritage Leather: How to Clean and Maintain Leather Jackets</h3>
                    <p class="blog-excerpt">Explore preservation methods: leather cleaners, moisture conditioning, and safe storage habits to secure skins from cracking.</p>
                    <a href="blog/leather-care.html" class="blog-link">Read Article &rarr;</a>
                </div>

                <!-- Blog 2 -->
                <div class="luxury-card blog-card reveal-item">
                    <span class="blog-tag">History</span>
                    <h3>From Flight Deck to Street: A History of the Bomber Jacket</h3>
                    <p class="blog-excerpt">Follow the evolution of the flight jacket from WWII military pilots to punk subcultures and modern high-fashion runways.</p>
                    <a href="blog/bomber-history.html" class="blog-link">Read Article &rarr;</a>
                </div>

                <!-- Blog 3 -->
                <div class="luxury-card blog-card reveal-item">
                    <span class="blog-tag">Material Science</span>
                    <h3>Eco-Friendly Insulation: Sustainable Fabrics in Outerwear</h3>
                    <p class="blog-excerpt">Compare modern insulation materials: recycled down, plant-based synthetic fills, and biodegradable weather shells.</p>
                    <a href="blog/sustainable-fabrics.html" class="blog-link">Read Article &rarr;</a>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 4rem;" class="reveal-item">
                <a href="blog/index.html" class="btn btn-secondary">View All Journal Articles</a>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-col" style="flex: 1.5;">
                <a href="index.php" class="logo" style="margin-bottom: 1.5rem; display: inline-block;">Urban<span>Jacket</span></a>
                <p>Urban Jacket Studio celebrates technical outerwear design, durable case-hardened textiles, and modern streetwear styling. We build for longevity and visual authority.</p>
            </div>
            <div class="footer-col">
                <h4>Menu</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="collections.html">Collections</a></li>
                    <li><a href="blog/index.html">Blogs / Journal</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Compliance</h4>
                <ul>
                    <li><a href="privacy-policy.html">Privacy Policy</a></li>
                    <li><a href="terms.html">Terms & Conditions</a></li>
                    <li><a href="disclaimer.html">Disclaimer</a></li>
                    <li><a href="cookies.html">Cookies Policy</a></li>
                </ul>
            </div>
            <div class="footer-col" style="flex: 1.2;">
                <h4>Atelier Details</h4>
                <p><strong>Address:</strong><br>181 Mercer Street, New York, NY 10012, United States</p>
                <p><strong>Phone:</strong><br>+1-888-777-5845</p>
                <p><strong>Email:</strong><br>concierge@urbanjacketstudio.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Urban Jacket Studio. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="privacy-policy.html">Privacy Policy</a>
                <a href="terms.html">Terms</a>
                <a href="cookies.html">Cookies</a>
            </div>
        </div>
    </footer>

    <!-- Cookie Consent Popup Banner -->
    <div class="cookie-banner" id="cookieConsentBanner">
        <h4 class="cookie-title">We Value Your Privacy</h4>
        <p class="cookie-text">We use cookies to analyze web traffic metrics, verify shopping security, and deliver personalized outerwear recommendations. By clicking "Accept All", you agree to our policies.</p>
        <div class="cookie-btns">
            <button class="btn btn-primary" id="acceptCookiesBtn">Accept All</button>
            <button class="btn btn-secondary" id="rejectCookiesBtn">Reject</button>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="script.js"></script>
</body>
</html>
