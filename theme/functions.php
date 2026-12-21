<?php
// Motyw blokowy nie ładuje style.css sam - dołączamy skompilowany CSS z Sassa.
add_action('wp_enqueue_scripts', function () {
    $plik = '/assets/css/main.min.css';
    wp_enqueue_style(
        'devops-wp',
        get_theme_file_uri($plik),
        [],
        filemtime(get_theme_file_path($plik))
    );
});

// Te same style w edytorze bloków, żeby strona wyglądała tam jak na froncie.
add_action('after_setup_theme', function () {
    add_editor_style('assets/css/main.min.css');
});
