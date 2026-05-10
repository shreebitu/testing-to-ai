<?php
/**
 * ═══════════════════════════════════════════
 * MODFIRE — Glassmorphic Sticky Navbar v2.0
 * ═══════════════════════════════════════════
 * Lucide Icons • Dark Mode Toggle • Alpine.js
 * ═══════════════════════════════════════════
 */
$breadcrumb_html = $breadcrumb_html ?? '';

// Lucide SVG icons used in header
$icon_menu = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>';
$icon_sun = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>';
$icon_moon = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>';
$icon_chevron_down = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>';
$icon_shield = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>';
$icon_user = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';
$icon_upload = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>';
$icon_cloud = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/></svg>';
$icon_heart = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>';
$icon_logout = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>';
?>

<header class="mf-navbar flex items-center justify-between px-4 lg:px-6 shrink-0 z-30 sticky top-0 theme-transition" id="mainNavbar">
    <div class="flex items-center gap-2 lg:gap-4 flex-1">
        <!-- Mobile menu button -->
        <button id="mobileMenuBtn" class="lg:hidden flex items-center justify-center w-10 h-10 rounded-xl transition-all hover:bg-[var(--bg-tertiary)]" style="color: var(--text-primary)" aria-label="Open menu">
            <?php echo $icon_menu; ?>
        </button>

        <!-- Logo for mobile -->
        <div class="flex lg:hidden items-center">
            <h1 class="text-xl font-extrabold leading-none tracking-tight">
                <span style="color: var(--text-primary)">MOD</span><span style="color: var(--color-accent)">FIRE</span>
            </h1>
        </div>

        <!-- Breadcrumb / Title (desktop) -->
        <div class="hidden lg:flex items-center gap-2 text-sm" style="color: var(--text-tertiary)">
            <?php if ($breadcrumb_html): ?>
                <?php echo $breadcrumb_html; ?>
            <?php else: ?>
                <span class="font-bold uppercase tracking-widest text-[11px]" style="color: var(--text-primary)"><?php echo $page_title ?? 'Marketplace'; ?></span>
            <?php endif; ?>
        </div>

        <!-- Custom header content slot (search bar etc.) -->
        <div class="hidden lg:flex flex-1 max-w-lg mx-4">
            <?php echo $header_custom_content ?? ''; ?>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <!-- Dark Mode Toggle -->
        <button id="themeToggle" class="w-9 h-9 rounded-xl flex items-center justify-center transition-all hover:bg-[var(--bg-tertiary)]" style="color: var(--text-tertiary)" aria-label="Toggle dark mode" title="Toggle theme">
            <span id="themeIconLight" class="hidden"><?php echo $icon_sun; ?></span>
            <span id="themeIconDark"><?php echo $icon_moon; ?></span>
        </button>

        <?php if (isLoggedIn()): ?>
            <!-- User dropdown -->
            <div class="relative group">
                <button class="flex items-center gap-2 p-1 pr-3 rounded-xl border transition-all" style="background: var(--bg-secondary); border-color: var(--border-primary)" id="userMenuBtn">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center text-[12px] font-bold overflow-hidden shrink-0" style="background: linear-gradient(135deg, var(--color-brand-600), var(--color-brand-500)); color: #fff">
                        <?php if (!empty($_SESSION['profile_pic'])):
                            $pic = $_SESSION['profile_pic'];
                            $pic_url = (strpos($pic, 'http') === 0) ? $pic : $base_url . $pic;
                        ?>
                            <img src="<?php echo htmlspecialchars($pic_url); ?>" class="w-full h-full object-cover" alt="">
                        <?php else: ?>
                            <?php echo strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)); ?>
                        <?php endif; ?>
                    </div>
                    <div class="text-left hidden sm:block">
                        <p class="text-[11px] font-bold leading-none" style="color: var(--text-primary)"><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></p>
                        <p class="text-[9px] font-bold uppercase tracking-wider mt-1" style="color: var(--text-tertiary)"><?php echo isAdmin() ? 'Admin' : 'Member'; ?></p>
                    </div>
                    <span style="color: var(--text-tertiary)"><?php echo $icon_chevron_down; ?></span>
                </button>

                <!-- Dropdown -->
                <div class="absolute right-0 mt-2 w-60 rounded-2xl shadow-xl border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform scale-95 group-hover:scale-100 origin-top-right z-50 overflow-hidden theme-transition"
                     style="background: var(--bg-secondary); border-color: var(--border-primary)">
                    <div class="p-4 border-b" style="border-color: var(--border-secondary); background: var(--bg-tertiary)">
                        <p class="text-sm font-bold" style="color: var(--text-primary)"><?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?></p>
                        <p class="text-[10px] font-bold uppercase tracking-widest mt-1" style="color: var(--color-brand-500)"><?php echo isAdmin() ? 'Super Admin' : 'Premium Member'; ?></p>
                    </div>
                    <div class="p-2 space-y-0.5">
                        <?php if (isAdmin()): ?>
                            <a href="<?php echo $base_url; ?>admin/dashboard.php" class="flex items-center gap-3 px-3 py-2.5 text-sm font-semibold rounded-xl transition-all hover:bg-[var(--bg-tertiary)]" style="color: var(--color-brand-600)">
                                <?php echo $icon_shield; ?> Admin Panel
                            </a>
                            <div class="h-px my-1" style="background: var(--border-secondary)"></div>
                        <?php endif; ?>
                        <a href="<?php echo $base_url; ?>user/profile.php" class="flex items-center gap-3 px-3 py-2.5 text-sm font-semibold rounded-xl transition-all hover:bg-[var(--bg-tertiary)]" style="color: var(--text-secondary)">
                            <?php echo $icon_user; ?> Account
                        </a>
                        <a href="<?php echo $base_url; ?>user/submit.php" class="flex items-center gap-3 px-3 py-2.5 text-sm font-semibold rounded-xl transition-all hover:bg-[var(--bg-tertiary)]" style="color: var(--text-secondary)">
                            <?php echo $icon_upload; ?> Submit App
                        </a>
                        <a href="<?php echo $base_url; ?>user/myapps.php" class="flex items-center gap-3 px-3 py-2.5 text-sm font-semibold rounded-xl transition-all hover:bg-[var(--bg-tertiary)]" style="color: var(--text-secondary)">
                            <?php echo $icon_cloud; ?> My Uploads
                        </a>
                        <a href="<?php echo $base_url; ?>user/favorites.php" class="flex items-center gap-3 px-3 py-2.5 text-sm font-semibold rounded-xl transition-all hover:bg-[var(--bg-tertiary)]" style="color: var(--text-secondary)">
                            <?php echo $icon_heart; ?> Favorites
                        </a>
                        <div class="h-px my-1" style="background: var(--border-secondary)"></div>
                        <a href="<?php echo $base_url; ?>auth/logout.php" class="flex items-center gap-3 px-3 py-2.5 text-sm font-semibold rounded-xl transition-all hover:bg-red-50" style="color: var(--color-danger)">
                            <?php echo $icon_logout; ?> Sign Out
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <a href="<?php echo $base_url; ?>auth/login.php" class="text-xs md:text-sm font-semibold px-2 md:px-3 py-2 rounded-xl transition-colors hover:bg-[var(--bg-tertiary)] whitespace-nowrap" style="color: var(--text-secondary)">Login</a>
            <a href="<?php echo $base_url; ?>auth/register.php" class="text-xs md:text-sm font-bold px-3 md:px-5 py-1.5 md:py-2 rounded-xl transition-all active:scale-95 shadow-md md:shadow-lg whitespace-nowrap" style="background: linear-gradient(135deg, var(--color-brand-600), var(--color-brand-500)); color: #fff; box-shadow: 0 4px 14px rgba(99,102,241,0.3)">Sign Up</a>
        <?php endif; ?>
    </div>
</header>

<!-- Dark Mode Script -->
<script>
(function() {
    const toggle = document.getElementById('themeToggle');
    const iconLight = document.getElementById('themeIconLight');
    const iconDark = document.getElementById('themeIconDark');
    const html = document.documentElement;

    // Load saved preference
    const saved = localStorage.getItem('mf-theme');
    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        html.setAttribute('data-theme', 'dark');
        iconLight.classList.remove('hidden');
        iconDark.classList.add('hidden');
    }

    toggle.addEventListener('click', () => {
        const isDark = html.getAttribute('data-theme') === 'dark';
        if (isDark) {
            html.removeAttribute('data-theme');
            localStorage.setItem('mf-theme', 'light');
            iconLight.classList.add('hidden');
            iconDark.classList.remove('hidden');
        } else {
            html.setAttribute('data-theme', 'dark');
            localStorage.setItem('mf-theme', 'dark');
            iconLight.classList.remove('hidden');
            iconDark.classList.add('hidden');
        }
    });
})();
</script>