# Bubbles Family Clinic — Full cPanel Installation

This repository contains the custom WordPress theme, not WordPress core. Keep WordPress core and live configuration out of GitHub. The repository is public, so never commit database credentials, SMTP passwords, WordPress salts, backups, or patient information.

## 1. Prepare the production domain in cPanel
The selected production address is **https://clinic.mapasha.africa**. The previously discussed `bubbles.mapasha.africa` address has been superseded.
1. In cPanel → Domains, add or confirm `clinic.mapasha.africa` and note its exact document root.
2. In the DNS zone for `mapasha.africa`, verify the `clinic` record points to the hosting server using the exact target supplied by the hosting provider. Do not guess an IP address.
3. Allow DNS to propagate and confirm the domain resolves to this cPanel account.
4. Enable a free SSL certificate (typically AutoSSL / Let's Encrypt, depending on the host) and verify `https://clinic.mapasha.africa` loads securely.
5. Confirm the hosting account has a supported PHP version and a MySQL/MariaDB database service. Use the PHP version recommended by the current WordPress requirements and available from the host.

## 2. Install WordPress
Recommended method: cPanel **Softaculous Apps Installer** or the host's WordPress Manager.
1. Open Softaculous → WordPress → Install.
2. Select domain `clinic.mapasha.africa` and leave the installation directory blank to install at the domain root.
3. Set the site name to **Bubbles Family Clinic**.
4. Create a unique administrator username (not `admin`) and a long, unique password.
5. Use a valid clinic administrator email address.
6. Allow the installer to create a new database and database user with a unique password.
7. Enable HTTPS if the installer offers that option and SSL is already active.
8. Complete installation and sign in at `https://clinic.mapasha.africa/wp-admin/`.

If Softaculous is unavailable, use the hosting provider's WordPress installation tool or install the official WordPress package manually. Do not upload a WordPress core copy from this repository.

## 3. Install the Bubbles Clinic theme from this GitHub repository
The theme source lives at:
`wp-content/themes/bubbles-clinic/`

Two deployment options:

### Option A — cPanel File Manager (simplest first deployment)
1. Download the repository ZIP from GitHub using **Code → Download ZIP**.
2. In cPanel File Manager, open the WordPress document root, then `wp-content/themes/`.
3. Upload the ZIP and extract it.
4. Ensure the final theme folder is exactly `bubbles-clinic`, so the theme stylesheet is at `wp-content/themes/bubbles-clinic/style.css`.
5. If the downloaded ZIP has an outer repository folder, move only the inner `bubbles-clinic` theme directory into `wp-content/themes/`.

### Option B — cPanel Git Version Control (ongoing updates)
1. In cPanel, open **Git Version Control** and create/clone the repository:
   `https://github.com/CinthoDev/Bubbles-clinic.git`
2. Clone it outside the public web document root where possible, for example in a private repository directory under the account home.
3. Use cPanel's **Manage** / **Deploy HEAD Commit** workflow to deploy only the theme folder into the WordPress document root at `wp-content/themes/bubbles-clinic`.
4. Configure a deployment file only after confirming the actual cPanel account home path and WordPress document root. Do not guess the server path or overwrite WordPress core.

The Git repository is public. Do not place secrets or private configuration in it.

## 4. Activate and configure the theme
1. In WordPress Admin, go to **Appearance → Themes**.
2. Activate **Bubbles Family Clinic**.
3. Go to **Appearance → Customize → Bubbles Clinic Details**.
4. Verify/update:
   - Clinic phone number
   - WhatsApp number in international digits only (example format: 2567XXXXXXXX)
   - Appointment notification email
   - Full clinic address
   - Opening hours
   - Optional Google Maps embed URL (must begin with `https://www.google.com/maps/embed`)
5. Upload the clinic's approved original logo in **Appearance → Customize → Site Identity** if replacing the included temporary vector mark.
6. Set the site title and site icon in Site Identity.

## 5. Email delivery
WordPress `wp_mail()` may not deliver reliably without SMTP.
1. Create a mailbox on the clinic's domain in cPanel Email Accounts.
2. Configure an SMTP plugin using the host's documented SMTP hostname, port, encryption, mailbox username and password.
3. Keep the SMTP password in the plugin settings, never in GitHub.
4. Send a test email, then submit a test appointment enquiry and confirm the clinic inbox receives it. Check spam/junk folders.

## 6. Privacy, security and launch checks
- Add a Privacy Policy page and publish the clinic's approved privacy notice and contact details.
- The current appointment form is an enquiry request, not a confirmed appointment. The clinic must contact the visitor to confirm availability.
- The form sends an email and does not save submissions in the WordPress database.
- Do not ask visitors to enter diagnoses, medical histories, test results, or other sensitive health information in the free-text field.
- Restrict WordPress administrator accounts to authorised staff; use unique passwords and two-factor authentication where available.
- Keep WordPress core, theme and plugins updated; remove unused themes/plugins.
- Configure automatic database and file backups and test restoration.
- Verify the clinic's actual phone, WhatsApp, address, map pin, hours and email before launch.
- Test the website on mobile, desktop, and over HTTPS.

## 7. Current theme limitations / items to confirm
- The included SVG is a temporary vector mark; replace it with the clinic's approved original logo before launch.
- The map is a location link unless a valid Google Maps embed URL is configured.
- Appointment requests are emailed only; they are not synchronised to a calendar or booking system.
- No payment, patient portal, medical records, or clinical data capture is included.

## Required details before production deployment
- Confirmation that `clinic.mapasha.africa` is added in cPanel and its DNS resolves correctly
- cPanel WordPress document root (directory path shown in cPanel Domains)
- Confirmation that SSL is active for the new domain
- Confirmation that Softaculous/WordPress Manager is available
- Clinic administrator email address
- Final clinic logo asset and confirmed clinic contact details

Do not send passwords, database credentials, SMTP passwords, or WordPress salts in chat. Enter those directly into cPanel/WordPress.
