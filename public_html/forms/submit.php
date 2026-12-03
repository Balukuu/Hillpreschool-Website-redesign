<?php
// Finds the private project folder (the one with forms/, data/ and .env), then hands over to it.
// It is normally the folder that contains public_html, or a folder called "hillprep" next to public_html.
$above = dirname(__DIR__, 2);
foreach ([$above, "$above/hillprep"] as $root) {
    if (is_file("$root/forms/lib/handler.php")) {
        require "$root/forms/lib/handler.php";
        (new FormHandler($root))->run();
        exit;
    }
}
http_response_code(500);
header('Content-Type: application/json');
echo '{"ok":false,"message":"We could not send your message."}';
