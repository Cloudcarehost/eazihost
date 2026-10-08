<?php
$f = "routes/web.php";
$c = file_get_contents($f);

// Add cloud-hosting route
$cloudRoute = "Route::get(\"/cloud-hosting\", fn (HostingPageController \$controller) => \$controller->show(\"cloud\"))->name(\"hosting.cloud\");\n";

// Insert right after vps-hosting
$c = str_replace(
    "Route::get(\"/vps-hosting\", fn (HostingPageController \$controller) => \$controller->show(\"vps\"))->name(\"hosting.vps\");",
    "Route::get(\"/vps-hosting\", fn (HostingPageController \$controller) => \$controller->show(\"vps\"))->name(\"hosting.vps\");\n" . $cloudRoute,
    $c
);

// Add redirect
$cloudRedirect = "Route::redirect(\"/hosting/cloud\", \"/cloud-hosting\", 301);\n";
$c = str_replace(
    "Route::redirect(\"/hosting/vps\", \"/vps-hosting\", 301);",
    "Route::redirect(\"/hosting/vps\", \"/vps-hosting\", 301);\n" . $cloudRedirect,
    $c
);

file_put_contents($f, $c);
echo "Routes patched.\n";

