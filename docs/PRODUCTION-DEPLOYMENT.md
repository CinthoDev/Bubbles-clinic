# Production deployment plan — Bubbles Family Clinic

## Confirmed deployment details
- Site URL: https://bubbles.mapasha.africa
- WordPress installer: Softaculous (cPanel)
- WordPress administrator email: el.cintho@gmail.com
- GitHub source: https://github.com/CinthoDev/Bubbles-clinic
- Theme directory in repository: wp-content/themes/bubbles-clinic

## Important status
This document prepares the deployment. WordPress has not yet been installed and no changes have been made to the cPanel account. The actual hosting document root, DNS state, SSL status, database and administrator password must be confirmed/created inside cPanel.

## Phase 1 — DNS and domain readiness
1. In the DNS provider for `mapasha.africa`, confirm that the subdomain `bubbles` has the correct DNS records for the cPanel hosting server. Use the exact A record target or nameserver instructions supplied by the hosting provider; do not guess an IP address.
2. If the domain uses a CDN/proxy, ensure its DNS/proxy settings are compatible with the host's AutoSSL validation process.
3. In cPanel → Domains, confirm `bubbles.mapasha.africa` exists and note its exact document root. It may be a directory such as `public_html/bubbles`, but use the actual path shown in cPanel.
4. Confirm the domain resolves to the intended hosting account before installing WordPress.

## Phase 2 — Install WordPress with Softaculous
1. Sign in to cPanel and open Softaculous Apps Installer → WordPress → Install.
2. Choose protocol `https://` only after SSL is issued and active. If SSL is not yet active, install with the host-recommended process and switch to HTTPS after certificate issuance.
3. Choose domain `bubbles.mapasha.africa`.
4. Leave the **In Directory** field empty to install WordPress at the domain root. Do not enter `wp`, `wordpress`, or another folder unless a subdirectory installation is deliberately wanted.
5. Set Site Name: `Bubbles Family Clinic`.
6. Set Site Description: `Family healthcare, paediatric care and preventive health services.` (Can be edited later.)
7. Administrator email: `el.cintho@gmail.com`.
8. Create a unique administrator username (not `admin`) and a long, unique password. Store credentials in a password manager. Do not send the password in chat or commit it to GitHub.
9. Allow Softaculous to create a new database and database user automatically, with a unique password.
10. Enable automatic updates for WordPress security/minor releases if offered. Avoid enabling automatic updates for every plugin/theme without a backup and test plan.
11. Complete installation and verify `https://bubbles.mapasha.africa/wp-admin/` loads.

## Phase 3 — Install the custom theme
### First deployment (recommended)
1. Download the repository ZIP from GitHub: https://github.com/CinthoDev/Bubbles-clinic/archive/refs/heads/main.zip
2. Extract it on your computer.
3. In cPanel File Manager, open the document root confirmed in Phase 1, then `wp-content/themes/`.
4. Upload the inner `bubbles-clinic` directory from the repository's `wp-content/themes/` path.
5. Verify the theme stylesheet exists at `wp-content/themes/bubbles-clinic/style.css` relative to the WordPress root.
6. In WordPress Admin → Appearance → Themes, activate **Bubbles Family Clinic**.

### Future Git-based deployment
The repository is public and contains the theme source. cPanel Git Version Control can clone it, but deployment must target only the theme directory. Do not deploy the whole repository into the WordPress document root because it contains a nested theme path and documentation. Confirm the cPanel document root and account home path before writing a `.cpanel.yml` deployment file. Never overwrite WordPress core or `wp-config.php`.

## Phase 4 — Configure clinic settings
WordPress Admin → Appearance → Customize → Bubbles Clinic Details:
- Clinic phone: confirm the published number `+256 777 680 537`.
- WhatsApp number: confirm the international digits-only number before saving (expected format begins `256`; verify the complete number with the clinic).
- Appointment notification email: enter the clinic's monitored mailbox. The WordPress administrator email `el.cintho@gmail.com` is not automatically the clinic's appointment inbox unless explicitly intended.
- Address: verify `Ntinda Kigoowa Road, near Ntinda Hospital` and add any missing locality details.
- Opening hours: enter only confirmed opening hours.
- Google Maps embed URL: optional; use the clinic's exact map pin and a Google Maps embed URL beginning with `https://www.google.com/maps/embed`.

Upload the clinic's approved logo via Appearance → Customize → Site Identity. The current included SVG is a temporary stand-in, not a confirmed copy of the final logo.

## Phase 5 — Email and privacy
1. Create or choose a clinic-owned mailbox for appointment notifications.
2. Configure SMTP in WordPress using the hosting provider's SMTP details. Keep SMTP credentials in WordPress settings, not in GitHub.
3. Send a test email and submit a test appointment enquiry. Verify delivery and spam filtering.
4. Publish the clinic's privacy policy and contact information.
5. The current form sends an enquiry email only; it does not confirm an appointment or store the request in WordPress. Do not collect sensitive medical information through the message field.

## Phase 6 — Go-live checks
- HTTPS works and HTTP redirects to HTTPS.
- Homepage and all section navigation work on desktop and mobile.
- Phone and WhatsApp links open the correct destination.
- Appointment enquiry email is delivered to the correct clinic mailbox.
- Exact address, map pin and opening hours have been verified.
- Approved logo is installed.
- Privacy notice is published.
- Backups for both database and files are configured and restoration is understood.
- WordPress core, theme and plugins are updated; unused plugins/themes removed.
- Test as a visitor and as an administrator.

## What is still needed from the hosting account
- Confirmation that `bubbles.mapasha.africa` resolves to this cPanel account
- Exact document root shown under cPanel → Domains
- Confirmation that AutoSSL/SSL is active
- Confirmation of the final clinic appointment notification mailbox
- Final approved clinic logo and verified WhatsApp number/opening hours

Do not share cPanel, WordPress, database or SMTP passwords in chat. Enter credentials directly into the hosting control panel.
