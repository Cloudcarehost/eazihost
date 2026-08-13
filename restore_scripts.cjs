const fs = require('fs');
const { execSync } = require('child_process');

function restoreScripts(filePath) {
    try {
        console.log(`Restoring scripts for ${filePath}...`);
        const originalContent = execSync(`git show HEAD~1:${filePath}`).toString();
        const currentContent = fs.readFileSync(filePath, 'utf-8');
        
        // Extract all scripts from original
        const scriptRegex = /<script\b[^>]*>([\s\S]*?)<\/script>/gi;
        const originalScripts = [];
        let match;
        while ((match = scriptRegex.exec(originalContent)) !== null) {
            originalScripts.push(match[0]);
        }
        
        // Extract all scripts from current
        const currentScripts = [];
        while ((match = scriptRegex.exec(currentContent)) !== null) {
            currentScripts.push(match[0]);
        }
        
        console.log(`Found ${originalScripts.length} scripts in original, ${currentScripts.length} in current.`);
        
        if (originalScripts.length === currentScripts.length && originalScripts.length > 0) {
            let newContent = currentContent;
            for (let i = 0; i < originalScripts.length; i++) {
                // Check if current script has // comments and is mostly on one line
                if (currentScripts[i].includes('//') && currentScripts[i].split('\n').length < 5) {
                    console.log(`Replacing script ${i + 1}`);
                    newContent = newContent.replace(currentScripts[i], originalScripts[i]);
                } else if (filePath.includes('shared.blade.php') || filePath.includes('home.blade.php') || filePath.includes('wordpress.blade.php')) {
                    // For billing prices where I might have modified classNames
                    console.log(`Replacing script ${i + 1} for billing`);
                    let restoredScript = originalScripts[i];
                    // Re-apply the blue theme to billing buttons!
                    restoredScript = restoredScript.replace(
                        /btn\.classList\.remove\('bg-transparent', 'text-gray-600'\);\s*btn\.classList\.add\('bg-primary', 'text-white'\);/g,
                        "btn.classList.remove('bg-transparent', 'text-gray-600', 'bg-primary-hover', 'bg-primary', 'text-white'); btn.classList.add('bg-primary-hover', 'text-white');"
                    ).replace(
                        /btn\.classList\.remove\('bg-primary', 'text-white'\);\s*btn\.classList\.add\('bg-transparent', 'text-gray-600'\);/g,
                        "btn.classList.remove('bg-primary', 'bg-primary-hover', 'text-white'); btn.classList.add('bg-transparent', 'text-gray-600');"
                    ).replace(
                        /btn\.className = 'billing-btn[^']*';/g,
                        "btn.className = 'billing-btn px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-gray-900 bg-primary-hover border border-primary/30';"
                    ).replace(
                        /btn\.className = 'billing-btn px-6 py-2\.5 rounded-full text-sm font-semibold transition-all text-neutral-400 hover:text-white bg-\[\#141414\] border border-gray-800';/g,
                        "btn.className = 'billing-btn px-6 py-2.5 rounded-full text-sm font-semibold transition-all text-neutral-400 hover:text-gray-900 bg-[#141414] border border-gray-900';"
                    );
                    newContent = newContent.replace(currentScripts[i], restoredScript);
                } else {
                    console.log(`Replacing script ${i + 1} just in case`);
                    newContent = newContent.replace(currentScripts[i], originalScripts[i]);
                }
            }
            fs.writeFileSync(filePath, newContent);
            console.log(`Successfully restored scripts in ${filePath}`);
        } else if (currentScripts.length > 0) {
            // Replace by matching script content manually if counts differ
            console.log(`Mismatched script counts: original ${originalScripts.length}, current ${currentScripts.length}`);
            
            // Just write original scripts back directly over current scripts
            let newContent = currentContent;
            for (let i = 0; i < currentScripts.length; i++) {
                if (currentScripts[i].includes('//') && i < originalScripts.length) {
                    newContent = newContent.replace(currentScripts[i], originalScripts[i]);
                }
            }
            fs.writeFileSync(filePath, newContent);
            console.log(`Successfully restored partial scripts in ${filePath}`);
        } else {
            console.log(`0 scripts found in current.`);
        }
    } catch (e) {
        console.error(`Error processing ${filePath}:`, e.message);
    }
}

const files = [
    'resources/views/layouts/userapp.blade.php',
    'resources/views/user/partials/navigation.blade.php',
    'resources/views/user/home.blade.php',
    'resources/views/hosting/shared.blade.php',
    'resources/views/hosting/wordpress.blade.php',
    'resources/views/user/partials/footer.blade.php'
];

files.forEach(restoreScripts);
