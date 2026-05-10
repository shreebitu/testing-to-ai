<?php
$current_page = $_SERVER['SCRIPT_NAME'];
$category_param = $_GET['category'] ?? $_GET['slug'] ?? '';

// ── Auto-inject Design System CSS ──
// Sidebar is included on every page, so we inject the design system from here
// to ensure .mf-sidebar, .nav-link, .nav-section etc. always work.
// Uses a flag to prevent double-loading (index.php already has it in <head>).
if (empty($GLOBALS['__design_system_loaded'])) {
    $GLOBALS['__design_system_loaded'] = true;
    $ds_path = (isset($assets_url) ? $assets_url : '/shreebitu/assets/') . 'css/design-system.css?v=' . time();
    echo '<link rel="stylesheet" href="' . htmlspecialchars($ds_path) . '">';
    // Dark mode: apply saved theme immediately to prevent flash
    echo '<script>(function(){var s=localStorage.getItem("mf-theme");if(s==="dark"||(!s&&window.matchMedia("(prefers-color-scheme:dark)").matches)){document.documentElement.setAttribute("data-theme","dark")}})();</script>';
}

// Lucide icon mapping for categories
$category_lucide = [
    'Games'         => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="6" x2="10" y1="12" y2="12"/><line x1="8" x2="8" y1="10" y2="14"/><line x1="15" x2="15.01" y1="13" y2="13"/><line x1="18" x2="18.01" y1="11" y2="11"/><rect width="20" height="12" x="2" y="6" rx="2"/></svg>',
    'Productivity'  => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/></svg>',
    'Social'        => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>',
    'Tools'         => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
    'Apps'          => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>',
    'Windows'       => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>',
    'Notes'         => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>',
    'Presentations' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h20"/><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"/><path d="m7 21 5-5 5 5"/></svg>'
];

// Lucide icon defaults
$icon_explore = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>';
$icon_download = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>';
$icon_trending = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>';
$icon_sparkles = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/></svg>';
$icon_monitor = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>';
$icon_smartphone = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>';
$icon_login = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>';
$icon_user_plus = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>';
$icon_close = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
$icon_folder = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/></svg>';

function getLucideIcon($name, $icons_map, $fallback) {
    return $icons_map[$name] ?? $fallback;
}
?>

<!-- Sidebar Overlay (mobile) -->
<div id="sidebarOverlay" class="mf-sidebar-overlay lg:hidden"></div>

<!-- ═══ Desktop Sidebar ═══ -->
<aside id="mainSidebar" class="mf-sidebar flex-shrink-0 flex-col h-full hidden lg:flex z-20 theme-transition">

    <!-- Logo -->
    <div class="px-5 pt-5 pb-4 border-b border-[var(--border-secondary)]">
        <a href="<?php echo $base_url; ?>" class="flex items-center gap-3 group">
            <div class="w-10 h-10 flex items-center justify-center overflow-hidden rounded-xl bg-[var(--bg-tertiary)] shadow-sm">
                <img src="<?php echo $base_url; ?>assets/images/logo.png" class="w-full h-full object-contain" alt="MODFIRE Logo">
            </div>
            <div>
                <h1 class="text-lg font-extrabold leading-none tracking-tight">
                    <span style="color: var(--text-primary)">MOD</span><span style="color: var(--color-accent)">FIRE</span>
                </h1>
                <p class="text-[9px] font-bold uppercase tracking-[0.2em] mt-0.5" style="color: var(--text-tertiary)">App Marketplace</p>
            </div>
        </a>
    </div>

    <!-- Nav Items -->
    <div class="flex-1 px-3 py-2 overflow-y-auto custom-scroll">

        <div class="nav-section">Discover</div>
        <nav class="space-y-0.5">
            <a href="<?php echo $base_url; ?>index.php"
                class="nav-link <?php echo (strpos($current_page, 'index.php') !== false && empty($category_param)) ? 'active' : ''; ?>">
                <span class="nav-icon"><?php echo $icon_explore; ?></span>
                <span class="font-semibold">All Apps</span>
            </a>
            <?php
            if (!isset($categories_list)) {
                $stmtCat = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
                $categories_list = $stmtCat->fetchAll();
            }
            foreach ($categories_list as $cat):
                $icon_svg = getLucideIcon($cat['name'], $category_lucide, $icon_folder);
            ?>
                <a href="<?php echo $base_url; ?>category/<?php echo urlencode($cat['slug']); ?>"
                    class="nav-link <?php echo $category_param === $cat['slug'] ? 'active' : ''; ?>">
                    <span class="nav-icon"><?php echo $icon_svg; ?></span>
                    <span class="font-semibold"><?php echo htmlspecialchars($cat['name']); ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="nav-section">Featured</div>
        <nav class="space-y-0.5">
            <a href="<?php echo $base_url; ?>index.php#top" class="nav-link">
                <span class="nav-icon" style="color: var(--color-brand-500)"><?php echo $icon_download; ?></span>
                <span class="font-semibold">Top Downloads</span>
                <span class="ml-auto text-[9px] font-extrabold px-2 py-0.5 rounded-full" style="background: var(--color-brand-50); color: var(--color-brand-600)">HOT</span>
            </a>
            <a href="<?php echo $base_url; ?>index.php#popular" class="nav-link">
                <span class="nav-icon" style="color: var(--color-accent)"><?php echo $icon_trending; ?></span>
                <span class="font-semibold">Popular Now</span>
            </a>
            <a href="<?php echo $base_url; ?>index.php#recent" class="nav-link">
                <span class="nav-icon" style="color: var(--color-success)"><?php echo $icon_sparkles; ?></span>
                <span class="font-semibold">Recently Added</span>
                <span class="ml-auto text-[9px] font-extrabold px-2 py-0.5 rounded-full" style="background: rgba(34,197,94,0.1); color: #16a34a">NEW</span>
            </a>
            <a href="<?php echo $base_url; ?>index.php#windows-sec" class="nav-link">
                <span class="nav-icon" style="color: #3b82f6"><?php echo $icon_monitor; ?></span>
                <span class="font-semibold">Windows PC</span>
            </a>
            <a href="<?php echo $base_url; ?>index.php#android-sec" class="nav-link">
                <span class="nav-icon" style="color: #10b981"><?php echo $icon_smartphone; ?></span>
                <span class="font-semibold">Android APKs</span>
            </a>
        </nav>

        <?php if (!isLoggedIn()): ?>
        <div class="nav-section">Account</div>
        <nav class="space-y-0.5">
            <a href="<?php echo $base_url; ?>auth/login.php" class="nav-link">
                <span class="nav-icon"><?php echo $icon_login; ?></span>
                <span class="font-semibold">Sign In</span>
            </a>
            <a href="<?php echo $base_url; ?>auth/register.php" class="nav-link">
                <span class="nav-icon"><?php echo $icon_user_plus; ?></span>
                <span class="font-semibold">Create Account</span>
            </a>
        </nav>
        <?php endif; ?>
    </div>
