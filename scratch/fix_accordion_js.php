<?php
$file = __DIR__ . '/../resources/views/hosting/vps.blade.php';
$content = file_get_contents($file);

// Find the inline script and wrap its contents in DOMContentLoaded just in case
$script_start = '<script> document.querySelectorAll(\'.feat-toggle\')';
if (strpos($content, $script_start) !== false) {
    // Replace the opening tag to include DOMContentLoaded
    $new_script_start = '<script> document.addEventListener("DOMContentLoaded", () => { document.querySelectorAll(\'.feat-toggle\')';
    $content = str_replace($script_start, $new_script_start, $content);
    
    // Now we need to close the DOMContentLoaded at the end of that specific script block.
    // Let's find the end of this script block.
    $script_end_pos = strpos($content, '</script>', strpos($content, $new_script_start));
    if ($script_end_pos !== false) {
        $before = substr($content, 0, $script_end_pos);
        $after = substr($content, $script_end_pos);
        $content = $before . ' }); ' . $after;
    }
}

file_put_contents($file, $content);
echo "JS wrapped successfully!\n";
