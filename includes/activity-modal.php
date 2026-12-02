<!-- Activity Detail Overlay Modal -->
<div id="activity-detail-modal" class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-950/85 backdrop-blur-sm hidden transition-opacity duration-300">
    <div class="relative w-full max-w-2xl max-h-[92vh] overflow-y-auto bg-white rounded-3xl shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-200">
        
        <!-- Modal Close Button -->
        <button id="close-activity-modal" class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-black/60 hover:bg-red-600 text-white flex items-center justify-center transition shadow-lg">
            <i class="fa-solid fa-xmark text-sm"></i>
        </button>

        <!-- Top Header Image Slider with Badge -->
        <div id="modal-act-gallery-wrap" class="relative aspect-[16/9] w-full bg-slate-900 overflow-hidden select-none">
            <img id="modal-act-img" src="" alt="Tour Image" class="w-full h-full object-cover transition-opacity duration-300">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-transparent pointer-events-none"></div>

            <!-- Photo Counter Badge (shown when multiple images) -->
            <span id="modal-act-counter" class="hidden absolute top-4 left-4 z-20 px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md text-white text-[11px] font-bold border border-white/15">
                1 / 1
            </span>

            <!-- Prev / Next Gallery Arrows (shown when multiple images) -->
            <button id="modal-act-prev" type="button" class="hidden absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/55 hover:bg-red-600 text-white flex items-center justify-center transition shadow-lg border border-white/15" aria-label="Previous photo">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </button>
            <button id="modal-act-next" type="button" class="hidden absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/55 hover:bg-red-600 text-white flex items-center justify-center transition shadow-lg border border-white/15" aria-label="Next photo">
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </button>
            
            <!-- Category Tag & Price on Image -->
            <div class="absolute bottom-4 left-5 right-5 flex items-end justify-between gap-3 text-white pointer-events-none">
                <div>
                    <span id="modal-act-tag" class="px-2.5 py-1 rounded-md bg-amber-400 text-slate-950 font-extrabold text-[10px] uppercase tracking-wider"></span>
                    <h3 id="modal-act-title" class="text-xl sm:text-2xl font-extrabold font-heading mt-1 leading-tight text-white drop-shadow"></h3>
                </div>
                <div class="text-right flex-shrink-0">
                    <span id="modal-act-price" class="text-sm sm:text-base font-extrabold text-amber-300 block drop-shadow"></span>
                    <span id="modal-act-duration" class="text-[11px] text-slate-300 font-medium block"></span>
                </div>
            </div>
        </div>

        <!-- Thumbnail Strip (shown when multiple images) -->
        <div id="modal-act-thumbs" class="hidden px-6 pt-4 flex items-center gap-2 overflow-x-auto no-scrollbar">
            <!-- Populated dynamically -->
        </div>

        <!-- Content Body -->
        <div class="p-6 sm:p-8 space-y-6">
            
            <!-- Detailed Description -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">About This Experience</h4>
                <p id="modal-act-desc" class="text-slate-700 text-sm sm:text-base leading-relaxed"></p>
            </div>

            <!-- Tour Highlights List -->
            <div id="modal-act-highlights-box" class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-2.5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600 flex items-center gap-2">
                    <i class="fa-solid fa-star text-amber-500"></i> Tour Highlights & Inclusions
                </h4>
                <div id="modal-act-highlights" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-700 font-medium">
                    <!-- Populated dynamically -->
                </div>
            </div>

            <!-- Action Buttons: WhatsApp & Inquiry -->
            <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                
                <!-- Primary WhatsApp Direct Booking Button -->
                <a id="modal-act-whatsapp-btn" href="#" target="_blank" 
                   class="flex-1 py-3.5 px-6 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-xl shadow-emerald-600/30 transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2.5">
                    <i class="fa-brands fa-whatsapp text-xl"></i>
                    <span>Book via WhatsApp Now</span>
                </a>

                <!-- Standard Booking Form Trigger -->
                <button id="modal-act-form-btn" 
                        class="py-3.5 px-5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs transition flex items-center justify-center gap-2">
                    <i class="fa-regular fa-calendar-check text-red-600"></i>
                    <span>Fill Booking Form</span>
                </button>

            </div>

            <p class="text-[11px] text-center text-slate-400">
                <i class="fa-solid fa-shield-halved text-emerald-500"></i> Direct chat with local Kalpitiya tour operator. No advance fee required.
            </p>

        </div>

    </div>
</div>
