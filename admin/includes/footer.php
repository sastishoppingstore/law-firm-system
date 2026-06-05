<?php
/**
 * Admin Panel Footer
 */
?>
        </div><!-- End Content Area -->
        
        <!-- Footer -->
        <footer style="padding: 20px 30px; border-top: 1px solid #e2e8f0; margin-top: 30px;">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="m-0 text-muted" style="font-size: 13px;">
                        &copy; <?php echo date('Y'); ?> <?php echo $settings->getSiteName(); ?> - Admin Panel
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="m-0 text-muted" style="font-size: 13px;">Version 1.0</p>
                </div>
            </div>
        </footer>
    </div><!-- End Main Content -->
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Sidebar Toggle (Mobile)
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('show');
        });
        
        // Confirm delete actions
        document.querySelectorAll('.btn-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>
