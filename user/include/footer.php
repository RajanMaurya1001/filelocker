</div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    const overlay = document.getElementById('sidebar-overlay');
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const mobileClose = document.getElementById('mobile-close');

    // --- Sidebar Logic ---
    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.add('active');
    }

    function closeSidebar() {
        if (window.innerWidth < 768) {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.remove('active');
        }
    }

    sidebarToggle.addEventListener('click', () => {
        if (window.innerWidth >= 768) {
            // Desktop: Toggle between 64 and 20 (Collapsed mode)
            sidebar.classList.toggle('w-64');
            sidebar.classList.toggle('w-20');
            sidebar.classList.toggle('sidebar-collapsed');
            mainContent.classList.toggle('md:ml-64');
            mainContent.classList.toggle('md:ml-20');
        } else {
            // Mobile: Slide in
            openSidebar();
        }
    });

    mobileClose.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);

    // --- Theme Toggle ---
    document.getElementById('theme-toggle').addEventListener('click', function() {
        document.documentElement.classList.toggle('dark');
        const isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });

    // Load Saved Theme
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.classList.add('dark');
    }

    // --- Profile Dropdown ---
    const profileBtn = document.getElementById('profile-menu-button');
    const profileMenu = document.getElementById('profile-menu');

    profileBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        profileMenu.classList.toggle('hidden');
    });

    document.addEventListener('click', () => {
        profileMenu.classList.add('hidden');
    });

    // --- Sidebar Dropdown ---
    function toggleSidebarDropdown() {
        const dropdown = document.getElementById('plugin-dropdown');
        const arrow = document.getElementById('dropdown-arrow');
        dropdown.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180');
    }

    // Handle Resize (Mobile responsiveness check)
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('active');
        } else {
            sidebar.classList.add('-translate-x-full');
            // Reset desktop collapsed classes on resize to mobile
            sidebar.classList.remove('w-20', 'sidebar-collapsed');
            sidebar.classList.add('w-64');
            mainContent.classList.add('md:ml-64');
            mainContent.classList.remove('md:ml-20');
        }
    });
</script>
</body>

</html>