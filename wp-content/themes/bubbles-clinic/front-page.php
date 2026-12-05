<?php get_header(); ?>
<main>
<section class="hero" id="home"><div class="container hero-grid">
 <div><span class="eyebrow">Your family's health comes first</span><h1>Little moments.<br><span>Healthy futures.</span></h1><p class="hero-copy">Compassionate, accessible healthcare for the whole family. From children's wellness and immunisation to everyday check-ups, we're here to help your family thrive.</p>
  <div class="hero-actions"><a class="btn" href="#appointment">Request an Appointment <span aria-hidden="true">→</span></a><a class="btn btn-light" href="<?php echo esc_url(bubbles_clinic_whatsapp_link()); ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></div>
 </div>
 <div class="hero-art" aria-label="Bubbles Family Clinic"><div class="hero-circle"><img class="hero-symbol" src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/bubbles-mark.svg'); ?>" alt=""></div><div class="floating-note one">♡ Caring for every age</div><div class="floating-note two">✦ Your health matters</div></div>
</div></section>
<section class="section" id="services"><div class="container"><div class="section-heading"><span class="eyebrow">How we can help</span><h2>Care that grows with your family</h2><p>Practical, thoughtful healthcare services designed around your family's wellbeing.</p></div>
 <div class="services-grid">
  <article class="service-card"><div class="service-icon">♡</div><h3>General Health Check-ups</h3><p>Routine health assessments and consultations to help you stay on top of your wellbeing.</p></article>
  <article class="service-card"><div class="service-icon">☀</div><h3>Pediatric Care</h3><p>Attentive healthcare for babies and children, supporting healthy growth and development.</p></article>
  <article class="service-card"><div class="service-icon">✚</div><h3>Vaccination &amp; Immunisation</h3><p>Immunisation services to help protect children and families against preventable diseases.</p></article>
  <article class="service-card"><div class="service-icon">✿</div><h3>Minor Procedures &amp; Wound Care</h3><p>Care for minor injuries, wound assessment and appropriate basic procedures.</p></article>
  <article class="service-card"><div class="service-icon">⚕</div><h3>Laboratory Testing</h3><p>Laboratory testing to support assessment and informed clinical decisions.</p></article>
  <article class="service-card"><div class="service-icon">☘</div><h3>Health Education &amp; Prevention</h3><p>Clear health information and preventive guidance to support healthier everyday choices.</p></article>
 </div></div></section>
<section class="section section-soft" id="about"><div class="container about-grid">
 <div class="about-panel"><span class="eyebrow" style="color:#f4bd45">Bubbles Family Clinic</span><h3>A caring place for your family.</h3><p>We believe good healthcare begins with listening, kindness and making every family feel welcome.</p></div>
 <div class="about-copy"><span class="eyebrow">Welcome to Bubbles</span><h2>Healthcare with a human touch.</h2><p>Whether you're visiting for a routine check-up, your child's immunisation or advice on staying healthy, our team is committed to treating every patient with respect and care.</p><ul class="check-list"><li>Friendly, family-focused care</li><li>Services for children and adults</li><li>Health education and preventive support</li><li>Easy appointment enquiries by phone or WhatsApp</li></ul><a class="btn" href="#appointment">Get in touch</a></div>
