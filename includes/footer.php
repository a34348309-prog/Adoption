    </main>
    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <a href="index.php" class="logo">Paws<span>Home</span></a>
                <p style="margin-top: 16px; color: var(--muted); font-size: 0.95rem;">Building a world where every pet has a loving home and a trusted companion.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="adopt.php">Adopt a Pet</a></li>
                    <li><a href="sitters.php">Find a Sitter</a></li>
                    <li><a href="index.php">How It Works</a></li>
                    <li><a href="index.php">Stories</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Resources</h4>
                <ul>
                    <li><a href="#">Pet Care Tips</a></li>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Partner Shelters</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact Us</h4>
                <ul>
                    <li>📧 hello@pawshome.com</li>
                    <li>📞 (555) 123-4567</li>
                    <li>📍 123 Pet Street, NY</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?php echo date('Y'); ?> PawsHome. All rights reserved. Made with ❤️ for pets everywhere.
        </div>
    </footer>
    
    <script>
        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (navbar) {
                if (window.scrollY > 20) {
                    navbar.classList.add('nav-scrolled');
                } else {
                    navbar.classList.remove('nav-scrolled');
                }
            }
        });

        // Mobile Menu Toggle
        const navToggle = document.getElementById('nav-toggle');
        const navMenu = document.getElementById('nav-menu');
        if (navToggle && navMenu) {
            navToggle.addEventListener('click', () => {
                navMenu.classList.toggle('nav-open');
            });
        }

        // Media Query fix for nav-hamburger display
        const checkMediaQuery = () => {
            if (navToggle && navMenu) {
                if (window.innerWidth <= 768) {
                    navToggle.style.display = 'block';
                } else {
                    navToggle.style.display = 'none';
                    navMenu.classList.remove('nav-open');
                }
            }
        };
        
        window.addEventListener('resize', checkMediaQuery);
        checkMediaQuery();
    </script>
</body>
</html>