</aside>

<!-- ═══ Mobile Sidebar ═══ -->
<aside id="mobileSidebar" class="mf-sidebar-mobile lg:hidden flex flex-col theme-transition">
    <div class="pt-6 pb-4 px-5 flex items-center justify-between border-b" style="border-color: var(--border-secondary)">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 flex items-center justify-center overflow-hidden rounded-xl" style="background: var(--bg-tertiary)">
                <img src="<?php echo $base_url; ?>assets/images/logo.png" class="w-full h-full object-contain" alt="Logo">
            </div>
            <h1 class="text-lg font-extrabold leading-none">
                <span style="color: var(--text-primary)">MOD</span><span style="color: var(--color-accent)">FIRE</span>
            </h1>
        </div>
        <button id="closeSidebarBtn"
            class="w-9 h-9 flex items-center justify-center rounded-xl transition-all" style="background: var(--bg-tertiary); color: var(--text-tertiary)">
            <?php echo $icon_close; ?>
        </button>
    </div>
    <div class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto custom-scroll">
        <div class="nav-section">Discover</div>
        <a href="<?php echo $base_url; ?>index.php"
            class="nav-link <?php echo (strpos($current_page, 'index.php') !== false && empty($category_param)) ? 'active' : ''; ?>">
            <span class="nav-icon"><?php echo $icon_explore; ?></span>
            <span class="font-semibold">All Apps</span>
        </a>
        <?php foreach ($categories_list as $cat):
            $icon_svg = getLucideIcon($cat['name'], $category_lucide, $icon_folder);
        ?>
            <a href="<?php echo $base_url; ?>category/<?php echo urlencode($cat['slug']); ?>"
                class="nav-link <?php echo $category_param === $cat['slug'] ? 'active' : ''; ?>">
                <span class="nav-icon"><?php echo $icon_svg; ?></span>
                <span class="font-semibold"><?php echo htmlspecialchars($cat['name']); ?></span>
            </a>
        <?php endforeach; ?>

        <div class="nav-section">Featured</div>
        <a href="<?php echo $base_url; ?>index.php#top" class="nav-link">
            <span class="nav-icon" style="color: var(--color-brand-500)"><?php echo $icon_download; ?></span>
            <span class="font-semibold">Top Downloads</span>
        </a>
        <a href="<?php echo $base_url; ?>index.php#popular" class="nav-link">
            <span class="nav-icon" style="color: var(--color-accent)"><?php echo $icon_trending; ?></span>
            <span class="font-semibold">Popular Now</span>
        </a>
        <a href="<?php echo $base_url; ?>index.php#recent" class="nav-link">
            <span class="nav-icon" style="color: var(--color-success)"><?php echo $icon_sparkles; ?></span>
            <span class="font-semibold">Recently Added</span>
        </a>

        <?php if (!isLoggedIn()): ?>
        <div class="nav-section">Account</div>
        <a href="<?php echo $base_url; ?>auth/login.php" class="nav-link">
            <span class="nav-icon"><?php echo $icon_login; ?></span>
            <span class="font-semibold">Sign In</span>
        </a>
        <a href="<?php echo $base_url; ?>auth/register.php" class="nav-link">
            <span class="nav-icon"><?php echo $icon_user_plus; ?></span>
            <span class="font-semibold">Create Account</span>
        </a>
        <?php endif; ?>
    </div>
</aside>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const menuBtn = document.getElementById('mobileMenuBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('open');
            document.body.style.overflow = '';
        }

        if (menuBtn) menuBtn.addEventListener('click', openSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (overlay) overlay.addEventListener('click', closeSidebar);

        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeSidebar(); });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href*="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                const hashIdx = href.indexOf('#');
                const hash = href.substring(hashIdx + 1);
                const isSamePage = href.substring(0, hashIdx) === '' || window.location.pathname.endsWith(href.substring(0, hashIdx));
                if (isSamePage && hash) {
                    const el = document.getElementById(hash);
                    if (el) {
                        e.preventDefault();
                        el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        closeSidebar();
                    }
                }
            });
        });
    });
</script>