# IESL WA — Complete Admin Panel Guide

**Website:** https://ieslwa.org
**Audience:** IESL WA committee members, staff, and the site owner who manage the website.
**Last updated:** 2026-06-07

This is a full, plain-language manual for running the IESL WA website. It explains **how to log in**, what **every menu** does, and **step-by-step instructions** for the everyday tasks. No technical knowledge is required — if you can use email and fill in a web form, you can manage this site.

> 📑 **How to use this guide:** Read **Sections 1–3** once (login, dashboard, the rules). After that, jump straight to the section for whatever you want to do using the table of contents below.

---

## Table of contents

1. [Logging in](#1-logging-in)
2. [The dashboard](#2-the-dashboard)
3. [Golden rules (read once)](#3-golden-rules-read-once)
4. [Uploading images](#4-uploading-images)
5. [Home page content](#5-home-page-content)
   - 5.1 Carousel · 5.2 Announcements · 5.3 Sponsors
6. [Membership](#6-membership)
   - 6.1 Applications · 6.2 Members · 6.3 Membership Types
7. [Events & Programs](#7-events--programs)
8. [News](#8-news)
9. [Newsletters](#9-newsletters)
10. [Gallery (photos & videos)](#10-gallery-photos--videos)
11. [About page content](#11-about-page-content)
    - Committee · Sub-Committees · History · Stats · Values · Activities · Documents
12. [Pages (CMS) & Menus](#12-pages-cms--menus)
13. [FAQs](#13-faqs)
14. [Contact messages & email](#14-contact-messages--email)
15. [Email subscribers & templates](#15-email-subscribers--templates)
16. [Chatbot (AI assistant)](#16-chatbot-ai-assistant)
17. [Issues / support tickets](#17-issues--support-tickets)
18. [Site settings](#18-site-settings)
19. [Your profile & password](#19-your-profile--password)
20. [Super Admin only](#20-super-admin-only)
    - Analytics · Manage Admin Users · SMTP / Email settings · SEO · Security
21. [Quick task reference](#21-quick-task-reference)
22. [Troubleshooting](#22-troubleshooting)
23. [Glossary](#23-glossary)
24. [Who to contact](#24-who-to-contact)

---

## 1. Logging in

There are **two types of account**. Both use the *same admin panel* once inside — the Super Admin just sees a few extra menus and a red banner.

| Account type | Login page | Who | Can do |
|---|---|---|---|
| **Admin / Staff** | https://ieslwa.org/login | Committee content managers | Manage all content (events, news, members, gallery, etc.) |
| **Super Admin** | https://ieslwa.org/super-admin/login | Site owner / webmaster | Everything an admin can **plus** manage admin accounts, email (SMTP) settings, SEO, security, and analytics |

**To log in:**
1. Open the login page for your account type (links above).
2. Enter your **email** and **password**.
3. Click **Log In**.

**Forgot your password?** Use the **Forgot Password** link on the admin login page, or ask the Super Admin to reset it. (The Super Admin can reset it from **Manage Users** — see Section 20.)

> 🔒 **First login:** change the password the developer gave you to one only you know — see [Section 19](#19-your-profile--password).

---

## 2. The dashboard

![The admin dashboard — stat cards, quick actions and the main menu](/knowledge/dashboard.png)

After logging in you land on the **Dashboard**. It shows quick statistics (members, events, pending applications, unread messages) and shortcut buttons.

- The **left sidebar** is your main menu. It is grouped into sections: **Overview, Home, About, Events & Programs, Newsletter, Gallery, Sponsors, Contact, System**.
- The **top-right** has a **View Site** button (opens the live public website in a new tab) and your profile menu (**View Profile**, **Sign Out**).
- On a phone, tap the **menu (☰) icon** to open the sidebar.

---

## 3. Golden rules (read once)

These habits prevent almost every problem:

1. **Draft vs Published.** Most content (Events, News, Announcements) has a **Status**. The public sees **nothing** until you set it to **Published**. Use **Draft** while you are still working.
2. **Always click Save / Update.** Nothing is saved until you click the button at the bottom of the form. Closing the tab loses unsaved changes.
3. **Active / Inactive toggle.** Many items (sponsors, slides, gallery albums, sub-committees) have an **Active** switch. Untick it to **hide** an item *without deleting* it. This is safer than deleting.
4. **Images: landscape is best.** The site shows the **full image without cropping**, so use wide (landscape), high-resolution photos. Very tall posters will appear smaller.
5. **Preview after publishing.** Use the **View Site** button to open the live page and confirm it looks right.
6. **Deleting is permanent.** There is no "undo" for delete. When in doubt, set it **Inactive / Draft** instead.

---

## 4. Uploading images

Image boxes across the panel (Events, News, Carousel, Committee photo, Sponsors, etc.) work **three ways** — use whichever you like:

- **Drag & drop** a file from your computer onto the dashed box.
- **Click the box** to open your file browser.
- Click the **Choose Image / Change Image** button.

After you pick a file you'll see a **preview** and the file name. Click **Remove** to undo before saving. **The image is only stored when you click Save / Update.**

> Accepted: JPG, PNG (and the formats listed on each form). Large files are allowed, but smaller optimized images load faster for visitors. The preview shows the *whole* image so you can confirm you picked the right one.

---

## 5. Home page content

### 5.1 Carousel — the big rotating banners

![Carousel management — add, reorder and edit the hero slides](/knowledge/carousel.png)
**Menu:** Home → **Carousel**
The large sliding banners at the top of the home page.
- **Add / Edit a slide:** upload a **wide** background image, then add a title, subtitle, and (optional) button text + link.
- **Order:** lower numbers appear first.
- **Active:** untick to hide a slide without deleting it.
- *Best size:* very wide, e.g. **1920 × 800 px**. Keep important text/faces near the centre.

### 5.2 Announcements
**Menu:** Home → **Announcements**
Short notices shown on the home page / announcement bar.
- Set a **title** and **content** (basic formatting supported).
- **Status = Published** shows it; **Draft** hides it. There is also a quick **toggle** on the list.
- Optional **link** lets readers click through for more.

### 5.3 Sponsors
**Menu:** Sponsors
Logos shown in the sponsors strip.
- Upload a **logo**, add the sponsor's **website link**, set **order** and **active** state.
- Use the **toggle** on the list to quickly show/hide a sponsor.
- A **settings** option controls the sponsors-section heading/behaviour on the public site.

---

## 6. Membership

![Members management — applications and member records in one place](/knowledge/members.png)

### 6.1 Applications (people who applied online)
**Menu:** Applications
This lists everyone who used the public **Apply** form.
- Click the **View** (eye) icon to see full details and the uploaded **CV**.
- **Approve** → turns the application into a member and assigns a membership number; the applicant is emailed.
- **Reject** → records the decision and emails the applicant.
- **Cancel** → cancels a pending application.

> When someone submits the public form, they automatically get a **confirmation email**, and the configured recipient (President/Secretary) gets a **notification email**. Set that recipient in **Settings → Contact** (field: *Membership notification email*).

### 6.2 Members (current member records)
**Menu:** Members
- View, edit, and change the **status** of members.
- **Approve / Reject / Confirm cancellation** actions are available on a member record.

### 6.3 Membership Types
**Menu:** Membership Types
The categories of membership (e.g. Fellow, Member, Associate) with their **fees and descriptions**. You can **edit** existing types (wording, fee) but not add/remove them here — the standard categories are fixed.

---

## 7. Events & Programs

![Events & Programs list](/knowledge/events.png)

![Creating a new event — the event form with image upload and OCR auto-fill](/knowledge/events-create.png)
**Menu:** Events & Programs → **Events**

**Create an event:**
1. Click **Create Event**.
2. Fill in **title, description, type, category, date/time, venue**.
3. Upload an **event image** (drag-and-drop supported). Images are shown **in full** (no cropping) — use a clear poster/photo.
4. *(Optional)* **Auto-fill description:** upload a flyer/scan/PDF in the *Auto-fill* box — the text is read **inside your browser** and dropped into the description. **Review it before saving.**
5. Tick **Feature this event** to also show it on the home page.
6. Set **Status = Published** to make it public.
7. Click **Save**.

**Categories:** use **Add New** beside the Category dropdown to create one on the fly.

---

## 8. News

![News management — write and publish articles](/knowledge/news.png)
**Menu:** Events & Programs → **News**
Articles and updates.
- Fill in **title, content, category, featured image**, and **Status** (Draft / Published).
- Same image upload and **OCR auto-fill** tools as Events.
- Only **Published** news appears on the public site.

---

## 9. Newsletters

![Newsletters — upload PDF editions for members to read](/knowledge/newsletters.png)
**Menu:** Newsletter → **Newsletters**
The PDF newsletters on the public Newsletters page.
- **Add:** upload the **PDF**, give it a **title**, **year**, and (optional) month.
- Visitors can **read it in the browser** and **download** it.
- Edit or delete existing newsletters from the list.

---

## 10. Gallery (photos & videos)

![Photo Gallery — organise albums and images](/knowledge/gallery.png)
**Menu:** Gallery

**Photo albums:**
1. **Create an album** (title + cover image).
2. Open the album and **upload multiple photos at once** (drag-and-drop or multi-select).
3. Untick **Active** to hide an album or photo without deleting it.
4. Delete individual photos from inside the album.

**Videos:**
- Add **YouTube links** to embed videos on the public gallery.
- Use the **toggle** to show/hide a video, or delete it.

---

## 11. About page content

The public **About** and **Our Committees** pages are built from editable blocks. Find these under the **About** group in the sidebar.

### Committee
**Menu:** About → **Committee** — drives the **Our Committees** page.
- **Committee Members:** add each person with **name, role, category** (Executive / Council / Staff), **photo**, and contact links. Members can be re-ordered by drag-and-drop.
- **Page Headings card (collapsed at the top):** click the **"Page Headings"** bar to expand it. There you can edit **every heading/subtitle** on the public page **and** replace the large **Committee Team Photo** (drag-and-drop). Click **Save Headings** to apply.

> If you can't find the team-photo upload, the **Page Headings** card is collapsed by default — click it to expand.

### Sub-Committees
**Menu:** About → **Sub-Committees**
Manage the working-group list — add, edit, delete, and **toggle** visibility.

### History
**Menu:** About → **History**
Timeline entries for the chapter's history (**year + description + optional image**). Use the **toggle** to show/hide an entry.

### Stats, Values, Activities, Documents
**Menu:** About → **About Page**
The About page sections, each with add / edit / delete / show-hide:
- **Stats** — e.g. "200+ Members".
- **Values** — the chapter's core values.
- **Activities** — what the chapter does.
- **Documents** — downloadable files listed on the About page.

---

## 12. Pages (CMS) & Menus

### Pages
**Menu:** System → **Pages**
Free-form content pages (e.g. policies, info pages). Edit **title, slug (the URL), and body content**.

### Menus (navigation builder)
**Menu:** System → **Menus**
Controls the website's navigation menus.
- Add links, **reorder** by drag-and-drop, and **nest** items into dropdowns.
- Use the per-item **toggle** to show/hide a menu link.
- Items can point to a Page, an external URL, or a built-in section.

---

## 13. FAQs
**Menu:** System → **FAQs**
Question-and-answer entries shown on the public FAQ page. Add, edit, reorder, and delete Q&A pairs.

---

## 14. Contact messages & email
**Menu:** Contact

Every message from the public **Contact Us** form is **stored here** (in addition to being emailed) — you never lose a message even if email fails.

- **Submissions:** read messages, **mark as read**, **reply** (sends an email reply to the sender), **export** to a file, or delete.
- **Contact info:** manage the address / phone / email entries shown on the public Contact page.

**What happens when a visitor submits the form:**
1. The message is **saved** under **Contact**.
2. A copy is **emailed** to the chapter inbox (currently **info@ieslwa.org**).
3. The visitor receives an automatic **acknowledgement** email.

**Change the recipient address:** **Settings → Contact → Email** field → Save.

**Email sending (Super Admin):** see [Section 20](#20-super-admin-only). The site sends mail through the server's mail system (**Sendmail**), which needs no password. The "From" address is `no-reply@ieslwa.org`; replies go to the visitor's own address.

---

## 15. Email subscribers & templates
**Menu:** System → **Email Subscribers** / **Email Templates**
- **Subscribers:** the list of people who signed up for updates. You can **export** the list.
- **Templates:** reusable email layouts. Each template has a **Send test** button so you can preview how it looks in an inbox.

---

## 16. Chatbot (AI assistant)
**Menu:** System → **Chatbot**
Configure the website's AI assistant.
- **Settings:** edit the **system prompt** — the instructions that tell the bot how to answer (tone, what it should and shouldn't say). Keep it on-topic and have it point people to `info@ieslwa.org` when unsure.
- **History:** review past chatbot conversations.

---

## 17. Issues / support tickets
**Menu:** System → **Issues**
An internal tracker for problems or requests.
- Create an issue, **assign** it to someone, then **resolve** or **close** it.
- Useful for logging website fixes and committee follow-ups.

---

## 18. Site settings

![Site settings — global contact details, social links and branding](/knowledge/settings.png)
**Menu:** System → **Settings**

Global information used across the whole website:
- **General:** site name, logo, default contact email. *(The logo here is also used on the loading screen.)*
- **Contact:** address, phone, contact email, social links, map, and the **membership notification email**.

> Search-engine settings (SEO) are managed separately by the Super Admin — see [Section 20](#20-super-admin-only).

---

## 19. Your profile & password
**Menu:** profile menu (top-right) → **View Profile**, or **System → Profile**

- Update your **name** and **email**.
- **Change your password** here. Do this on first login and roughly every 90 days.

---

## 20. Super Admin only

These menus appear **only** when logged in as **Super Admin** (https://ieslwa.org/super-admin/login). A **red banner** indicates elevated access.

### Analytics dashboard
**Super Admin → Dashboard**
A higher-level overview with site analytics and key numbers.

### Manage Admin Users
**Super Admin → Users**
- **Create, edit, and deactivate** admin/staff accounts and assign **roles** (Admin / Secretary / etc.).
- Use **Toggle status** to enable/disable an account without deleting it.
- This is also where you **reset another admin's password**.

> ✅ **Review admin accounts quarterly** and remove anyone who no longer needs access.

### SMTP / Email settings
**Super Admin → Settings (SMTP)**
- The site sends mail via the server's **Sendmail** (no password needed) by default.
- **Send a test email** to confirm delivery.
- Optionally switch to an external SMTP provider (host, port, username, password) if ever needed.

### SEO settings
**Super Admin → SEO & Discoverability**
Controls search-engine and AI-crawler metadata: page title, description, keywords, social-preview image, and geo (Perth WA) info. Sensible defaults are already set — edit only if you know what you're changing. Empty fields are simply omitted (nothing fake is published).

### Security
**Menu:** Security & Access → **Security** (available to admins with the right role)
- **Login activity:** review recent logins.
- **IP restrictions:** allow/block specific IP addresses.
- **reCAPTCHA:** update the Google reCAPTCHA keys/settings that protect public forms from spam.

---

## 21. Quick task reference

| I want to… | Go to | Then |
|---|---|---|
| Add a home-page banner | Carousel → Add | Upload wide image, set order, **Active** |
| Add a notice to the home page | Announcements → Add | Title + content, **Status = Published** |
| Publish an event | Events → Create | Fill form, upload image, **Status = Published**, Save |
| Put an event on the home page | Events → Edit | Tick **Feature this event** |
| Auto-fill an event from a flyer | Events → Create | Drop the flyer in the **Auto-fill** box, review, Save |
| Publish a news article | News → Create | Fill form, **Status = Published**, Save |
| Add a newsletter PDF | Newsletters → Add | Upload PDF, set year, Save |
| Add gallery photos | Gallery → open album | Drag/drop multiple photos, Save |
| Add a YouTube video to gallery | Gallery → Videos | Paste YouTube link, Save |
| Replace the committee group photo | Committee → expand **Page Headings** | Drag image into Team Photo box → **Save Headings** |
| Approve a membership application | Applications → **View** | **Approve** |
| Reply to a contact message | Contact → open message | **Reply** |
| Change where contact emails go | Settings → Contact | Update **Email**, Save |
| Add / edit a navigation link | Menus | Add item, drag to reorder |
| Add a new admin user *(Super Admin)* | Super Admin → Users → Add | Set email, role, Save |
| Send a test email *(Super Admin)* | Super Admin → SMTP Settings | **Send test email** |
| Hide something without deleting | the item's Edit page | Untick **Active** / set **Draft** |
| Change my password | Profile (top-right) | Update password, Save |

---

## 22. Troubleshooting

| Symptom | Likely cause / fix |
|---|---|
| My change isn't on the live site | You forgot to **Save**, or **Status** is still **Draft**. Re-check and publish. |
| An image looks too small | The full image is shown without cropping — use a **wider / higher-resolution** file. |
| "Page Headings" upload is missing | Click the **Page Headings** bar to expand the collapsed card. |
| Contact emails not arriving | Check **Settings → Contact → Email** is correct, then **Super Admin → SMTP Settings → Send test email**. Messages are always saved under **Contact** regardless. |
| A public form gets a lot of spam | **Security → reCAPTCHA** — confirm the keys are set. |
| A page shows an error after I edited it | Re-open the form and check required fields; if it persists, contact the webmaster. |
| I can't see Manage Users / SMTP / SEO menus | Those are **Super Admin only**. Log in at `/super-admin/login`. |
| The loading screen flashes briefly | Normal — it shows the IESL logo while the page loads, then disappears. |
| I deleted something by mistake | Delete is permanent; the webmaster may restore from a server backup. Prefer **Inactive / Draft** instead of delete. |

---

## 23. Glossary

- **Admin panel** — the private management area behind `/admin` or `/super-admin`.
- **Draft / Published** — Draft = hidden from the public; Published = visible.
- **Active / Inactive** — a show/hide switch that keeps the item but hides it from visitors.
- **Carousel** — the rotating image banners at the top of the home page.
- **Featured** — content flagged to also appear on the home page.
- **CMS (Pages)** — free-form content pages you can create and edit.
- **OCR / Auto-fill** — reading text out of an uploaded flyer/scan to fill a form automatically.
- **SMTP / Sendmail** — the system that sends the website's emails.
- **SEO** — settings that control how the site appears in Google and to AI assistants.
- **reCAPTCHA** — Google's anti-spam check on public forms.
- **Super Admin** — the top-level account that can manage other admins and system settings.

---

## 24. Who to contact

For anything this guide doesn't cover, or for account/password help, contact the **site webmaster / Super Admin**. Keep this guide handy for new committee members — it is written so anyone can pick up site management quickly.

> 🔑 **Login credentials, hosting, domain, and database details** are kept in a separate confidential document: `docs/credentials-handover.md`. That document is for the site owner/webmaster only — do not circulate it.

*End of guide.*
