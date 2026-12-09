# راهنمای همکاری تیمی پروژه اهواز سایت روی GitHub

این پروژه برای همکاری هم‌زمان دو نفر از طریق **Git + GitHub** و **آپلود خودکار قالب روی سرور (GitHub Actions)** آماده شده است.

---

## ۱. اتصال اولیه به GitHub (فقط یک‌بار توسط شما)

1. در GitHub یک ریپازیتوری جدید و **Private** بسازید (مثلاً `siteahvaz-theme`) و تیک `Add a README file` را **نزنید**.
2. در پوشه پروژه دستورات زیر را اجرا کنید (آدرس ریپازیتوری خودتان را جایگزین کنید):

```powershell
git remote add origin https://github.com/USERNAME/REPO_NAME.git
git push -u origin main
```

3. برای دعوت کردن دوستتان:
   - وارد ریپازیتوری در GitHub شوید ← **Settings** ← **Collaborators** ← **Add people** و نام کاربری یا ایمیل GitHub دوستتان را اضافه کنید.

---

## ۲. راه‌اندازی روی سیستم دوستتان (فقط یک‌بار)

دوستتان پس از قبول دعوت، این دستورات را اجرا می‌کند:

```powershell
git clone https://github.com/USERNAME/REPO_NAME.git
cd REPO_NAME
npm install
```

---

## ۳. روال کار روزانه (برای هر دو نفر)

### قبل از شروع کار (گرفتن آخرین تغییرات طرف مقابل)
```powershell
git pull --rebase origin main
```

### بعد از اتمام تغییرات (فرستادن به GitHub)
```powershell
git add .
git commit -m "توضیح کوتاه تغییرات"
git push origin main
```

> **نکته طلایی برای جلوگیری از تداخل (Conflict):** همیشه **قبل از شروع کار** `git pull --rebase origin main` بزنید و بهتر است هم‌زمان روی یک فایل مشترک کار نکنید.

---

## ۴. آپلود خودکار روی هاست `siteahvaz.ir` با هر Push (اختیاری ولی فوق‌العاده راحت)

فایل `.github/workflows/deploy-theme.yml` از قبل آماده شده است. برای فعال شدن آپلود خودکار، کافی است در GitHub وارد:
**Settings ← Secrets and variables ← Actions ← New repository secret**
شوید و این ۳ مقدار را اضافه کنید (هیچ رمزی داخل کد ذخیره نمی‌شود):

- `FTP_SERVER` : آدرس سرور FTP
- `FTP_USERNAME` : نام کاربری FTP
- `FTP_PASSWORD` : رمز عبور FTP

بعد از اضافه کردن این ۳ Secret، هر وقت شما یا دوستتان `git push` کنید، GitHub خودش CSS را بیلد می‌گیرد و فایل‌های تغییرکرده قالب را به‌صورت خودکار روی `siteahvaz.ir` آپلود می‌کند.
