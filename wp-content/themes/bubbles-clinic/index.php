<?php get_header(); ?>
<main class="section"><div class="container"><?php if (have_posts()) : while (have_posts()) : the_post(); ?><article <?php post_class(); ?>><h1><?php the_title(); ?></h1><?php the_content(); ?></article><?php endwhile; else : ?><h1><?php esc_html_e('Welcome to Bubbles Family Clinic', 'bubbles-clinic'); ?></h1><?php endif; ?></div></main>
<?php get_footer(); ?>
