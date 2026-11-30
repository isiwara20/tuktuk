<?php
// includes/footer.php
?>
    <!-- Floating WhatsApp Action -->
    <a href="https://wa.me/<?= SITE_WHATSAPP ?>" target="_blank" 
       class="floating-whatsapp flex items-center gap-2 px-4 py-3 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full font-bold shadow-xl transition-all"
       title="Chat with us on WhatsApp">
        <i class="fa-brands fa-whatsapp text-2xl"></i>
        <span class="hidden sm:inline text-sm">Chat with Us</span>
    </a>

    <!-- Footer -->
    <footer id="contact" class="relative bg-slate-950 text-white overflow-hidden pt-12 pb-8 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center pb-8 border-b border-white/10">
                
                <!-- Logo & Brand Info -->
                <div class="md:col-span-4 flex items-center gap-4">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full overflow-hidden shadow-2xl flex-shrink-0 flex items-center justify-center filter drop-shadow-md">
                        <img src="assets/images/logo.png" alt="Tuk Tuk Kalpitiya" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h4 class="font-extrabold text-2xl tracking-tight leading-none">
                            Tuk Tuk <span class="text-red-500">KALPITIYA</span>
                        </h4>
                        <p class="text-xs uppercase tracking-widest text-slate-400 font-semibold mt-1">
                            TOURS & ACTIVITIES
                        </p>
                    </div>
                </div>

                <!-- Address -->
                <div class="md:col-span-3 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-red-600/20 text-red-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="text-xs text-slate-300 leading-relaxed">
                        <p class="font-bold text-white text-sm">Kalpitiya Office</p>
                        <p><?= SITE_ADDRESS ?></p>
                    </div>
                </div>

                <!-- Contact & WhatsApp -->
                <div class="md:col-span-3 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-red-600/20 text-red-500 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div class="text-xs text-slate-300 leading-relaxed">
                        <a href="tel:<?= SITE_PHONE ?>" class="font-bold text-white text-sm hover:text-red-400 transition">
                            <?= SITE_PHONE ?>
                        </a>
                        <p class="text-slate-400">(Call / WhatsApp Available 24/7)</p>
                    </div>
                </div>

                <!-- Social Follow Us -->
                <div class="md:col-span-2 flex flex-col items-start md:items-end gap-2">
                    <span class="text-xs uppercase font-bold tracking-wider text-slate-400">Follow Us</span>
                    <div class="flex items-center gap-2">
                        <a href="<?= $social_links['facebook'] ?>" target="_blank" class="w-8 h-8 rounded-full bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center text-sm transition" title="Facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="<?= $social_links['instagram'] ?>" target="_blank" class="w-8 h-8 rounded-full bg-gradient-to-tr from-amber-500 via-pink-600 to-purple-600 hover:opacity-90 text-white flex items-center justify-center text-sm transition" title="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="<?= $social_links['youtube'] ?>" target="_blank" class="w-8 h-8 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center text-sm transition" title="YouTube">
                            <i class="fa-brands fa-youtube"></i>
                        </a>
                        <a href="<?= $social_links['tiktok'] ?>" target="_blank" class="w-8 h-8 rounded-full bg-black border border-white/20 hover:border-white text-white flex items-center justify-center text-sm transition" title="TikTok">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright & Tour Disclaimer -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 gap-4">
                <p>&copy; <?= date('Y') ?> Tuk Tuk Kalpitiya Tours & Activities. All Rights Reserved. &bull; Developed by <a href="https://www.facebook.com/chandilagroups/" target="_blank" rel="noopener noreferrer" class="text-slate-400 hover:text-red-400 font-semibold underline decoration-slate-600 underline-offset-2 transition">Chandila</a></p>
                <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                    <a href="#about" class="hover:text-slate-300 transition">About Us</a>
                    <a href="#activities" class="hover:text-slate-300 transition">Tours & Safari</a>
                    <a href="submit-review.php" class="text-amber-400 hover:text-amber-300 transition font-semibold"><i class="fa-solid fa-star text-[10px]"></i> Leave a Review</a>
                    <a href="#" class="open-booking-modal hover:text-red-400 transition">Book Online</a>
                    <a href="admin/login.php" class="text-slate-500 hover:text-slate-300 transition"><i class="fa-solid fa-lock text-[10px]"></i> Admin</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modals -->
    <?php require_once __DIR__ . '/activity-modal.php'; ?>
    <?php require_once __DIR__ . '/booking-modal.php'; ?>
    <?php require_once __DIR__ . '/lightbox-modal.php'; ?>

    <!-- Main JavaScript -->
    <script src="assets/js/main.js" defer></script>
</body>
</html>
