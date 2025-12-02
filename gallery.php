<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Gallery | National Carpet Fitters</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <i class="fas fa-rug logo-icon"></i>
                <h1>National Carpet Fitters</h1>
            </div>
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="gallery.php" class="active">Gallery</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="quote.php" class="btn">Get Quote</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Our Gallery</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>Gallery</span>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery">
        <div class="container">
            <div class="section-title">
                <h2>Our Recent Work</h2>
                <p>Browse through our portfolio of completed projects to see the quality of our work.</p>
            </div>

            <div class="gallery-filters">
                <button class="filter-btn active" data-filter="all">All Projects</button>
                <button class="filter-btn" data-filter="residential">Residential</button>
                <button class="filter-btn" data-filter="commercial">Commercial</button>
                <button class="filter-btn" data-filter="repair">Repairs</button>
            </div>

            <div class="gallery-grid">
                <!-- Residential Projects -->
                <div class="gallery-item" data-category="residential">
                    <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Living Room Carpet">
                    <div class="gallery-overlay">
                        <h3>Modern Living Room</h3>
                        <p>Plush carpet installation in a contemporary home</p>
                    </div>
                </div>
                <div class="gallery-item" data-category="residential">
                    <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Bedroom Carpet">
                    <div class="gallery-overlay">
                        <h3>Luxury Bedroom</h3>
                        <p>Soft carpet fitting for ultimate comfort</p>
                    </div>
                </div>
                <div class="gallery-item" data-category="residential">
                    <img src="https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Staircase Carpet">
                    <div class="gallery-overlay">
                        <h3>Elegant Staircase</h3>
                        <p>Precision staircase carpet installation</p>
                    </div>
                </div>

                <!-- Commercial Projects -->
                <div class="gallery-item" data-category="commercial">
                    <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Office Carpet">
                    <div class="gallery-overlay">
                        <h3>Corporate Office</h3>
                        <p>Durable commercial carpet for busy workspace</p>
                    </div>
                </div>
                <div class="gallery-item" data-category="commercial">
                    <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Hotel Carpet">
                    <div class="gallery-overlay">
                        <h3>Hotel Lobby</h3>
                        <p>Luxury carpet installation for hospitality</p>
                    </div>
                </div>
                <div class="gallery-item" data-category="commercial">
                    <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Retail Carpet">
                    <div class="gallery-overlay">
                        <h3>Retail Space</h3>
                        <p>Heavy-duty carpet for high-traffic area</p>
                    </div>
                </div>

                <!-- Repair Projects -->
                <div class="gallery-item" data-category="repair">
                    <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Carpet Repair">
                    <div class="gallery-overlay">
                        <h3>Stain Removal</h3>
                        <p>Professional cleaning and stain treatment</p>
                    </div>
                </div>
                <div class="gallery-item" data-category="repair">
                    <img src="https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Carpet Restoration">
                    <div class="gallery-overlay">
                        <h3>Water Damage Repair</h3>
                        <p>Complete restoration after flood damage</p>
                    </div>
                </div>
                <div class="gallery-item" data-category="repair">
                    <img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Seam Repair">
                    <div class="gallery-overlay">
                        <h3>Seam Repair</h3>
                        <p>Professional seam fixing for seamless appearance</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Like What You See?</h2>
            <p>Let us transform your space with our professional carpet fitting services.</p>
            <a href="contact.php" class="btn">Get Your Free Quote</a>
        </div>
    </section>

    <!-- Footer -->
    <?php include('footer.html'); ?>

    <script>
        // Mobile menu toggle
        document.querySelector('.mobile-menu-btn').addEventListener('click', function() {
            document.querySelector('nav').classList.toggle('active');
        });

        // Gallery filtering
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                
                // Add active class to clicked button
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                
                // Show/hide gallery items based on filter
                document.querySelectorAll('.gallery-item').forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>