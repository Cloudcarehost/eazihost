<footer style="background: #0a0e17; border-top: 1px solid rgba(55, 65, 81, 0.3);">
    <!-- Main Footer Content -->
    <div class="container max-w-screen-xl mx-auto px-4 py-12 md:py-16">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 md:gap-8">
            <!-- Hosting Solutions Column -->
            <div class="col-span-2 lg:col-span-1">
                <h3 class="text-base font-bold font-montserrat text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">Hosting Solutions</h3>
                <ul class="space-y-2.5">
                    <li><a href="<?php echo e(route('hosting.shared')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Shared Hosting
                        </a></li>
                    <li><a href="<?php echo e(route('hosting.wordpress')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            WordPress Hosting
                        </a></li>
                    <li><a href="<?php echo e(route('hosting.vps')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            VPS Hosting
                        </a></li>
                    <li><a href="<?php echo e(route('hosting.nodejs')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Node.js Hosting
                        </a></li>
                    <li><a href="<?php echo e(route('hosting.dedicated')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Dedicated Server
                        </a></li>
                    <li><a href="<?php echo e(route('hosting.reseller')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Reseller Hosting
                        </a></li>
                    <li><a href="<?php echo e(route('hosting.woocommerce')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            WooCommerce Hosting
                        </a></li>
                </ul>
            </div>

            <!-- Services Column -->
            <div class="col-span-1">
                <h3 class="text-base font-bold font-montserrat text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">Services</h3>
                <ul class="space-y-2.5">
                    <li><a href="<?php echo e(route('domain-name')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Domain Names
                        </a></li>
                    <li><a href="<?php echo e(route('ssl')); ?>" class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            SSL Certificates
                        </a></li>
                    <li><a href="<?php echo e(route('website-migration')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Website Migration
                        </a></li>
                    <li><a href="<?php echo e(route('backups-security')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Backups & Security
                        </a></li>
                    <li><a href="<?php echo e(route('development')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Development
                        </a></li>
                </ul>
            </div>

            <!-- Company Column -->
            <div class="col-span-1">
                <h3 class="text-base font-bold font-montserrat text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">Company</h3>
                <ul class="space-y-2.5">
                    <li><a href="<?php echo e(route('about-us')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            About CloudCareHost
                        </a></li>
                    <li><a href="<?php echo e(route('articles')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Blogs
                        </a></li>
                    <li><a href="<?php echo e(route('contact')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Contact Us
                        </a></li>
                </ul>
            </div>

            <!-- Support Column -->
            <div class="col-span-1">
                <h3 class="text-base font-bold font-montserrat text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">Support</h3>
                <ul class="space-y-2.5">
                    <li><a href="<?php echo e(route('knowledge-base')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Knowledge Base
                        </a></li>
                    <li><a href="<?php echo e(route('articles')); ?>"
                            class="text-gray-400 hover:text-orange-400 transition-colors flex items-center group text-sm">
                            <span class="w-1 h-1 bg-orange-500/50 rounded-full mr-2 group-hover:mr-3 group-hover:bg-orange-400 transition-all"></span>
                            Tutorials
                        </a></li>
                </ul>
            </div>

            <!-- Contact Column -->
            <div class="col-span-2 lg:col-span-1">
                <h3 class="text-base font-bold font-montserrat text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(55, 65, 81, 0.4);">Get in Touch</h3>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <i class="fas fa-phone-alt text-orange-400/70 mt-1 mr-3 w-4 text-sm"></i>
                        <span id="phone" class="hover:text-orange-400 cursor-pointer text-gray-300 text-sm transition-colors">+91 8788217891</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-envelope text-orange-400/70 mt-1 mr-3 w-4 text-sm"></i>
                        <span id="email"
                            class="hover:text-orange-400 cursor-pointer text-gray-300 text-sm transition-colors">support@cloudcarehost.com</span>
                    </li>
                </ul>

                <script>
                    // Select elements by ID for better reliability
                    const phoneElement = document.getElementById('phone');
                    const emailElement = document.getElementById('email');

                    // Phone click → open dialer
                    if (phoneElement) {
                        phoneElement.addEventListener('click', () => {
                            window.location.href = 'tel:+918788217891';
                        });
                    }

                    // Email click → open default mail client
                    if (emailElement) {
                        emailElement.addEventListener('click', () => {
                            window.location.href = 'mailto:support@cloudcarehost.com';
                        });
                    }
                </script>

                <div class="mt-5">
                    <h4 class="text-sm font-semibold text-white mb-3">Follow Us</h4>
                    <div class="flex gap-2.5">
                        <a href="https://www.facebook.com/share/1AztuATB6S/"
                            class="w-9 h-9 rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all transform hover:-translate-y-1" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);">
                            <i class="fab fa-facebook-f text-sm"></i>
                        </a>
                        <a href="https://www.instagram.com/cloudcarehost?igsh=bDNxdXEzaWlrMTc1&utm_source=qr"
                            class="w-9 h-9 rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all transform hover:-translate-y-1" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);">
                            <i class="fab fa-instagram text-sm"></i>
                        </a>
                        <a href="https://www.linkedin.com/company/cloud-care-host/"
                            class="w-9 h-9 rounded-lg flex items-center justify-center text-gray-400 hover:text-white transition-all transform hover:-translate-y-1" style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(55, 65, 81, 0.4);">
                            <i class="fab fa-linkedin-in text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="py-6" style="background: #070a12; border-top: 1px solid rgba(55, 65, 81, 0.2);">
        <div class="container max-w-screen-xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <!-- Copyright -->
                <div class="text-gray-500 text-sm text-center md:text-left">
                    &copy; <?php echo e(date('Y')); ?> Cloud Care Host. All Rights Reserved.
                </div>

                <!-- Legal Links -->
                <div class="flex flex-wrap justify-center gap-4 md:gap-6">
                    <a href="<?php echo e(route('terms')); ?>"
                        class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Terms of Service</a>
                    <a href="<?php echo e(route('privacy.policy')); ?>"
                        class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Privacy Policy</a>
                    <a href="<?php echo e(route('refund-policy')); ?>"
                        class="text-gray-500 hover:text-orange-400 text-sm transition-colors">Refund Policy</a>
                </div>

                <!-- Payment Methods -->
                <div class="flex gap-3 text-gray-500 text-xl">
                    <i class="fab fa-cc-visa hover:text-gray-300 transition-colors"></i>
                    <i class="fab fa-cc-mastercard hover:text-gray-300 transition-colors"></i>
                    <i class="fab fa-cc-amex hover:text-gray-300 transition-colors"></i>
                    <i class="fab fa-cc-paypal hover:text-gray-300 transition-colors"></i>
                </div>
            </div>
        </div>
    </div>

</footer><?php /**PATH C:\xampp\htdocs\website\resources\views/user/partials/footer.blade.php ENDPATH**/ ?>