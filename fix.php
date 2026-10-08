<?php
$file = 'resources/views/hosting/dedicated.blade.php';
$content = file_get_contents($file);

// 1. Revert CSS block to White Theme
$css_old = ".d-page {
        background: #0a0f1c;
        color: #e2e8f0;
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
        position: relative;
    }
    .d-page::before {
        content: \"\";
        position: absolute;
        top: 0; left: 0; right: 0; height: 100vh;
        background: radial-gradient(circle at 50% 0%, rgba(0, 240, 255, 0.15), transparent 60%);
        pointer-events: none;
        z-index: 0;
    }
    
    .d-glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 20px;
        padding: 2.5rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    .d-glass-card::after {
        content: \"\"; position: absolute; inset: 0; border-radius: 20px;
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.05); pointer-events: none;
    }
    .d-glass-card:hover {
        background: rgba(255, 255, 255, 0.06);
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 20px rgba(0, 240, 255, 0.1);
        border-color: rgba(0, 240, 255, 0.3);
    }
    
    .d-neon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #00f0ff, #b026ff);
        color: #fff;
        border-radius: 12px;
        padding: 1rem 2.5rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        box-shadow: 0 0 20px rgba(0, 240, 255, 0.4);
        transition: all 0.3s ease;
        border: none;
        position: relative;
        z-index: 1;
    }
    .d-neon-btn::before {
        content: \"\"; position: absolute; inset: 2px; background: #0a0f1c; border-radius: 10px; z-index: -1; transition: opacity 0.3s;
    }
    .d-neon-btn:hover::before { opacity: 0; }
    .d-neon-btn:hover { box-shadow: 0 0 30px rgba(176, 38, 255, 0.6); transform: scale(1.02); }

    .d-btn-solid {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e2e8f0;
        color: #0a0f1c;
        border-radius: 12px;
        padding: 1rem 2.5rem;
        font-weight: 800;
        transition: all 0.3s ease;
    }
    .d-btn-solid:hover { background: #fff; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(255,255,255,0.1); }

    .d-text-gradient {
        background: linear-gradient(to right, #00f0ff, #b026ff, #00f0ff);
        background-size: 200% auto;
        color: transparent;
        -webkit-background-clip: text;
        background-clip: text;
        animation: shine 5s linear infinite;
    }";

$css_new = ".d-page {
        background: #ffffff;
        color: #0f172a;
        font-family: 'Poppins', sans-serif;
        overflow-x: hidden;
        position: relative;
    }
    .d-page::before {
        content: \"\";
        position: absolute;
        top: 0; left: 0; right: 0; height: 100vh;
        background: radial-gradient(circle at 50% 0%, rgba(14, 165, 233, 0.05), transparent 60%);
        pointer-events: none;
        z-index: 0;
    }
    
    .d-glass-card {
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 1);
        border-radius: 20px;
        padding: 2.5rem;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); /* very subtle light shadow */
    }
    .d-glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(14, 165, 233, 0.1), 0 0 20px rgba(14, 165, 233, 0.05);
        border-color: rgba(14, 165, 233, 0.3);
    }
    
    .d-neon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        color: #ffffff !important; /* ensure light mode colored btn text is white */
        border-radius: 12px;
        padding: 1rem 2.5rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        box-shadow: 0 10px 20px rgba(14, 165, 233, 0.25);
        transition: all 0.3s ease;
        border: none;
        position: relative;
        z-index: 1;
    }
    .d-neon-btn:hover { box-shadow: 0 15px 30px rgba(99, 102, 241, 0.35); transform: scale(1.02); }

    .d-btn-solid {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #0f172a;
        border-radius: 12px;
        padding: 1rem 2.5rem;
        font-weight: 800;
        transition: all 0.3s ease;
    }
    .d-btn-solid:hover { background: #e2e8f0; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }

    .d-text-gradient {
        background: linear-gradient(to right, #0ea5e9, #6366f1, #0ea5e9);
        background-size: 200% auto;
        color: transparent;
        -webkit-background-clip: text;
        background-clip: text;
        animation: shine 5s linear infinite;
    }";

$content = str_replace($css_old, $css_new, $content);

// 2. Remove Dark Table Overrides (leaving it light)
$start = strpos($content, '/* Table Dark Mode Overrides */');
$end = strpos($content, '/* Kept table styles untouched */');
if ($start !== false && $end !== false) {
    $content = substr($content, 0, $start) . "\n    " . substr($content, $end);
}

// 3. Make the dark classes light
$content = str_replace('text-white', 'text-slate-900', $content);
$content = str_replace('text-slate-400', 'text-slate-500', $content);
$content = str_replace('text-slate-300', 'text-slate-600', $content);
$content = str_replace('border-white/5', 'border-slate-200', $content);
$content = str_replace('border-white/10', 'border-slate-300', $content);
$content = str_replace('border-white/20', 'border-slate-400', $content);
$content = str_replace('bg-white/5', 'bg-slate-50', $content);
$content = str_replace('bg-white/10', 'bg-slate-100', $content);
$content = str_replace('hover:bg-white/10', 'hover:bg-slate-200', $content);
$content = str_replace('backdrop-blur-md', 'backdrop-blur-none', $content);
$content = str_replace('bg-[#0a0f1c]', 'bg-white', $content);
$content = str_replace('bg-[#110e20]', 'bg-slate-50', $content);
$content = str_replace('bg-[#070b14]', 'bg-white', $content);

file_put_contents($file, $content);
echo "OK!";
