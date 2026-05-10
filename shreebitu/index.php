<?php
require_once 'includes/init.php';

// ═══════════════════════════════════════════
// DATA LAYER — All DB queries (untouched)
// ═══════════════════════════════════════════
$stmtCat = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories_list = $stmtCat->fetchAll();

$category_slug = sanitizeInput($_GET['category'] ?? '');
$search = sanitizeInput($_GET['search'] ?? '');
$page = isset($_GET['page']) && (int) $_GET['page'] > 0 ? (int) $_GET['page'] : 1;
$limit = 24;
$offset = ($page - 1) * $limit;

$params = [];
$where = ["apps.status = 'approved'"];

if (isLoggedIn()) {
    $current_user_id = $_SESSION['user_id'];
    $where[] = "(users.shadow_banned = 0 OR apps.user_id = ?)";
    $params[] = $current_user_id;
} else {
    $where[] = "users.shadow_banned = 0";
}

if ($category_slug) {
    $where[] = "categories.slug = ?";
    $params[] = $category_slug;
}
if ($search) {
    $where[] = "apps.name LIKE ?";
    $params[] = "%$search%";
}

$where_clause = implode(" AND ", $where);

$sqlBase = "FROM apps 
            JOIN users ON apps.user_id = users.id
            LEFT JOIN categories ON apps.category = categories.name
            WHERE $where_clause";

$queryFields = "apps.*, users.username as uploader_name, categories.name as category_name,
                (SELECT ROUND(AVG(rating), 1) FROM reviews WHERE app_id = apps.id AND approved = 1) as avg_rating,
                (SELECT COUNT(*) FROM downloads_log WHERE app_id = apps.id) as downloads";

if (isLoggedIn()) {
    $queryFields .= ", (SELECT COUNT(*) FROM favorites WHERE user_id = ? AND app_id = apps.id) as is_favorited";
    $finalParams = array_merge([$current_user_id], $params);
} else {
    $queryFields .= ", 0 as is_favorited";
    $finalParams = $params;
}

$stmt = $pdo->prepare("SELECT $queryFields $sqlBase ORDER BY apps.created_at DESC LIMIT $limit OFFSET $offset");
$stmt->execute($finalParams);
$apps = $stmt->fetchAll();

$stmtCount = $pdo->prepare("SELECT COUNT(*) $sqlBase");
$stmtCount->execute($params);
$total_apps = $stmtCount->fetchColumn();
$total_pages = ceil($total_apps / $limit);

