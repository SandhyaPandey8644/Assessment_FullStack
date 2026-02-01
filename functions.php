<?php
/**
 * Escapes output to prevent XSS.
 * @param string $string
 * @return string
 */
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirects to a location and exit.
 * @param string $location
 */
function redirect_to($location) {
    header("Location: " . $location);
    exit;
}
?>