</div></section>
<section class="section" id="appointment"><div class="container appointment-wrap">
 <div class="appointment-info"><span class="eyebrow" style="color:#f4bd45">We're ready to help</span><h2>Let's plan your visit.</h2><p>Send an appointment enquiry and our team will contact you to discuss availability. Your appointment is confirmed only after the clinic contacts you.</p>
 <div class="contact-line"><strong>Call us</strong><br><a style="color:#fff" href="<?php echo esc_attr(bubbles_clinic_phone_link()); ?>"><?php echo esc_html(get_theme_mod('bubbles_phone', '+256 777 680 537')); ?></a></div>
 <div class="contact-line"><strong>WhatsApp</strong><br><a style="color:#fff" href="<?php echo esc_url(bubbles_clinic_whatsapp_link()); ?>" target="_blank" rel="noopener">Message our team</a></div>
 <div class="contact-line"><strong>Clinic location</strong><br><?php echo esc_html(get_theme_mod('bubbles_address', 'Ntinda Kigoowa Road, near Ntinda Hospital')); ?></div>
 </div>
 <div class="appointment-form">
  <h2>Appointment enquiry</h2><p>Complete the details below. Please do not include private medical information.</p>
  <?php if (isset($_GET['appointment']) && $_GET['appointment'] === 'sent') : ?><div class="notice" role="status">Thank you. Your enquiry has been sent. Our team will contact you to confirm availability.</div><?php elseif (isset($_GET['appointment']) && $_GET['appointment'] === 'error') : ?><div class="notice error" role="alert">We couldn't send your enquiry. Please call or WhatsApp the clinic directly.</div><?php endif; ?>
  <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
   <input type="hidden" name="action" value="bubbles_appointment"><?php wp_nonce_field('bubbles_appointment', 'bubbles_nonce'); ?>
   <div class="form-grid">
    <div class="field"><label for="patient_name">Your name *</label><input id="patient_name" name="patient_name" autocomplete="name" required maxlength="100"></div>
    <div class="field"><label for="patient_phone">Phone number *</label><input id="patient_phone" name="patient_phone" type="tel" autocomplete="tel" required maxlength="40"></div>
    <div class="field"><label for="service">Service *</label><select id="service" name="service" required><option value="">Select a service</option><option>General health check-up</option><option>Pediatric care</option><option>Vaccination and immunisation</option><option>Minor procedures and wound care</option><option>Laboratory testing</option><option>Health education and preventive care</option><option>Other enquiry</option></select></div>
    <div class="field"><label for="preferred_date">Preferred visit date</label><input id="preferred_date" name="preferred_date" type="date" min="<?php echo esc_attr(wp_date('Y-m-d')); ?>"></div>
    <div class="field full"><label for="message">Additional note (optional)</label><textarea id="message" name="message" maxlength="500" placeholder="A brief note about your appointment request (please do not include sensitive medical details)."></textarea></div>
    <div class="field full"><button class="btn" type="submit">Send appointment enquiry →</button></div>
   </div>
  </form>
  <p><small>Submitting this form does not confirm an appointment. Please wait for the clinic to contact you.</small></p>
 </div>
</div></section>
<section class="section section-soft" id="location"><div class="container"><div class="section-heading"><span class="eyebrow">Visit us</span><h2>Find Bubbles Family Clinic</h2><p>We look forward to welcoming you.</p></div>
 <div class="location-card"><div class="location-copy"><h3>Our clinic</h3><p><?php echo esc_html(get_theme_mod('bubbles_address', 'Ntinda Kigoowa Road, near Ntinda Hospital')); ?></p><p><strong>Opening hours:</strong><br><?php echo esc_html(get_theme_mod('bubbles_hours', 'Please contact us for current opening hours')); ?></p><p><strong>Phone:</strong> <a href="<?php echo esc_attr(bubbles_clinic_phone_link()); ?>"><?php echo esc_html(get_theme_mod('bubbles_phone', '+256 777 680 537')); ?></a></p><a class="btn" href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode(get_theme_mod('bubbles_address', 'Ntinda Kigoowa Road, near Ntinda Hospital')); ?>" target="_blank" rel="noopener">Get directions ↗</a></div>
 <?php $map = get_theme_mod('bubbles_map_url', ''); if ($map && strpos($map, 'https://www.google.com/maps/embed') === 0) : ?><iframe class="map-frame" src="<?php echo esc_url($map); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map showing Bubbles Family Clinic"></iframe><?php else : ?><div class="map-frame" style="display:grid;place-items:center;text-align:center;padding:25px"><div><div style="font-size:2.5rem">📍</div><strong>Ntinda, Kampala</strong><p>Ntinda Kigoowa Road, near Ntinda Hospital</p><small>Add a Google Maps embed URL in Appearance → Customize → Bubbles Clinic Details to show the map here.</small></div></div><?php endif; ?>
 </div></div></section>
</main>
<?php get_footer(); ?>
