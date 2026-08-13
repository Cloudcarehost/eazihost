const fs = require('fs');
const filePath = 'c:\\xampp\\htdocs\\website\\resources\\views\\layouts\\userapp.blade.php';
let content = fs.readFileSync(filePath, 'utf8');

// The CSS needs to include the old class names so they don't break if they are hardcoded somewhere
content = content.replace(/\.plan-card, \.plan-card-light/g, '.plan-card, .plan-card-light, .plan-card-dark');
content = content.replace(/\.section-light/g, '.section-light, .section-dark');
content = content.replace(/\.billing-toggle-dark, \.billing-toggle-light/g, '.billing-toggle-dark, .billing-toggle-light, .billing-toggle');

// Also, the old layout had .btn-accent text-white
// Note: it was written as .btn-accent text-white in CSS which is invalid CSS (meaning .btn-accent descendant text-white).
// It was probably meant to be .btn-accent.text-white or just .btn-accent.
// In the original file:
/*
.btn-accent text-white {
    background: linear-gradient(135deg, #ea580c, #f97316);
...
*/
// My script rewrote it to:
/*
.btn-accent {
    background: var(--cc-accent, #146EF5);
...
*/
// That's actually correct and better.

fs.writeFileSync(filePath, content, 'utf8');
console.log("Patched userapp.blade.php to support old class names");
