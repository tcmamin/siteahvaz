---
name: team-session
description: >-
  Manages AhvazSite collaborative editing sessions for Amin (امین), Amin Portable (امین پرتابل), and Peyman (پیمان):
  checks live WordPress lock status, syncs GitHub (`git pull`), activates the live editing badge,
  deploys theme edits via FTPS, and finalizes sessions by deploying, committing/pushing to GitHub,
  and releasing the lock. Trigger whenever the user says they want to start working ("شروع کن",
  "می‌خوام کار کنم", "امین/پیمان شروع"), deploy live, or finish ("کارم تموم شد", "فاینال کن",
  "بفرست گیت‌هاب").
---

# AhvazSite Team Session Workflow (امین / پیمان)

This workspace uses `scripts/team-session.ps1` + the WordPress REST lock endpoint (`https://siteahvaz.ir/wp-json/ahvazsite/v1/team-lock`) + local `.env` (gitignored) so Amin and Peyman never overwrite each other's changes.

## 1. Starting a Session ("شروع کن" / "امین می‌خوام کار کنم" / "امین پرتابل شروع" / "پیمان می‌خوام کار کنم")
1. Determine who is working (`امین`, `امین پرتابل`, or `پیمان`). If the user didn't say and you want to confirm, check `TEAM_EDITOR` in `.env` or ask briefly.
2. Run:
   ```powershell
   powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action start -Editor "امین" -Note "توضیح کوتاه کار"
   ```
3. What this does automatically:
   - Checks `https://siteahvaz.ir/wp-json/ahvazsite/v1/team-lock`. If the other teammate is currently active, it exits with code `2` and reports who is editing — **do NOT force-unlock unless the user explicitly asks to override (`-Force`)**.
   - Runs `git pull --rebase origin main` to fetch the latest code from GitHub.
   - Verifies FTPS connectivity to `siteahvaz.ir`.
   - Turns ON the live WordPress Admin badge (`🟡 در حال ویرایش توسط امین/پیمان`).
4. Confirm to the user in Persian that their session is active, latest GitHub changes are synced, and FTPS is connected.

## 2. Live Preview / Deploy During Editing
Whenever theme files (`wordpress-theme/ahvazsite/*`) or Tailwind classes are changed and should be previewed live on `https://siteahvaz.ir/`:
```powershell
powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action deploy
```
This builds `ahvazsite.css` and uploads only changed theme files via FTPS.

## 3. Finishing a Session ("کارم تموم شد" / "فاینال کن" / "بفرست گیت‌هاب")
1. Summarize the changes made in this session into a concise Persian commit message.
2. Run:
   ```powershell
   powershell -ExecutionPolicy Bypass -File scripts\team-session.ps1 -Action finish -Editor "امین" -Message "خلاصه تغییرات این جلسه"
   ```
3. What this does automatically:
   - Builds final Tailwind CSS and uploads any remaining modified theme files to `siteahvaz.ir` via FTPS.
   - Runs `git add .`, `git commit -m "[امین] ..."`, and `git push origin main`.
   - Calls the WordPress REST endpoint to turn OFF the live editing badge (back to `🟢 آزاد`) and log the completed session in WordPress Admin history.
4. Confirm to the user in Persian that the site is updated, changes are pushed to GitHub (`tcmamin/siteahvaz`), and the editing status is now free for their teammate.

## Security Rules
- NEVER commit `.env` or print raw `FTP_PASSWORD` / `TEAM_SYNC_KEY` into any tracked file.
