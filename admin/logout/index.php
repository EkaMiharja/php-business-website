<?php
session_start();
session_unset();
session_destroy();

$cookies = ['username', 'session_token'];
foreach ($cookies as $cookie) {
    if (isset($_COOKIE[$cookie])) {
        setcookie($cookie, '', time() - 3600, '/');
    }
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Check if there's a redirect parameter
if (isset($_GET['redirect']) && $_GET['redirect'] === 'login') {
    header("Location: ../login/");
} else {
    header("Location: ../login/");
}
exit;
