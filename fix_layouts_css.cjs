const fs = require('fs');

const filePath = 'c:\\xampp\\htdocs\\website\\resources\\views\\layouts\\userapp.blade.php';
let content = fs.readFileSync(filePath, 'utf8');

// The new root variables for a white theme, and properly updating the accent color to #146EF5
const newCSS = `:root {
    --cc-bg-primary: #ffffff;
    --cc-bg-secondary: #f9fafb;
    --cc-bg-card: #ffffff;
    --cc-border: #e5e7eb;
    --cc-accent: #146EF5;
    --cc-accent-light: #146EF5;
    --cc-accent-glow: rgba(20, 110, 245, 0.15);
    --cc-text-primary: #111827;
    --cc-text-secondary: #374151;
    --cc-text-muted: #6b7280;
}

/* Float animation */
.animate-float {
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
    100% { transform: translateY(0px); }
}

/* Subtle glow pulse */
@keyframes glowPulse {
    0%, 100% { box-shadow: 0 0 20px rgba(20, 110, 245, 0.1); }
    50% { box-shadow: 0 0 40px rgba(20, 110, 245, 0.2); }
}

.hero-glow {
    background: radial-gradient(ellipse 80% 60% at 50% 40%, rgba(20, 110, 245, 0.08) 0%, transparent 70%);
}

/* Custom container class */
.container {
    @apply w-full max-w-[1200px] mx-auto px-4;
}

/* Custom section padding */
section {
    @apply py-20;
}

/* Custom font family for Montserrat */
.font-poppins {
    font-family: 'Montserrat', sans-serif;
}

/* Dark card style renamed/adjusted for light theme */
.plan-card, .plan-card-light {
    background: var(--cc-bg-card);
    border: 1px solid var(--cc-border);
    border-radius: 1rem;
    transition: all 0.3s ease;
}
.plan-card:hover, .plan-card-light:hover {
    border-color: rgba(20, 110, 245, 0.3);
    box-shadow: 0 0 30px rgba(20, 110, 245, 0.08);
    transform: translateY(-2px);
}

.section-light {
    background: var(--cc-bg-primary);
}

/* Billing toggle */
.billing-toggle-dark, .billing-toggle-light {
    background: #f9fafb !important;
    border: 1px solid #e5e7eb !important;
    border-radius: 9999px !important;
    padding: 6px !important;
    display: inline-flex !important;
    gap: 8px !important;
    align-items: center !important;
}

.billing-toggle-dark .billing-btn, .billing-toggle-light .billing-btn {
    padding: 0.6rem 1.5rem !important;
    border-radius: 9999px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease !important;
    color: #4b5563 !important;
    background: transparent !important;
    border: 1px solid transparent !important;
    cursor: pointer !important;
    font-size: 0.875rem !important;
    line-height: 1.25rem !important;
    box-shadow: none !important;
}

.billing-toggle-dark .billing-btn:hover, .billing-toggle-light .billing-btn:hover {
    color: #111827 !important;
    background: #f3f4f6 !important;
}

.billing-toggle-dark .billing-btn.active, 
.billing-toggle-dark .billing-btn.bg-primary-hover,
.billing-toggle-light .billing-btn.active,
.billing-toggle-light .billing-btn.bg-primary-hover {
    background: var(--cc-accent, #146EF5) !important;
    color: white !important;
    border: 1px solid var(--cc-accent, #146EF5) !important;
    box-shadow: 0 0 15px rgba(20, 110, 245, 0.3) !important;
}

/* Accent button */
.btn-accent {
    background: var(--cc-accent, #146EF5);
    color: white !important;
    padding: 0.625rem 1.5rem;
    border-radius: 0.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
    display: inline-block;
    text-align: center;
}

.btn-accent:hover {
    background: #1059c4;
    box-shadow: 0 0 25px rgba(20, 110, 245, 0.3);
    transform: translateY(-1px);
}

/* Feature icon circle */
.feature-icon {
    width: 4rem;
    height: 4rem;
    background: rgba(20, 110, 245, 0.1);
    border: 1px solid rgba(20, 110, 245, 0.2);
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--cc-accent-light);
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

/* Stats banner */
.stats-banner {
    background: linear-gradient(135deg, rgba(20, 110, 245, 0.1) 0%, #f3f4f6 100%);
    border: 1px solid var(--cc-border);
}

/* Smooth scroll */
html {
    scroll-behavior: smooth;
}

/* Tech scroll */
.tech-scroll-container {
    overflow: hidden;
    position: relative;
}

.tech-scroll {
    display: flex;
    gap: 2rem;
    animation: scroll 30s linear infinite;
}

.tech-scroll:hover {
    animation-play-state: paused;
}

@keyframes scroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

.tech-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 80px;
}

.tech-icon {
    width: 50px;
    height: 50px;
    background: var(--cc-bg-card);
    border: 1px solid var(--cc-border);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
}

.tech-icon:hover {
    border-color: var(--cc-accent);
    box-shadow: 0 0 15px var(--cc-accent-glow);
}

.tech-name {
    font-size: 0.75rem;
    color: var(--cc-text-secondary);
}

/* Form inputs dark */
.input-dark, .input-light {
    background: #ffffff;
    border: 1px solid var(--cc-border);
    color: var(--cc-text-primary);
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
}

.input-dark:focus, .input-light:focus {
    border-color: var(--cc-accent);
    box-shadow: 0 0 0 3px var(--cc-accent-glow);
    outline: none;
}

.input-dark::placeholder, .input-light::placeholder {
    color: var(--cc-text-muted);
}

/* Discount badge */
.discount-badge.hidden {
    display: none !important;
}`;

// I need to extract everything inside <style> and replace it with newCSS.
let startIdx = content.indexOf('<style>');
let endIdx = content.indexOf('</style>');

if (startIdx !== -1 && endIdx !== -1) {
    let before = content.substring(0, startIdx + 7);
    let after = content.substring(endIdx);
    
    let modified = before + '\\n' + newCSS + '\\n' + after;
    fs.writeFileSync(filePath, modified, 'utf8');
    console.log("Updated styles in userapp.blade.php");
} else {
    console.log("Could not find <style> block in userapp.blade.php");
}
