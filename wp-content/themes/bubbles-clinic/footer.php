<footer class="site-footer">
 <div class="container">
  <div class="footer-grid">
   <div class="footer-brand-block">
    <a class="footer-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Bubbles Family Clinic home">
     <?php if (has_custom_logo()) { echo wp_get_attachment_image(get_theme_mod('custom_logo'), 'full', false, array('class' => 'footer-custom-logo', 'alt' => 'Bubbles Family Clinic')); } else { ?><img class="footer-fallback-logo" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/bubbles-mark.svg'); ?>" alt="Bubbles Family Clinic"><?php } ?>
     <span>Bubbles Family Clinic<small>Compassionate family healthcare</small></span>
    </a>
    <p>Here for your family's health, at every stage.</p>
   </div>
   <div class="footer-links"><a href="<?php echo esc_url(home_url('/#services')); ?>">Services</a><a href="<?php echo esc_url(home_url('/#appointment')); ?>">Appointments</a><a href="<?php echo esc_url(home_url('/#location')); ?>">Location</a><a href="<?php echo esc_url(bubbles_clinic_whatsapp_link()); ?>" target="_blank" rel="noopener">WhatsApp</a></div>
  </div>
  <div class="copyright">© <?php echo esc_html(wp_date('Y')); ?> Bubbles Family Clinic. All rights reserved.</div>
 </div>
</footer>
<a class="btn mobile-cta" href="<?php echo esc_url(home_url('/#appointment')); ?>">Book an Appointment</a>
<?php wp_footer(); ?>
</body></html>
