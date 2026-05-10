<?php
/**
 * ============================================================
 * CORE HELPER FUNCTIONS
 * ============================================================
 * Purpose: Contains all reusable utility functions used across
 *          the entire application. These are loaded by init.php
 *          and available on every page.
 *
 * Functions:
 *   - isLoggedIn()      → Check if user has an active session
 *   - isAdmin()         → Check if user has admin role
 *   - sanitizeInput()   → Clean user input to prevent XSS
 *   - redirect()        → Redirect to another URL
 *   - requireLogin()    → Block access if not logged in
 *   - logActivity()     → Record user actions in activity_logs
 *   - verifyCsrfToken() → Validate CSRF token from forms
 *   - csrfField()       → Generate hidden CSRF input for forms
 *   - isOwner()         → Check if user owns a specific app
 *   - formatNumber()    → Format numbers with commas (1000 → 1,000)
 *   - timeAgo()         → Convert timestamp to "2 hours ago" format
 *   - renderAppCard()   → Generate HTML for an app card component
 * ============================================================
 */

/**
 * Check if a user is logged in
 * 
 * Looks for 'user_id' in the session — set during login.
 * Used throughout the app to show/hide features for authenticated users.
 * 
 * @return bool True if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if a user is an admin
 * 
 * Admins have 'role' => 'admin' set in their session during login.
 * Used to gate access to admin panel pages and admin-only features.
 * 
 * @return bool True if user has admin role
 */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/**
 * Sanitize input to prevent XSS (Cross-Site Scripting) attacks
 * 
 * Applies three layers of protection:
 *   1. trim()           → Remove leading/trailing whitespace
 *   2. strip_tags()     → Remove all HTML/PHP tags
 *   3. htmlspecialchars()→ Convert special chars to HTML entities
 * 
 * Handles arrays recursively (e.g., for $_POST arrays).
 * 
 * @param string|array $data The input to sanitize
 * @return string|array Sanitized output
 */
function sanitizeInput($data) {
    // If input is an array, recursively sanitize each element
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    // Strip tags, trim whitespace, and convert special characters
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Purify HTML content for safe output
 * 
 * Strips dangerous tags (script, iframe, object, embed, etc.) and
 * all JavaScript event handlers (onclick, onerror, onload, etc.)
 * while preserving safe formatting HTML tags.
 * 
 * Used for rich-text content like app descriptions that need to
 * render HTML formatting but must be XSS-safe.
 * 
 * @param string $html The raw HTML content to purify
 * @return string Purified HTML safe for output
 */
function purifyHtml(string $html): string {
    if (empty($html)) return '';

    // Remove dangerous tags entirely (including their content)
    $dangerous_tags = ['script', 'iframe', 'object', 'embed', 'applet',
                       'form', 'input', 'textarea', 'select', 'button',
                       'link', 'style', 'base', 'meta', 'svg', 'math'];
    foreach ($dangerous_tags as $tag) {
        $html = preg_replace('#<' . $tag . '\b[^>]*>.*?</' . $tag . '>#si', '', $html);
        $html = preg_replace('#<' . $tag . '\b[^>]*/?\s*>#si', '', $html);
    }

    // Remove all event handlers (onclick, onerror, onload, etc.)
    $html = preg_replace('/\bon\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

    // Remove javascript: and data: protocol URLs from href/src attributes
    $html = preg_replace('/(?:href|src|action)\s*=\s*(?:"(?:javascript|data|vbscript):[^"]*"|\'(?:javascript|data|vbscript):[^\']*\')/i', '', $html);

    return $html;
}

/**
 * Redirect to a specific URL
 * 
 * Sends a Location header and immediately stops script execution.
 * Always call exit() after header() to prevent code from continuing.
 * 
 * @param string $url The URL to redirect to
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Require login to access a page
 * 
 * If the user is not logged in, redirect them to the login page.
 * Call this at the top of any page that requires authentication.
 */
function requireLogin() {
    global $base_url;
    if (!isLoggedIn()) {
        redirect($base_url . "auth/login.php");
    }
}

/**
 * Log user activity to the activity_logs table
 * 
 * Records every important action for audit purposes:
 *   - Who did it (user_id, or null for guests)
 *   - What they did (action name)
 *   - Extra details (optional context)
 *   - Their IP address and browser info
 * 
 * @param string $action  Short action identifier (e.g., 'login', 'upload_success')
 * @param string|null $details  Optional additional context
 */
function logActivity($action, $details = null) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'] ?? null,   // User ID (null if guest)
            $action,                         // Action type
            $details,                        // Extra context
            $_SERVER['REMOTE_ADDR'],         // Client IP address
            $_SERVER['HTTP_USER_AGENT']      // Browser/device info
        ]);
    } catch (PDOException $e) {
        // Fail silently — logging should never break the main application
    }
}

/**
 * Verify CSRF token from a form submission
 * 
 * Compares the token sent in the form with the one stored in the session.
 * Uses hash_equals() for timing-safe comparison (prevents timing attacks).
 * If tokens don't match, the request is rejected immediately.
 * 
 * @param string $token The CSRF token from the submitted form
 */
function verifyCsrfToken($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        die("CSRF token validation failed. Please try again.");
    }
}

/**
 * Get CSRF token field for HTML forms
 * 
 * Returns a hidden input field containing the current CSRF token.
 * Include this in every HTML form that uses POST method.
 * 
 * Usage: <?php echo csrfField(); ?> inside a <form>
 * 
 * @return string HTML hidden input element
 */
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . ($_SESSION['csrf_token'] ?? '') . '">';
}

/**
 * Check if the current user is the owner of a specific app
 * 
 * Queries the apps table to see if the app's user_id matches
 * the currently logged-in user. Used to allow editing/deleting.
 * 
 * @param int $app_id The ID of the app to check
 * @return bool True if the current user submitted this app
 */
