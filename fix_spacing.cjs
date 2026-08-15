const fs = require('fs');
let content = fs.readFileSync('c:/xampp/htdocs/website/resources/views/user/home.blade.php', 'utf8');

// The main section padding
content = content.replace(/py-24/g, 'py-12 md:py-16');
content = content.replace(/py-20/g, 'py-10 md:py-14');

// The hero padding
content = content.replace(/pt-28 pb-32 lg:pt-40 lg:pb-40/g, 'pt-20 pb-16 lg:pt-28 lg:pb-24');

// Bottom margins within sections
content = content.replace(/mb-16/g, 'mb-10 md:mb-12');
content = content.replace(/mb-12/g, 'mb-8 md:mb-10');

// Gaps in grid/flex layouts
content = content.replace(/gap-16/g, 'gap-10 lg:gap-12');
content = content.replace(/gap-12/g, 'gap-8 lg:gap-10');

fs.writeFileSync('c:/xampp/htdocs/website/resources/views/user/home.blade.php', content, 'utf8');
console.log('Successfully updated spacing across the entire homepage.');
