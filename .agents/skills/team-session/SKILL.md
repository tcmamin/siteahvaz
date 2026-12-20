---
name: team-session
description: >-
  Manages AhvazSite collaborative editing sessions and the rolling 7-day roadmap for Amin (امین), Amin Portable (امین پرتابل), and Peyman (پیمان):
  checks live WordPress lock status, syncs GitHub (`git pull`), activates the live editing badge,
  auto-loads Today's Roadmap tasks from WordPress (`رودمپ اهواز سایت`), completes roadmap days while auto-appending a smarter Day +7,
  logs per-run activities with Jalali Persian dates, deploys theme edits via FTPS, and finalizes sessions
  by deploying, committing/pushing to GitHub with a direct commit link, and releasing the lock.
  Trigger whenever the user says they want to start working ("شروع کن", "وصل شو", "کارای امروز اهواز سایت رو انجام بده", "می‌خوام کار کنم",
  "امین/امین پرتابل/پیمان شروع"), view/run roadmap tasks, deploy live, or finish ("کارم تموم شد", "فاینال کن", "بفرست گیت‌هاب").
---

# AhvazSite Team Session Workflow (امین / امین پرتابل / پیمان)

This workspace uses `scripts/team-session.ps1` + the WordPress REST lock & run-log endpoint (`https://siteahvaz.ir/wp-json/ahvazsite/v1/team-lock`) + local `.env` (gitignored) so all teammates never overwrite each other's changes and every run is logged in WordPress Admin (**اهواز سایت ← لاگ تیم و گیت‌هاب**) with Persian Jalali date/time, detailed list of changes, modified files, and a direct GitHub commit link.

## 1. Starting a Session ("شروع کن" / "امین می‌خوام کار کنم" / "امین پرتابل شروع" / "پیمان می‌خوام کار کنم")
1. Determine who is working (`امین`, `امین پرتابل`, or `پیمان`). Default is `TEAM_EDITOR` from `.env`.
2. Run (omitting `-Editor` reads UTF-8 `TEAM_EDITOR` cleanly from `.env`):
   ```powershell
   powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action start
   ```
3. What this does automatically:
   - Checks `https://siteahvaz.ir/wp-json/ahvazsite/v1/team-lock`. If another teammate is currently active, it exits with code `2` and reports who is editing — **do NOT force-unlock unless the user explicitly asks to override (`-Force`)**.
   - Runs `git pull --rebase origin main` to fetch the latest code from GitHub.
   - Verifies FTPS connectivity to `siteahvaz.ir`.
   - Turns ON the live WordPress Admin badge (`🟡 در حال ویرایش توسط ...`) and records the run start time.
   - Automatically fetches **Today's Roadmap Day** (`TODAY_ROADMAP`) from `https://siteahvaz.ir/wp-json/ahvazsite/v1/roadmap` and prints its `DayId`, Persian Jalali date, title, task checklist, and ready-to-run Antigravity prompt.
4. **Immediate Roadmap Action**:
   - If the user asked for today's tasks (`"کارای امروز اهواز سایت رو انجام بده"`) OR started a session without naming a different task (e.g., `"وصل شو"`, `"شروع کن"`, `"پیمان شروع"`), immediately show Today's Roadmap Day summary and begin executing its checklist right away!
   - If the user gave a specific different task, confirm the session is active, briefly note Today's Roadmap title in one line, and execute the user's specific request.

## 1.5 Rolling 7-Day Roadmap («رودمپ اهواز سایت»)
- Inspect the full 7-day rolling roadmap at any time:
  ```powershell
  powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action roadmap
  ```
- **Completing Today's Roadmap Day & Evolving Day +7**:
  1. After all tasks for Today's Roadmap Day are implemented, deployed live, and verified in the browser, design a **brand-new, upgraded Day +7** tailored to what is currently live on `siteahvaz.ir` (higher-leverage SEO, CRO, technical performance, local Ahvaz authority, or UX polish — never a stale duplicate).
  2. Save a UTF-8 JSON file (in scratch/temp, outside the tracked repo) with schema:
     ```json
     {
       "title": "عنوان جدید و سطح بالاتر برای روز هفتم",
       "category": "سئو و محتوا",
       "impact": "خیلی بالا · توضیح کوتاه",
       "tasks": ["تسک ۱", "تسک ۲", "تسک ۳"],
       "prompt": "وصل شو و کارای امروز رودمپ اهواز سایت رو انجام بده: ..."
     }
     ```
  3. **Visual Proof Screenshots (Mandatory for every completed roadmap day)**:
     - Save 1–4 crisp live verification screenshots (Desktop/Mobile UI changes, new articles/sections, Search Console, or PageSpeed results) and list them in a UTF-8 JSON file (`screenshots.json` in scratch/temp):
       ```json
       [
         { "path": "C:/.../shot1.png", "caption": "توضیح کوتاه فارسی تغییر انجام‌شده" },
         { "path": "C:/.../shot2.png", "caption": "نمای موبایل / تایید سرچ کنسول" }
       ]
       ```
     - Pass `-ScreenshotsJsonFile screenshots.json` to `roadmap-complete` (or use `-Action roadmap-attach-screenshots -DayId <id> -ScreenshotsJsonFile screenshots.json` to attach to an already-completed day). Images are uploaded into `wp-content/uploads/ahvazsite-roadmap/YYYY-MM/` and rendered as an interactive lightbox gallery under each completed day in **پیشخوان ← اهواز سایت ← رودمپ اهواز سایت**.
  4. Complete the day and append the new Day +7 (keeping the rolling queue at 7 upcoming days):
     ```powershell
     powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action roadmap-complete -DayId <id> -MessageFile summary.txt -NextDayJsonFile next-day.json -ScreenshotsJsonFile screenshots.json
     ```
  5. If priorities on the site have evolved and an upcoming day can be made sharper, upgrade it with:
     ```powershell
     powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action roadmap-update -DayId <id> -NextDayJsonFile updated-day.json
     ```
