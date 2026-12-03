# QA report

Tested 2 and 3 December 2026 on a Windows PC: desktop Chrome, PHP 8.4's built-in web server and a local mail catcher.
Screenshots of nine pages at 375, 768 and 1440 px are in `docs/screenshots/`.

**[x]** tested and passed. **[~]** partly tested. **[ ]** not tested, must be done after upload.

## Audit promises

- [x] **1:** The three phrases from other organisations were searched for across the project (except the originals and the PHPMailer library). None found.
- [x] **2:** The footer shows the school's mission, vision and values.
- [x] **3:** The pledge form sends. No payment fields, links or buttons exist.
- [~] **4:** The application form sends and returns a reference (HPS-2026-0001). The requirements and term dates are placeholders until the school answers.
- [x] **5:** No phone, email or P.O. Box is typed into any template. All come from `data/site.json`.
- [~] **6:** The contact form works. The map loads after a click, and the search it uses drops a pin on the school. Call and WhatsApp links are correct, but were not tapped on a real phone.
- [~] **7:** Home page: Lighthouse mobile performance **93**, main content **2.26 s**, layout shift **0** (median of 5 runs). See "Performance" below.
- [x] **8:** The facts match the brochure. The age is calculated from 1988.
- [x] **9:** Seven stories, no Twitter embed, guide written. A broken news file stops the build and leaves the site alone.
- [x] **10:** Ten services described. "Ask about this" pre-selects the service (tested with aqua therapy).
- [x] **11:** One H1 per page, no skipped heading levels, alt text on every image.
- [~] **12:** 126 internal links and files checked, none dead. Social links go to other websites and were not opened.

## Online services

- [x] All six forms accepted valid data.
- [x] Invalid data was rejected. Tested: empty application, weekend and past visit dates, updates sign-up with no contact details, bad email with an injected header.
- [x] With the mail server off, the contact form showed an error with phone and WhatsApp, kept the answers and showed no thank-you. All forms share this code.
- [x] The school inbox got each form. Senders who gave an email got a confirmation. Email is optional, except for volunteers, because many parents use only a phone.
- [x] Uploads rejected: wrong type renamed to .pdf, over 5 MB, too many files, over the total limit.
- [x] Spam checks: hidden field, time check, bad token, wrong website.
- [ ] The rate limit is in place but was not pushed to its limit.
- [ ] Real email through the school's own mail server.

## Technical

- [~] Structured data is valid JSON with the right types on the 12 pages checked. Google's Rich Results Test needs the live site. `openingHours` and `geo` are left out until confirmed. `Event` data appears when real dates are added.
- [ ] Share previews on WhatsApp and Facebook. The 1200×630 images and tags are in place.
- [ ] Old addresses redirect (301). **Written, but not run on a real Apache or LiteSpeed server.**
- [ ] Security headers. Same. The Content-Security-Policy was sent by the test server, and it blocked nothing the site needs.
- [x] axe: **0 violations** on 19 pages at 1440 and 375 px, and in Easy read at 720 and 375 px.
- [~] Keyboard: skip link, menu, gallery and lightbox passed, and form errors move the focus. Not every page was walked by hand.
- [x] Reduced motion: the axe and overflow checks ran with it on.
- [~] 200% zoom: no sideways scrolling at 720 px (the same as 1440 at 200%), in Easy read. Text-only zoom was not tested.
- [ ] Safari on iPhone, Firefox and Samsung Internet.
- [~] 93 image files checked, none with EXIF, XMP or IPTC data. No child is named, and readable names on clothing are covered. **Consent is for the school to confirm.**

## Performance

| Page | Performance, range seen | Main content |
|---|---|---|
| Home | 84 to 95 (final median 93) | 2.3 to 2.8 s |
| News, Gallery | 88 to 99 | 0.9 to 2.3 s |
| Learning, About | 87 to 96 | 1.7 to 1.8 s |
| Therapy & Support | 85 to 92 | 1.7 to 2.0 s |
| Admissions, Support Us, Contact | 76 to 93 | 1.7 to 2.2 s |

Accessibility, Best Practices and SEO scored **100** on all nine pages measured, with the design now in place.

The range is wide because the test PC was over 90% busy with other programs, and Lighthouse then slows it down four times more. **Pages other than Home have not been shown to score 90+ every time.** JavaScript takes about 10 ms, and the home page weighs under 400 KB. Measure every page again with PageSpeed Insights on the live server, and treat that as the result.

We tried skipping layout for sections below the screen. It gave little and made "Apply now" land in the wrong place, so it was removed.

All CSS is placed inside each page (about 5 KB more per page, compressed) to save a request and a second layout.

## After upload

1. Run PageSpeed Insights on every page (target 90+).
2. Open `/about-us/`, `/departments/`, `/our-products/`, `/news-updates/` and `/contact-us/`. Each should redirect.
3. Check securityheaders.com.
4. Make sure `/.env`, `/forms/.user.ini` and `/data/site.json` cannot be opened.
5. Send every form with a real email address, and check both inboxes.
6. Run Google's Rich Results Test and Facebook's Sharing Debugger.
7. On a real Android phone and an iPhone: call, WhatsApp, map, menu and the application form with a photo upload.
8. Submit `sitemap.xml` in Google Search Console, and ask Google to re-read the home page.
