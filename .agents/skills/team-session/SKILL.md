---
name: team-session
description: >-
  Manages AhvazSite collaborative editing sessions for Amin (امین), Amin Portable (امین پرتابل), and Peyman (پیمان):
  checks live WordPress lock status, syncs GitHub (`git pull`), activates the live editing badge,
  logs per-run activities with Jalali Persian dates, deploys theme edits via FTPS, and finalizes sessions
  by deploying, committing/pushing to GitHub with a direct commit link, and releasing the lock.
  Trigger whenever the user says they want to start working ("شروع کن", "می‌خوام کار کنم",
  "امین/امین پرتابل/پیمان شروع"), deploy live, or finish ("کارم تموم شد", "فاینال کن", "بفرست گیت‌هاب").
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
4. Confirm to the user in Persian that their session is active, latest GitHub changes are synced, and FTPS is connected.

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
