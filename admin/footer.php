<?php
// admin/footer.php
?>
        </main>
        
        <footer class="bg-white border-t border-slate-200 px-4 sm:px-6 py-4 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; <?= date('Y') ?> <?= SITE_NAME ?> Admin Control Panel</span>
            <span>Version 1.2 • PHP 8.2 • JSON Database</span>
        </footer>
    </div>

    <!-- Mobile sidebar overlay + toggle script -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-20 hidden md:hidden"></div>
    <script>
        const toggleBtn = document.getElementById('mobile-toggle');
        const sidebar = document.getElementById('admin-sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function openSidebar() {
            if (sidebar && overlay) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('flex');
                overlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeSidebar() {
            if (sidebar && overlay) {
                sidebar.classList.add('hidden');
                sidebar.classList.remove('flex');
                overlay.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                if (sidebar.classList.contains('hidden')) {
                    openSidebar();
                } else {
                    closeSidebar();
                }
            });
        }

        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }

        // Close sidebar when clicking a nav link on mobile
        if (sidebar) {
            sidebar.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 768) closeSidebar();
                });
            });
        }

        // Auto-make tables responsive on small screens
        document.querySelectorAll('table').forEach(table => {
            if (!table.closest('.overflow-x-auto')) {
                const wrapper = document.createElement('div');
                wrapper.className = 'overflow-x-auto -mx-2 px-2';
                table.parentNode.insertBefore(wrapper, table);
                wrapper.appendChild(table);
            }
        });
    </script>

    <style>
        /* Admin responsive refinements */
        @media (max-width: 767px) {
            /* Dashboard stat cards */
            .grid.grid-cols-2.lg\\:grid-cols-4 > a,
            .grid.grid-cols-2.lg\\:grid-cols-4 > div {
                padding: 1rem;
            }
            .grid.grid-cols-2.lg\\:grid-cols-4 .w-12 {
                width: 2.5rem;
                height: 2.5rem;
                font-size: 0.875rem;
            }
            .grid.grid-cols-2.lg\\:grid-cols-4 .text-2xl {
                font-size: 1.25rem;
            }

            /* Welcome banner */
            .bg-gradient-to-r .text-2xl,
            .bg-gradient-to-r .sm\\:text-3xl {
                font-size: 1.25rem;
            }

            /* Tables */
            table { font-size: 0.7rem; }
            table th, table td { padding: 0.5rem 0.4rem; }

            /* Form fields */
            .max-w-4xl, .max-w-3xl, .max-w-2xl { max-width: 100%; }

            /* Tabs overflow */
            .flex.items-center.gap-2.border-b {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                -ms-overflow-style: none;
                flex-wrap: nowrap;
                white-space: nowrap;
                padding-bottom: 0.5rem;
            }
            .flex.items-center.gap-2.border-b::-webkit-scrollbar { display: none; }

            /* Action buttons inside review cards */
            .flex.items-center.gap-2.self-end {
                flex-wrap: wrap;
            }

            /* Main content padding */
            main { padding: 0.75rem !important; }
        }

        @media (max-width: 480px) {
            /* Extra small: stack booking table cells */
            table th:nth-child(n+4),
            table td:nth-child(n+4) {
                display: none;
            }
        }
    </style>
</body>
</html>
