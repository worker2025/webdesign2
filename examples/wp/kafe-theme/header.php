<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(get_bloginfo('name')); ?></a>
  <?php wp_nav_menu(['theme_location' => 'primary', 'container' => 'nav', 'fallback_cb' => false]); ?>
</header>
<main>
