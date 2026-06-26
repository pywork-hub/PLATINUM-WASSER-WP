<?php 


require_once get_template_directory() . '/vendor/autoload.php';

add_action('after_setup_theme', function() {
    \Carbon_Fields\Carbon_Fields::boot();
});

require_once get_template_directory() . '/includes/carbon/general/general.php';
require_once get_template_directory() . '/includes/carbon/pages/home.php';
require_once get_template_directory() . '/includes/carbon/pages/history.php';
require_once get_template_directory() . '/includes/carbon/pages/about-water.php';
require_once get_template_directory() . '/includes/carbon/pages/properties.php';
require_once get_template_directory() . '/includes/carbon/pages/contacts.php';
require_once get_template_directory() . '/includes/carbon/posts/product.php';