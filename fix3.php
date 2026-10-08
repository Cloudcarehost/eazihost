<?php
$file = 'resources/views/hosting/dedicated.blade.php';
$content = file_get_contents($file);

// Replace pngs with vector SVGs
$content = str_replace("asset('images/dedicated/hero.png')", "asset('images/vectors/dedicated-hero.svg')", $content);
$content = str_replace("asset('images/dedicated/hardware.png')", "asset('images/vectors/dedicated-hardware.svg')", $content);
$content = str_replace("asset('images/dedicated/migration.png')", "asset('images/vectors/migration.svg')", $content);

// Remove drop-shadows tailored for PNGs if needed (but they usually work on SVGs too, so let's just leave them or adjust)
$content = str_replace("drop-shadow-[0_0_40px_rgba(0,240,255,0.3)]", "drop-shadow-xl", $content);

// Fix table texts not showing (because of color: #fff)
$old_td = ".c-table td { padding: 1.5rem 1rem; background: rgba(255, 255, 255, 0.05); color: #fff;  }";
$new_td = ".c-table td { padding: 1.5rem 1rem; background: #ffffff; color: #0f172a; border-bottom: 1px solid #f1f5f9; }";
$content = str_replace($old_td, $new_td, $content);

$old_th = ".c-table th { padding: 1rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; text-align: left; }";
$new_th = ".c-table th { padding: 1rem; color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; text-align: left; border-bottom: 2px solid #e2e8f0; }";
$content = str_replace($old_th, $new_th, $content);

// Fix table row hover
$old_tr_hover = ".c-table tr:hover { transform: translateY(-3px); background: rgba(255, 255, 255, 0.08); }";
$new_tr_hover = ".c-table tr:hover { transform: translateY(-3px); background: #f8fafc; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }";
$content = str_replace($old_tr_hover, $new_tr_hover, $content);

file_put_contents($file, $content);
echo "OK3";
