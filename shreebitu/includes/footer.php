<?php
if (!isset($base_url)) {
    require_once 'init.php';
}

// Lucide footer icons
$icon_globe = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>';
$icon_share = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>';
$icon_mail = '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>';
$icon_compass = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>';
$icon_smartphone_f = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="14" height="20" x="5" y="2" rx="2" ry="2"/><path d="M12 18h.01"/></svg>';
$icon_monitor_f = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>';
$icon_info = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>';
$icon_headphones = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/></svg>';
$icon_shield_f = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>';
$icon_gavel = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m14.5 12.5-8 8a2.119 2.119 0 1 1-3-3l8-8"/><path d="m16 16 6-6"/><path d="m8 8 6-6"/><path d="m9 7 8 8"/><path d="m21 11-8-8"/></svg>';
$icon_flag = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" x2="4" y1="22" y2="15"/></svg>';
$icon_lock = '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';
?>

<footer class="mf-footer theme-transition border-t mt-10" style="border-color: var(--border-secondary); background: var(--bg-primary);">
    <div class="max-w-[1400px] mx-auto px-6 py-12">
        <div class="flex flex-col md:flex-row items-center justify-between gap-8 mb-10">
            <!-- Brand -->
            <a href="<?php echo $base_url; ?>" class="flex items-center gap-3 group">
                <div class="w-11 h-11 flex items-center justify-center overflow-hidden rounded-xl bg-slate-50 border border-slate-100 group-hover:scale-105 transition-transform shadow-sm" style="background: var(--bg-tertiary)">
                    <img src="<?php echo $base_url; ?>assets/images/logo.png" class="w-full h-full object-contain" alt="Logo">
                </div>
                <h1 class="text-2xl font-black tracking-tight">
                    <span style="color: var(--text-primary)">MOD</span><span style="color: var(--color-brand-500)">FIRE</span>
                </h1>
            </a>
            
            <!-- Quick Links -->
            <div class="flex flex-wrap justify-center gap-6 md:gap-8">
                <a href="<?php echo $base_url; ?>" class="text-sm font-bold hover:text-indigo-500 transition-colors" style="color: var(--text-secondary)">Home</a>
                <a href="<?php echo $base_url; ?>category/apk" class="text-sm font-bold hover:text-indigo-500 transition-colors" style="color: var(--text-secondary)">Android</a>
                <a href="<?php echo $base_url; ?>category/windows" class="text-sm font-bold hover:text-indigo-500 transition-colors" style="color: var(--text-secondary)">Windows</a>
                <a href="<?php echo $base_url; ?>about.php" class="text-sm font-bold hover:text-indigo-500 transition-colors" style="color: var(--text-secondary)">About</a>
                <a href="<?php echo $base_url; ?>contact.php" class="text-sm font-bold hover:text-indigo-500 transition-colors" style="color: var(--text-secondary)">Support</a>
            </div>
        </div>

        <div class="flex flex-col md:flex-row items-center justify-between gap-6 pt-8 border-t" style="border-color: var(--border-primary)">
            <p class="text-[11px] font-bold uppercase tracking-widest" style="color: var(--text-tertiary)">
                &copy; <?php echo date('Y'); ?> MODFIRE NETWORK. ALL RIGHTS RESERVED.
            </p>
            <div class="flex gap-4 items-center">
                <a href="<?php echo $base_url; ?>privacy.php" class="text-xs font-bold hover:text-indigo-500 transition-colors uppercase tracking-wider" style="color: var(--text-tertiary)">Privacy</a>
                <div class="w-1 h-1 rounded-full" style="background: var(--border-primary)"></div>
                <a href="<?php echo $base_url; ?>dmca.php" class="text-xs font-bold hover:text-red-500 transition-colors uppercase tracking-wider" style="color: var(--text-tertiary)">DMCA</a>
            </div>
        </div>
    </div>
</footer>
