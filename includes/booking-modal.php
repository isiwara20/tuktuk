<!-- Booking Modal -->
<div id="booking-modal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/80 backdrop-blur-sm hidden transition-opacity duration-300">
    <div class="relative w-full max-w-lg max-h-[92vh] overflow-y-auto bg-white rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-200">
        
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 text-white p-6 relative">
            <button class="close-booking-modal absolute top-5 right-5 w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-red-600 flex items-center justify-center text-white shadow-md">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold font-heading">Book Your Kalpitiya Adventure</h3>
                    <p class="text-xs text-slate-300">Fast confirmation via WhatsApp or Call</p>
                </div>
            </div>
        </div>

        <!-- Form response alert area -->
        <div id="form-response" class="px-6 pt-4"></div>

        <!-- Booking Form -->
        <form id="booking-form" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Select Activity *</label>
                <div class="relative">
                    <select id="activity-select" name="activity" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-slate-800 text-sm appearance-none font-medium">
                        <option value="">-- Choose an Experience --</option>
                        <?php foreach ($activities as $act): ?>
                            <option value="<?= htmlspecialchars($act['title']) ?>"><?= htmlspecialchars($act['title']) ?> (<?= $act['price'] ?>)</option>
                        <?php endforeach; ?>
                        <option value="Custom Sri Lanka Round Tour">Custom Sri Lanka Round Tour</option>
                        <option value="Airport Pickup / Transfer">Airport Pickup / Transfer</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Full Name *</label>
                    <input type="text" name="name" required placeholder="John Doe" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-slate-800 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Phone / WhatsApp *</label>
                    <input type="tel" name="phone" required placeholder="+94 75 159 2032" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-slate-800 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Tour Date</label>
                    <input type="date" name="date" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-slate-800 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Guests / Passengers</label>
                    <input type="number" name="guests" min="1" max="50" value="2" 
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-slate-800 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Special Requests or Hotel Location</label>
                <textarea name="notes" rows="2" placeholder="e.g. Hotel pickup in Kalpitiya, morning safari slot..." 
                          class="w-full px-4 py-2 rounded-xl border border-slate-200 focus:ring-2 focus:ring-red-500 focus:outline-none bg-slate-50 text-slate-800 text-sm"></textarea>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="flex-1 py-3 px-6 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl shadow-lg shadow-red-600/30 transition flex items-center justify-center gap-2">
                    <i class="fa-regular fa-paper-plane"></i>
                    <span>Confirm & Book on WhatsApp</span>
                </button>
            </div>
            
            <p class="text-[11px] text-center text-slate-400">
                <i class="fa-solid fa-lock text-slate-300"></i> No advance payment required for inquiry. Instant WhatsApp confirmation.
            </p>
        </form>
    </div>
</div>
