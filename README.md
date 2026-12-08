# RentEasy SL — revised code package

Standalone PHP 8 / MySQL application for XAMPP. No Composer or Laravel required.

- Public website: `public/index.php`
- Dedicated administrator portal: `public/admin.php`
- Database schema: `database/schema.sql`
- Demo account seeder: `database/seed_demo.php`
- Full installation guide: `START_HERE.txt`

The public homepage, account selection and public sign-in do not expose administrator navigation. Administrator access is isolated in its own portal. The application detects its base URL from the current script path so nested XAMPP extraction folders do not break CSS, logos, images, form actions or redirects.
# RentEasy_SL
