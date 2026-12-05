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
  <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Bubbles Family Clinic home">
   <span class="brand-logo">
    <?php if (has_custom_logo()) { echo wp_get_attachment_image(get_theme_mod('custom_logo'), 'full', false, array('class' => 'custom-logo', 'alt' => 'Bubbles Family Clinic')); } else { ?><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/bubbles-mark.svg'); ?>" alt="Bubbles Family Clinic logo"><?php } ?>
   </span>
   <span class="brand-copy">Bubbles Family Clinic<small>Care for every little moment</small></span>
  </a>
  <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="primary-navigation"><span></span><span></span><span></span></button>
  <nav class="main-nav" id="primary-navigation" aria-label="Main navigation">
   <a href="<?php echo esc_url(home_url('/#home')); ?>">Home</a><a href="<?php echo esc_url(home_url('/#services')); ?>">Our Services</a><a href="<?php echo esc_url(home_url('/#about')); ?>">About Us</a><a href="<?php echo esc_url(home_url('/#location')); ?>">Find Us</a>
  </nav>
  <a class="btn header-cta" href="<?php echo esc_url(home_url('/#appointment')); ?>">Book an Appointment</a>
 </div>
</header>