// Fetch Featured Sections
$featured_apps = ['top' => [], 'popular' => [], 'recent' => []];
if (empty($category_slug) && empty($search) && $page == 1) {
    try {
        $pdo->query("SELECT is_top FROM apps LIMIT 1");
    } catch (PDOException $e) {
        try {
            $pdo->exec("ALTER TABLE apps ADD COLUMN is_top TINYINT(1) DEFAULT 0, ADD COLUMN is_popular TINYINT(1) DEFAULT 0, ADD COLUMN is_recent TINYINT(1) DEFAULT 0");
        } catch (PDOException $e2) {}
    }

    $fFields = "apps.*, users.username as uploader_name, categories.name as category_name,
                (SELECT ROUND(AVG(rating), 1) FROM reviews WHERE app_id = apps.id AND approved = 1) as avg_rating,
                (SELECT COUNT(*) FROM downloads_log WHERE app_id = apps.id) as downloads";
    if (isLoggedIn()) { $fFields .= ", (SELECT COUNT(*) FROM favorites WHERE user_id = ? AND app_id = apps.id) as is_favorited"; }
    else { $fFields .= ", 0 as is_favorited"; }

    foreach (['is_top' => 'top', 'is_popular' => 'popular', 'is_recent' => 'recent'] as $col => $key) {
        $stmtF = $pdo->prepare("SELECT $fFields FROM apps 
                                JOIN users ON apps.user_id = users.id
                                LEFT JOIN categories ON apps.category = categories.name
                                WHERE apps.status = 'approved' AND apps.$col = 1 
                                ORDER BY apps.created_at DESC LIMIT 6");
        if (isLoggedIn()) { $stmtF->execute([$current_user_id]); }
        else { $stmtF->execute(); }
        $featured_apps[$key] = $stmtF->fetchAll();
    }

    $cat_sections = ['windows' => [], 'apk' => []];
    foreach (['windows', 'apk'] as $slug) {
        $stmtC = $pdo->prepare("SELECT $fFields FROM apps 
                                JOIN users ON apps.user_id = users.id
                                LEFT JOIN categories ON apps.category = categories.name
                                WHERE apps.status = 'approved' AND categories.slug = ? 
                                ORDER BY apps.created_at DESC LIMIT 6");
        $paramsC = isLoggedIn() ? [$current_user_id, $slug] : [$slug];
        $stmtC->execute($paramsC);
        $cat_sections[$slug] = $stmtC->fetchAll();
    }
}

// SEO
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$canonical_url = $protocol . "://" . $host . $base_url . ($category_slug ? 'category/' . $category_slug : '');
$og_image = $protocol . "://" . $host . $assets_url . 'images/logo.png';

// Lucide icon SVGs for section headers
$lucide_download = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>';
$lucide_trending = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>';
$lucide_sparkle = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/></svg>';
$lucide_monitor = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>';
$lucide_phone = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>';
$lucide_search = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>';
$lucide_x = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
$lucide_arrow_right = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
$lucide_chevron_l = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>';
$lucide_chevron_r = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>';
$lucide_search_x = '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="m8 8 6 6"/><path d="m14 8-6 6"/></svg>';
$lucide_zap = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"/></svg>';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?php echo $base_url; ?>">
    <title>MODFIRE - Premium Cloud App Catalog</title>
    <meta name="description" content="Discover and download premium software and apps for Windows and Android.">
    <link rel="canonical" href="<?php echo $canonical_url; ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonical_url; ?>">
    <meta property="og:title" content="MODFIRE - Premium Cloud App Catalog">
    <meta property="og:description" content="Discover and download premium software and apps for Windows and Android.">
    <meta property="og:image" content="<?php echo $og_image; ?>">

    <!-- Design System -->
    <link rel="stylesheet" href="<?php echo $assets_url; ?>css/design-system.css?v=<?php echo time(); ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/png" href="<?php echo $assets_url; ?>images/logo.png">

    <script>
        // Apply saved theme before render to prevent flash
        (function(){
            const saved = localStorage.getItem('mf-theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
</head>

<body class="flex h-screen overflow-hidden">

    <?php $GLOBALS['__design_system_loaded'] = true; // Already loaded in <head> ?>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Area -->
    <main class="flex-1 flex flex-col h-full relative z-10 w-full overflow-hidden theme-transition" style="background: var(--bg-primary)">
        <!-- Navbar -->
        <?php
        $page_title = 'Marketplace';
        $breadcrumb_html = '';
        ob_start(); ?>
        <form action="index.php" method="GET" class="relative group w-full">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                placeholder="Search premium applications..."
                class="w-full px-11 py-2.5 rounded-xl text-sm font-medium transition-all outline-none"
                style="background: var(--bg-tertiary); border: 1px solid var(--border-primary); color: var(--text-primary)"
                onfocus="this.style.borderColor='var(--color-brand-400)';this.style.boxShadow='0 0 0 3px rgba(99,102,241,0.1)'"
                onblur="this.style.borderColor='var(--border-primary)';this.style.boxShadow='none'">
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 transition-colors" style="color: var(--text-tertiary)"><?php echo $lucide_search; ?></span>
            <?php if ($search): ?>
                <a href="index.php" class="absolute right-3 top-1/2 -translate-y-1/2 transition-colors hover:opacity-70" style="color: var(--text-tertiary)">
                    <?php echo $lucide_x; ?>
                </a>
            <?php endif; ?>
        </form>
        <?php
        $header_custom_content = ob_get_clean();
        include 'includes/header.php';
        ?>

        <div class="flex-1 overflow-y-auto custom-scroll">
            <div class="max-w-[1400px] mx-auto px-4 md:px-8 lg:px-10 pb-12">

                <!-- ═══ HERO ═══ -->
                <?php if (empty($category_slug) && empty($search) && $page == 1): ?>
                    <div class="mf-hero p-8 md:p-12 lg:p-16 mb-10 mt-6 animate-fade-in-up" style="opacity:0">
                        <!-- Floating orbs -->
                        <div class="mf-hero-orb w-[300px] h-[300px] -right-20 -top-20" style="background: rgba(168,85,247,0.25)"></div>
                        <div class="mf-hero-orb w-[200px] h-[200px] left-1/4 -bottom-16" style="background: rgba(99,102,241,0.2); animation-delay: -7s"></div>
                        <div class="mf-hero-orb w-[150px] h-[150px] right-1/3 top-1/4" style="background: rgba(249,115,22,0.15); animation-delay: -13s"></div>

                        <div class="relative z-10 max-w-2xl">
                            <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-white/15 backdrop-blur-md rounded-full text-[11px] font-bold text-white/90 tracking-wider mb-5 border border-white/10">
                                <?php echo $lucide_zap; ?> OFFICIAL RELEASE
                            </span>
                            <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-white mb-5 tracking-tight leading-[1.1]">
                                Your gateway to<br>premium software.
                            </h2>
                            <p class="text-indigo-100/80 text-base md:text-lg mb-8 leading-relaxed font-medium max-w-lg">
                                Secure, verified, and high-speed downloads for all your APK and Windows tool requirements.
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <a href="#marketplace" class="inline-flex items-center gap-2 bg-white text-indigo-900 px-7 py-3 rounded-xl font-bold text-sm tracking-wide hover:bg-indigo-50 transition-all shadow-xl active:scale-95">
                                    Browse Library <?php echo $lucide_arrow_right; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- ═══ FEATURED SECTIONS ═══ -->
                <?php if (empty($category_slug) && empty($search) && $page == 1): ?>
                    <?php 
                    $sections = [
                        ['title' => 'Top Downloads', 'icon' => $lucide_download, 'data' => $featured_apps['top'], 'color' => 'var(--color-brand-500)', 'bg' => 'var(--color-brand-50)', 'id' => 'top'],
                        ['title' => 'Popular Applications', 'icon' => $lucide_trending, 'data' => $featured_apps['popular'], 'color' => 'var(--color-accent)', 'bg' => 'rgba(249,115,22,0.08)', 'id' => 'popular'],
                        ['title' => 'Recently Added', 'icon' => $lucide_sparkle, 'data' => $featured_apps['recent'], 'color' => 'var(--color-success)', 'bg' => 'rgba(34,197,94,0.08)', 'id' => 'recent']
                    ];
                    
                    foreach ($sections as $sec): 
                        if (empty($sec['data'])) continue;
                    ?>
                        <div class="mb-12" id="<?php echo $sec['id']; ?>">
                            <div class="mf-section-header">
                                <div class="flex items-center gap-3">
                                    <div class="section-badge" style="background: <?php echo $sec['bg']; ?>; color: <?php echo $sec['color']; ?>">
                                        <?php echo $sec['icon']; ?>
                                    </div>
                                    <h3 class="text-lg font-bold tracking-tight" style="color: var(--text-primary)"><?php echo $sec['title']; ?></h3>
                                </div>
                                <a href="index.php" class="view-all-link">
                                    View All <?php echo $lucide_arrow_right; ?>
                                </a>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4 stagger-children">
                                <?php foreach ($sec['data'] as $app) {
                                    echo renderAppCard($app, $base_url, $assets_url);
                                } ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Category Sections -->
                    <?php 
                    $cat_display = [
                        ['title' => 'Windows Essentials', 'icon' => $lucide_monitor, 'data' => $cat_sections['windows'], 'color' => '#3b82f6', 'bg' => 'rgba(59,130,246,0.08)', 'slug' => 'windows', 'id' => 'windows-sec'],
                        ['title' => 'Android Apps', 'icon' => $lucide_phone, 'data' => $cat_sections['apk'], 'color' => '#10b981', 'bg' => 'rgba(16,185,129,0.08)', 'slug' => 'apk', 'id' => 'android-sec']
                    ];
                    
                    foreach ($cat_display as $sec): 
                        if (empty($sec['data'])) continue;
                    ?>
                        <div class="mb-12" id="<?php echo $sec['id']; ?>">
                            <div class="mf-section-header">
                                <div class="flex items-center gap-3">
                                    <div class="section-badge" style="background: <?php echo $sec['bg']; ?>; color: <?php echo $sec['color']; ?>">
                                        <?php echo $sec['icon']; ?>
                                    </div>
                                    <h3 class="text-lg font-bold tracking-tight" style="color: var(--text-primary)"><?php echo $sec['title']; ?></h3>
                                </div>
                                <a href="category/<?php echo $sec['slug']; ?>" class="view-all-link">
                                    View All <?php echo $lucide_arrow_right; ?>
                                </a>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4 stagger-children">
                                <?php foreach ($sec['data'] as $app) {
                                    echo renderAppCard($app, $base_url, $assets_url);
                                } ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- ═══ MARKETPLACE GRID ═══ -->
                <div id="marketplace" class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 mt-6">
                    <div>
                        <h3 class="text-xl font-bold tracking-tight" style="color: var(--text-primary)">
                            <?php
                            if ($search) echo "Results for \"$search\"";
                            elseif ($category_slug) echo "Category: " . htmlspecialchars($category_slug);
                            else echo "Trending Applications";
                            ?>
                        </h3>
                        <p class="text-sm font-medium mt-1" style="color: var(--text-tertiary)"><?php echo $total_apps; ?> verified items available</p>
                    </div>
                </div>

                <?php if (empty($apps)): ?>
                    <!-- Empty State -->
                    <div class="py-20 flex flex-col items-center justify-center text-center animate-fade-in" style="opacity:0">
                        <div class="w-24 h-24 rounded-3xl flex items-center justify-center mb-6" style="background: var(--bg-tertiary); color: var(--text-tertiary)">
                            <?php echo $lucide_search_x; ?>
                        </div>
                        <h4 class="text-xl font-bold" style="color: var(--text-primary)">No applications found</h4>
                        <p class="mt-2" style="color: var(--text-tertiary)">Try adjusting your filters or search terms.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4 stagger-children">
                        <?php foreach ($apps as $app) {
                            echo renderAppCard($app, $base_url, $assets_url);
                        } ?>
                    </div>
                <?php endif; ?>

                <!-- ═══ PAGINATION ═══ -->
                <?php if ($total_pages > 1): ?>
                    <div class="mf-pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>&category=<?php echo urlencode($category_slug); ?>&search=<?php echo urlencode($search); ?>"
                                class="page-btn" style="color: var(--text-secondary)">
                                <?php echo $lucide_chevron_l; ?>
                            </a>
                        <?php endif; ?>

                        <?php
                        $start = max(1, $page - 2);
                        $end = min($total_pages, $page + 2);
                        for ($i = $start; $i <= $end; $i++):
                        ?>
                            <a href="?page=<?php echo $i; ?>&category=<?php echo urlencode($category_slug); ?>&search=<?php echo urlencode($search); ?>"
                                class="page-btn <?php echo $i === $page ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page + 1; ?>&category=<?php echo urlencode($category_slug); ?>&search=<?php echo urlencode($search); ?>"
                                class="page-btn" style="color: var(--text-secondary)">
                                <?php echo $lucide_chevron_r; ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            </div>
            <?php include 'includes/footer.php'; ?>
        </div>
    </main>

    <script>
        async function toggleFavorite(event, appId) {
            event.preventDefault();
            event.stopPropagation();

            const btn = document.getElementById('favBtn-' + appId);

            try {
                const response = await fetch('user/favorites_action.php?app_id=' + appId);
                const data = await response.json();

                if (data.status === 'added') {
                    btn.style.background = 'rgba(239,68,68,0.9)';
                    btn.style.color = '#fff';
                    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>';
                } else {
                    btn.style.background = 'var(--glass-bg)';
                    btn.style.color = 'var(--text-tertiary)';
                    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>';
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
    </script>
</body>
</html>