<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
 <div class="container header-inner">
  <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
   <?php if (has_custom_logo()) { the_custom_logo(); } else { ?><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/bubbles-mark.svg'); ?>" alt="Bubbles Family Clinic logo"><?php } ?>
   <span>Bubbles Family Clinic<small>Care for every little moment</small></span>
  </a>
  <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
  <nav class="main-nav" aria-label="Main navigation">
   <a href="<?php echo esc_url(home_url('/#home')); ?>">Home</a><a href="<?php echo esc_url(home_url('/#services')); ?>">Our Services</a><a href="<?php echo esc_url(home_url('/#about')); ?>">About Us</a><a href="<?php echo esc_url(home_url('/#location')); ?>">Find Us</a>
  </nav>
  <a class="btn header-cta" href="<?php echo esc_url(home_url('/#appointment')); ?>">Book an Appointment</a>
 </div>
</header>
