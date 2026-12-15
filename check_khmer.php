<?php
$files = [
    'resources/views/auth/login.blade.php',
    'resources/views/documents/edit.blade.php',
    'resources/views/documents/show.blade.php',
    'resources/views/documents/index.blade.php',
    'resources/views/layouts/app.blade.php',
    'resources/views/layouts/admin.blade.php',
    'resources/views/profiles/create.blade.php',
    'resources/views/profiles/edit.blade.php',
    'resources/views/profiles/index.blade.php',
    'resources/views/profiles/show.blade.php',
    'resources/views/settings/index.blade.php',
];
foreach($files as $f) {
    if(file_exists($f)) {
        $c = file_get_contents($f);
        // Find if there is any khmer string not wrapped in __()
        // Wait, a simple check if any Khmer text exists is fine.
        if(preg_match('/[\x{1780}-\x{17FF}]/u', $c)) {
            echo $f . "\n";
        }
    }
}
