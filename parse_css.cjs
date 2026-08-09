const fs = require('fs');
const html = fs.readFileSync('ultahost.html', 'utf8');
const darkThemeMatch = html.match(/\[data-theme=["']dark["'][^}]*{([^}]+)}/);
if (darkThemeMatch) {
    console.log('Dark theme props:', darkThemeMatch[1]);
}
const bgMatch = html.match(/--[\w-]+(?:bg|background)[^:]*:\s*(#[0-9a-fA-F]{3,6})/g);
if (bgMatch) {
    console.log('BG vars:', bgMatch.slice(0, 10));
}
