<!-- Gallery Lightbox Modal -->
<div id="lightbox-modal" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-md hidden transition-opacity duration-300" style="opacity:0;">
    <div class="relative max-w-5xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
        <!-- Close Button -->
        <button class="close-lightbox absolute -top-2 -right-2 sm:-top-12 sm:right-0 z-10 w-10 h-10 rounded-full bg-white/10 hover:bg-red-600 text-white text-xl flex items-center justify-center transition-all duration-200 backdrop-blur-sm border border-white/20">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <!-- Zoom Container -->
        <div id="lightbox-zoom-wrap" class="relative overflow-hidden rounded-2xl shadow-2xl border border-white/10 cursor-zoom-in max-w-full" style="max-height:80vh;">
            <img id="lightbox-img" src="" alt="Gallery Preview" class="max-h-[80vh] w-auto object-contain transition-transform duration-300 ease-out select-none" draggable="false" style="transform-origin:center center;">
        </div>
        <!-- Navigation Arrows -->
        <button id="lightbox-prev" class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/40 hover:bg-red-600 text-white flex items-center justify-center transition-all duration-200 backdrop-blur-sm border border-white/10">
            <i class="fa-solid fa-chevron-left text-sm"></i>
        </button>
        <button id="lightbox-next" class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-black/40 hover:bg-red-600 text-white flex items-center justify-center transition-all duration-200 backdrop-blur-sm border border-white/10">
            <i class="fa-solid fa-chevron-right text-sm"></i>
        </button>
        <!-- Title & Counter -->
        <div class="flex items-center justify-between w-full mt-4 px-2">
            <p id="lightbox-title" class="text-white font-medium text-base tracking-wide"></p>
            <span id="lightbox-counter" class="text-white/60 text-xs font-semibold"></span>
        </div>
    </div>
</div>
