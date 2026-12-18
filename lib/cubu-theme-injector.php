<?php
// cubu-theme-injector.php - Se incluye al final de layout/header para inyectar el CSS corporativo
if (!defined('CUBU_THEME_INJECTED')) {
    define('CUBU_THEME_INJECTED', true);
    echo '<link rel="stylesheet" href="' . BASE_URL . 'css/cubu-theme.css?v=' . filemtime(__DIR__ . '/../css/cubu-theme.css') . '">';
}