- **Google Search Console Sitemap & Stability Routine**:
  - Refresh a specific sitemap (`post-sitemap.xml`, `page-sitemap.xml`, or `portfolio-sitemap.xml`) in Google Search Console (**Indexing → Sitemaps**, non-CAPTCHA only — never click CAPTCHA-gated Request Indexing) **only when a new URL is published or a sitemap structure changes** (do not spam daily sitemap re-submissions on polish/audit days).
  - Keep homepage (`/`), `<title>`, `<h1>`, and existing URL slugs stable so Google can settle rankings smoothly without resetting domain re-evaluation.
- **Anti-Cannibalization Pre-Check (Mandatory Before Any New Article, Landing Page, or Roadmap Day +7)**:
  - Before writing a new article, building a new landing page, or appending a content-focused Day +7 to the roadmap, ALWAYS query live WP pages and posts (`/wp-json/wp/v2/pages` + `/wp-json/wp/v2/posts`) and verify the proposed primary keyword + search intent does NOT duplicate or compete with any existing URL.
  - Enforce **1 Search Intent = 1 Primary URL**: never have both a landing page and a blog article competing for the same keyword (e.g., `طراحی سایت دندانپزشکی در اهواز` or `طراحی سایت فروشگاهی در اهواز`). Supporting articles must target distinct long-tail/informational queries (e.g., Google Business Profile / checklists / mistakes / technical guides) and link cleanly to the primary pillar URL.

## 2. Live Preview / Deploy & Activity Logging During Editing
- Whenever theme files (`wordpress-theme/ahvazsite/*`) or Tailwind classes are changed and should be previewed live on `https://siteahvaz.ir/`:
  ```powershell
  powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action deploy
  ```
  (Pass `-SkipBuild` if only PHP/non-Tailwind files changed.) This uploads changed theme files via FTPS and automatically records a timestamped activity entry in the current run.
- Whenever a non-Git WordPress action is completed during the run (for example: publishing a post/page, uploading media, or updating WordPress options), record it in the live session log:
  ```powershell
  powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action log -Note "توضیح کوتاه کار انجام‌شده"
  ```

## 3. Finishing a Session ("کارم تموم شد" / "فاینال کن" / "بفرست گیت‌هاب")
1. Prepare:
   - A concise Persian summary (`-Message` or UTF-8 `-MessageFile`)
   - A bullet-point list of every task done in this run (`-Changes` or UTF-8 `-ChangesFile`, one item per line — recommended on Windows to preserve UTF-8 Persian cleanly).
2. Run:
   ```powershell
   powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action finish -MessageFile summary.txt -ChangesFile changes.txt
   ```
   (Use `-SkipBuild` if no CSS/Tailwind changes were made in this session.)
3. What this does automatically:
   - Builds final Tailwind CSS (unless `-SkipBuild`) and uploads any remaining modified theme files to `siteahvaz.ir` via FTPS.
   - Runs `git add .`, `git commit` (with Persian summary + bullet list), and `git push origin main`.
   - Captures the exact GitHub commit SHA & direct link (`https://github.com/tcmamin/siteahvaz/commit/<sha>`) plus the full list of modified files.
   - Releases the WordPress live editing lock (back to `🟢 آزاد`) and logs the full run record in **پیشخوان ← اهواز سایت ← لاگ تیم و گیت‌هاب** with Persian Jalali date, start-to-end hours, duration, changes list, modified files, and direct GitHub commit link.
4. Confirm to the user in Persian that the site is updated, changes are pushed to GitHub (include the direct commit link), the run log is saved in WordPress Admin with Persian Jalali date/time, and the editing status is now free.

## Security Rules
- NEVER commit `.env` or print raw `FTP_PASSWORD` / `TEAM_SYNC_KEY` into any tracked file.
