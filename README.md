# CloudTroops

MVP platform untuk mempertemukan pemilik aplikasi dengan customer/early adopter.

## Stack
- Backend: Laravel
- Frontend: Blade + Tailwind/Vite
- Database: PostgreSQL
- Email: Resend SMTP-ready

## MVP loop
Discover product → try/demo → structured feedback → follow updates → optional external support/donation.

## Local setup
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set PostgreSQL and Resend values in `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=cloudtroops
DB_USERNAME=postgres
DB_PASSWORD=

MAIL_MAILER=resend
MAIL_HOST=smtp.resend.com
MAIL_PORT=587
MAIL_USERNAME=resend
MAIL_PASSWORD=your_resend_api_key
MAIL_FROM_ADDRESS=hello@your-domain.com
```

Run:
```bash
php artisan migrate --seed
npm run dev
php artisan serve
```

## Phase 1 features
- Product listing/search with stage and goal filters
- Publish/edit/delete product page with founder owner protection
- Product detail page with logo and screenshots
- Try/demo links
- External donation/support link
- Upvote
- Structured customer feedback
- Founder dashboard traction stats
- Feedback inbox with product, willingness, and rating filters
- FeedbackReceived email notification (Resend SMTP-ready)

## Verification
```bash
php artisan migrate:fresh --seed
npm run build
php artisan test
```

## Current phase notes
Phase 1.2 improves discovery filtering and founder feedback management. Payment, freelancer marketplace, investor reports, LMS/workshops, and internal wallet are intentionally deferred.
