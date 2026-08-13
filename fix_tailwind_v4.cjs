const fs = require('fs');
const file = 'c:\\xampp\\htdocs\\website\\resources\\views\\layouts\\userapp.blade.php';
let content = fs.readFileSync(file, 'utf8');

const styleBlock = `
<style type="text/tailwindcss">
@theme {
  --color-primary: #146EF5;
  --color-primary-hover: #1059c4;
}
</style>
`;

if (!content.includes('type="text/tailwindcss"')) {
    content = content.replace('</head>', styleBlock + '</head>');
    fs.writeFileSync(file, content, 'utf8');
    console.log('Added tailwind v4 theme to userapp.blade.php');
} else {
    console.log('Theme already exists');
}
