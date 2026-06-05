<?php
// Footer template - requires header to have been included
$settings = $settings ?? new Settings();
$isUrdu = Session::isUrdu();
$contact = $settings->getContactInfo();
$social = $settings->getSocialLinks();
$hours = $settings->getBusinessHours();
?>
    <!-- CTA Section -->
    <section class="cta-section py-5" style="background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%); position: relative; overflow: hidden;">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center">
                <div class="col-lg-8 text-center text-lg-start">
                    <h2 class="text-white mb-3" style="font-family: 'Playfair Display', serif;"><?php echo Language::get('hero_title'); ?></h2>
                    <p class="text-white-50 mb-0 fs-5"><?php echo Language::get('hero_description'); ?></p>
                </div>
                <div class="col-lg-4 text-center text-lg-end mt-4 mt-lg-0">
                    <a href="/appointment.php" class="btn btn-lg px-5 py-3" style="background: var(--gold-gradient); color: white; border: none; border-radius: 50px; font-weight: 600; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                        <i class="fas fa-phone-alt me-2"></i><?php echo Language::get('consult_now'); ?>
                    </a>
                </div>
            </div>
        </div>
        <div style="position: absolute; top: -50%; right: -10%; width: 500px; height: 500px; background: rgba(201, 162, 39, 0.1); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -30%; left: -5%; width: 300px; height: 300px; background: rgba(255,255,255,0.03); border-radius: 50%;"></div>
    </section>

    <!-- Footer -->
    <footer style="background: var(--dark-color); color: #cbd5e0; padding: 60px 0 0;">
        <div class="container">
            <div class="row g-4">
                <!-- About Column -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-4">
                        <div style="width: 45px; height: 45px; background: var(--gold-gradient); border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                            <i class="fas fa-balance-scale text-white"></i>
                        </div>
                        <h4 class="text-white m-0" style="font-family: 'Playfair Display', serif;">
                            <?php echo $isUrdu ? $settings->getSiteNameUrdu() : $settings->getSiteName(); ?>
                        </h4>
                    </div>
                    <p class="mb-4" style="line-height: 1.8;">
                        <?php echo $isUrdu ? $settings->get('footer_text_ur') : $settings->get('footer_text_en'); ?>
                    </p>
                    <div class="social-links">
                        <?php if ($social['facebook'] != '#'): ?>
                        <a href="<?php echo $social['facebook']; ?>" target="_blank" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if ($social['twitter'] != '#'): ?>
                        <a href="<?php echo $social['twitter']; ?>" target="_blank" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if ($social['instagram'] != '#'): ?>
                        <a href="<?php echo $social['instagram']; ?>" target="_blank" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if ($social['linkedin'] != '#'): ?>
                        <a href="<?php echo $social['linkedin']; ?>" target="_blank" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        <?php endif; ?>
                        <?php if ($social['youtube'] != '#'): ?>
                        <a href="<?php echo $social['youtube']; ?>" target="_blank" class="social-icon"><i class="fab fa-youtube"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;"><?php echo Language::get('quick_links'); ?></h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="/"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('home'); ?></a></li>
                        <li><a href="/services.php"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('services'); ?></a></li>
                        <li><a href="/about.php"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('about'); ?></a></li>
                        <li><a href="/contact.php"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('contact'); ?></a></li>
                        <li><a href="/appointment.php"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('book_appointment'); ?></a></li>
                        <li><a href="/admin/login.php"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('admin_panel'); ?></a></li>
                    </ul>
                </div>
                
                <!-- Practice Areas -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;"><?php echo Language::get('practice_areas'); ?></h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="/case.php?slug=tax-law"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('tax_law'); ?></a></li>
                        <li><a href="/case.php?slug=civil-law"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('civil_law'); ?></a></li>
                        <li><a href="/case.php?slug=criminal-law"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('criminal_law'); ?></a></li>
                        <li><a href="/case.php?slug=family-law"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('family_law'); ?></a></li>
                        <li><a href="/case.php?slug=corporate-law"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('corporate_law'); ?></a></li>
                        <li><a href="/services.php"><i class="fas fa-chevron-right me-2 small" style="color: var(--secondary-color);"></i><?php echo Language::get('all_services'); ?>...</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-4" style="font-family: 'Playfair Display', serif;"><?php echo Language::get('our_office'); ?></h5>
                    <ul class="list-unstyled footer-contact">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-3" style="color: var(--secondary-color); width: 20px;"></i>
                            <?php echo $contact['address']; ?>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone-alt me-3" style="color: var(--secondary-color); width: 20px;"></i>
                            <?php echo $contact['phone']; ?>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope me-3" style="color: var(--secondary-color); width: 20px;"></i>
                            <?php echo $contact['email']; ?>
                        </li>
                        <li class="mb-3">
                            <i class="fab fa-whatsapp me-3" style="color: var(--secondary-color); width: 20px;"></i>
                            <?php echo $contact['whatsapp']; ?>
                        </li>
                        <li class="mb-3">
                            <i class="far fa-clock me-3" style="color: var(--secondary-color); width: 20px;"></i>
                            <?php echo $hours['monday_friday']; ?>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Google Map -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="map-container" style="border-radius: 12px; overflow: hidden; height: 300px; border: 3px solid rgba(201, 162, 39, 0.2);">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3402.0!2d74.3436!3d31.5204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzHCsDMxJzEzLjQiTiA3NMKwMjAnMzcuMCJF!5e0!3m2!1sen!2s!4v1234567890" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-top mt-5 pt-4 pb-4" style="border-color: rgba(255,255,255,0.1) !important;">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="m-0">&copy; <?php echo date('Y'); ?> <?php echo $settings->getSiteName(); ?>. <?php echo Language::get('all_rights_reserved'); ?>.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                        <a href="#" class="text-muted text-decoration-none me-3"><?php echo Language::get('privacy_policy'); ?></a>
                        <a href="#" class="text-muted text-decoration-none"><?php echo Language::get('terms_of_service'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $settings->get('whatsapp_number')); ?>" target="_blank" class="whatsapp-float" title="WhatsApp Us">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="/assets/js/main.js"></script>
</body>
</html>
