# Hill Preparatory School website

The website is plain HTML, CSS and JavaScript in `public_html/`. PHP does two jobs:
it puts the shared header, footer and data into the pages (`build.php`), and it receives the forms.

## Folders

| Folder | What it holds | Public? |
|---|---|---|
| `public_html/` | The finished website. Do not edit by hand, except `forms/submit.php` and `forms/.user.ini` | Yes |
| `data/` | School details, news, events, services, photo descriptions | No |
| `photos/` | Cleaned photos the website uses | No |
| `src/` | Page templates, CSS, JavaScript, fonts, `.htaccess` template | No |
| `forms/` | Form questions (`schema.php`) and the form handler | No |
| `storage/` | Form submissions, uploads and logs | No |
| `docs/`, `tools/`, `Images/` | Documents, photo scripts and the originals. No need to upload | No |

## Build

PHP 8.1 or newer with `gd` (with WebP) and `mbstring`. `exif` is recommended, so that phone photos turn the right way up.

    php build.php

A mistake in a data file stops the build and leaves the live site as it was. The reason is in `storage/build-log.txt`.

## Deploy to BlacTec Cloud

1. Keep the old site's files and database as a backup, then empty `public_html`.
2. In the account's home folder, make a private folder called `hillprep` next to `public_html`.
3. Upload `build.php`, `data`, `photos`, `src`, `forms`, `storage` and `.env.example` into `hillprep`.
4. Upload the contents of this project's `public_html` into the account's `public_html`, including `.htaccess` and `forms/.user.ini` (hidden files).
5. In `hillprep`, copy `.env.example` to `.env` and fill it in (below).
6. Install a valid HTTPS certificate **before** switching over. The site always redirects to https, and the current certificate has expired.
7. Add a cron job every 10 minutes, so that news changes go live by themselves:

       php /home/ACCOUNT/hillprep/build.php --if-changed

8. Send one test of each form, then work through "After upload" in `docs/qa-report.md`.

If you keep the project in one folder instead, point the domain at its `public_html`. Both layouts work.

## Forms on GitHub Pages (no PHP)

GitHub Pages cannot run `forms/submit.php`, so the workflow builds with `--forms=formsubmit`. Every form then sends its answers, from the visitor's browser, to the school email in `data/site.json` through [FormSubmit](https://formsubmit.co). `.env`, `MAIL_TO_*` and `storage/` are not used in this mode.

- **One-time activation:** FormSubmit emails the school inbox a confirmation link the first time a form is sent. Send one test form from the live site and click the link, or no form will deliver.
- **Differences from the PHP handler:** no confirmation email to the sender, no CSV log, no uploads (the forms ask people to email documents instead), and the reference number is made in the browser and shown in the email subject. All topics go to the same inbox.
- **Privacy:** FormSubmit keeps a copy of each submission for 30 days. `src/pages/privacy.php` says so in this mode. Ask the school to review that wording.
- **Back to PHP hosting:** build without `--forms`.

## Email settings and inboxes

This section applies when the site runs on PHP hosting (the BlacTec steps above).


Everything is in `.env`:

- `APP_SECRET`: random text, 32 characters or more. Forms refuse to work without it.
- `SMTP_HOST`, `SMTP_PORT`, `SMTP_SECURE`, `SMTP_USER`, `SMTP_PASS`: the mailbox that sends.
- `MAIL_TO_ADMISSIONS`, `MAIL_TO_THERAPY`, `MAIL_TO_SPONSORSHIP`, `MAIL_TO_VOLUNTEERING`, `MAIL_TO_GENERAL`, `MAIL_TO_UPDATES`: who receives each form. Empty means the email in `data/site.json`.
- `ATTACH_UPLOADS=false` keeps documents on the server instead of attaching them to emails.

Phone numbers, address, hours, WhatsApp and social links are in `data/site.json` only.

## Submissions and parent updates

Each form has its own file in `storage/`, such as `apply.csv` and `updates.csv`. They open in Excel.
To export the parent updates list, download `storage/updates.csv` from the hosting File Manager. The school also gets an email for each sign-up.
When a parent asks to stop, delete their row.
A row marked `EMAIL FAILED` means the sender saw an error, and the school should contact them. The reason is in `errors.log`.

Nothing is deleted automatically. Once the school agrees how long to keep records, delete old rows and the matching files in `storage/uploads` on that schedule.

## Photos

`tools/convert-heic.ps1` and then `tools/prepare-photos.php` recreate `photos/` from `Images/`. The originals are only read.

## Optional extras, not installed

- **A login page for editing news (Decap CMS).** It needs a Git repository and a login service. The File Manager route in `docs/how-to-update-news.md` needs neither.
- **Analytics (Plausible or Umami).** Ask the school first, then add the address to the Content-Security-Policy in `src/htaccess.txt`.
- **Cloudflare Turnstile**, if spam gets past the hidden field, time check and rate limit.

Fonts: Baloo 2 and Atkinson Hyperlegible, both free to use. Email: PHPMailer 7.3.0 (licence in its folder).
