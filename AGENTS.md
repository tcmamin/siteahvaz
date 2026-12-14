# AhvazSite Team Collaboration Rules (امین، امین پرتابل و پیمان)

- This project is shared between **امین**، **امین پرتابل** (لپ‌تاپ) and **پیمان** via `https://github.com/tcmamin/siteahvaz` and deployed live to `https://siteahvaz.ir/`.
- Whenever the user asks to **start working** ("شروع کن"، "شروع کار"، "وصل شو"، "کارای امروز اهواز سایت رو انجام بده"، "امین/امین پرتابل/پیمان می‌خوام کار کنم"), **deploy live**, or **finish & finalize** ("کارم تموم شد"، "فاینال کن"، "بفرست گیت‌هاب"), ALWAYS read and follow the workspace skill at `.agents/skills/team-session/SKILL.md` using `scripts/team-session.ps1`.
- **Automatic Daily Roadmap Execution («رودمپ اهواز سایت»)**:
  - Running `scripts/team-session.ps1 -Action start` automatically fetches **Today's Roadmap Day** from WordPress (`https://siteahvaz.ir/wp-json/ahvazsite/v1/roadmap`).
  - If the user says `"کارای امروز اهواز سایت رو انجام بده"` OR connects/starts a session without specifying a different custom task (e.g., `"وصل شو"`, `"شروع کن"`, `"پیمان شروع"`), immediately present Today's Roadmap Day and start executing its tasks end-to-end!
  - Once Today's Roadmap tasks are implemented and verified live on `https://siteahvaz.ir/`, ALWAYS complete the day via `scripts/team-session.ps1 -Action roadmap-complete` and pass a fresh, smarter, continuously-upgraded **Day +7** JSON (`-NextDayJsonFile`) so the rolling 7-day roadmap always stays at 7 upcoming days and continuously improves the website.
  - **Search Console Sitemap Routine**: Whenever a new article, landing page, or CPT page is published (or as part of the next daily run), include re-submitting the updated sitemap (`post-sitemap.xml`, `page-sitemap.xml`, or `sitemap_index.xml`) in Google Search Console's **Sitemaps** section (non-CAPTCHA only; never click CAPTCHA-gated Request Indexing).
- Never commit `.env` or hardcode FTPS passwords or `TEAM_SYNC_KEY` in any tracked file.