function isOwner($app_id) {
    global $pdo;
    if (!isLoggedIn()) return false;
    try {
        $stmt = $pdo->prepare("SELECT user_id FROM apps WHERE id = ?");
        $stmt->execute([$app_id]);
        return $stmt->fetchColumn() == $_SESSION['user_id'];
    } catch (PDOException $e) {
        return false;
    }
}

/**
 * Format number for display (e.g. 1000 → 1,000)
 * 
 * @param int|string $num The number to format
 * @return string Formatted number with commas
 */
function formatNumber($num) {
    return number_format((int)$num);
}

/**
 * Get relative time string (e.g. "2 hours ago")
 * 
 * Converts a timestamp or datetime string into a human-readable
 * relative time. Falls back to formatted date for older entries.
 * 
 * @param string|int $timestamp Unix timestamp or datetime string
 * @return string Human-readable time difference
 */
function timeAgo($timestamp) {
    // Convert to Unix timestamp if it's a date string
    $time = is_numeric($timestamp) ? $timestamp : strtotime($timestamp);
    $diff = time() - $time;
    
    // Return relative time for recent events
    if ($diff < 60) return "just now";
    if ($diff < 3600) return floor($diff/60) . " mins ago";
    if ($diff < 86400) return floor($diff/3600) . " hours ago";
    if ($diff < 604800) return floor($diff/86400) . " days ago";
    
    // Return formatted date for events older than a week
    return date("M j, Y", $time);
}

/**
 * Render an app card component (used on homepage, category, favorites)
 * 
 * Generates a styled HTML card with:
 *   - App logo with fallback image
 *   - Favorite button (heart icon, toggles via AJAX)
 *   - Average rating badge
 *   - Category label
 *   - App name
 *   - Download count
 * 
 * Uses output buffering (ob_start/ob_get_clean) to capture HTML.
 * 
 * @param array  $app        App data from database query
 * @param string $base_url   Base URL of the site
 * @param string $assets_url Assets URL for fallback images
 * @return string Complete HTML for the app card
 */
function renderAppCard($app, $base_url, $assets_url) {
    // Check if current user is logged in (to show/hide favorite button)
    $is_logged_in = isLoggedIn();
    
    // Check if this app is in the user's favorites
    $is_favorited = isset($app['is_favorited']) && $app['is_favorited'];
    
    // Lucide heart icons
    $heart_empty = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>';
    $heart_filled = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>';
    
    // Set CSS classes based on favorite state
    $fav_btn_style = $is_favorited 
        ? 'background:rgba(239,68,68,0.9);color:#fff' 
        : 'background:var(--glass-bg);color:var(--text-tertiary)';
    $fav_icon = $is_favorited ? $heart_filled : $heart_empty;
    
    // Determine logo URL
    $logo_url = (strpos($app['logo'], 'http') === 0) ? $app['logo'] : $base_url . $app['logo'];
    $placeholder_logo = $assets_url . 'images/logo.png';

    // Lucide icons
    $icon_star = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>';
    $icon_dl = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>';
    $icon_arrow = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>';
    
    ob_start();
    ?>
    <a href="<?php echo htmlspecialchars($app['slug']); ?>"
        class="mf-app-card group animate-fade-in-up" style="opacity:0">
        <!-- Logo -->
        <div class="card-img mb-2" style="border-radius: 8px;">
            <img src="<?php echo htmlspecialchars($logo_url); ?>"
                alt="<?php echo htmlspecialchars($app['name']); ?>"
                loading="lazy"
                onerror="this.src='<?php echo $placeholder_logo; ?>'">

            <?php if ($is_logged_in): ?>
                <button onclick="toggleFavorite(event, <?php echo (int)$app['id']; ?>)"
                    id="favBtn-<?php echo (int)$app['id']; ?>"
                    class="absolute top-2 left-2 w-7 h-7 rounded-lg flex items-center justify-center transition-all backdrop-blur-md active:scale-90 z-20 border border-white/10"
                    style="<?php echo $fav_btn_style; ?>">
                    <?php echo $fav_icon; ?>
                </button>
            <?php endif; ?>

            <?php if (!empty($app['avg_rating'])): ?>
                <div class="absolute bottom-2 right-2 px-2 py-1 rounded-lg flex items-center gap-1 backdrop-blur-md border border-white/10" style="background: var(--glass-bg)">
                    <span style="color: #f59e0b"><?php echo $icon_star; ?></span>
                    <span class="text-[10px] font-bold" style="color: var(--text-primary)"><?php echo htmlspecialchars($app['avg_rating']); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Info -->
        <div class="flex-1 px-0.5">
            <span class="text-[9px] font-extrabold uppercase tracking-widest mb-1 block" style="color: var(--color-brand-500)">
                <?php echo htmlspecialchars($app['category_name'] ?? 'General'); ?>
            </span>
            <h4 class="text-[13px] font-bold leading-snug line-clamp-2 transition-colors" style="color: var(--text-primary)">
                <?php echo htmlspecialchars($app['name']); ?>
            </h4>
        </div>

        <!-- Footer -->
        <div class="mt-2 pt-2 flex items-center justify-between" style="border-top: 1px solid var(--border-secondary)">
            <div class="flex items-center gap-1.5" style="color: var(--text-tertiary)">
                <?php echo $icon_dl; ?>
                <span class="text-[10px] font-bold"><?php echo formatNumber($app['downloads']); ?></span>
            </div>
            <span class="transition-all translate-x-2 opacity-0 group-hover:opacity-100 group-hover:translate-x-0" style="color: var(--color-brand-500)">
                <?php echo $icon_arrow; ?>
            </span>
        </div>
    </a>
    <?php
    return ob_get_clean();
}

