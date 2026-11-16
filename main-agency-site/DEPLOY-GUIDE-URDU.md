# GrowmioTech v4: update ke steps (v2/v3 pehle se live hai)

1. 🧭 cPanel File Manager → `growmiotech.com` folder → `public/build` folder **delete** karein.
2. 🧭 ZIP ko `/home/learqzoo` mein (`growmiotech.com` folder ke **bahar**) upload karke Extract karein.
3. 🧭 `main-agency-site` folder kholen → **Select All** → **Move** → path `/home/learqzoo/growmiotech.com` → overwrite allow karein. Phir khali `main-agency-site` folder delete kar dein.
4. 🌐 Server Terminal par (is dafa **migration zaroori hai**, kyun ke meetings ka naya table banna hai):
```
cd /home/learqzoo/growmiotech.com
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```
5. 🧭 Test: Incognito mein `growmiotech.com/book-a-call` kholen, ek test meeting book karein, phir check karein:
   - Gmail par "New call booked" email aayi, invite ke sath
   - test wale email par confirmation aayi
   - `growmiotech.com/admin/meetings` mein meeting nazar aaye. Test meeting ko wahan se "Mark as done" kar dein.

### Optional: `.env` mein (🧭 File Manager ya 🌐 `nano .env`)
```
# Aap ka fixed Google Meet / Zoom link. Har confirmation mein khud chala jayega.
MEETING_LINK=https://meet.google.com/xxx-xxxx-xxx

# Har nayi booking/enquiry par WhatsApp alert, aap ke apne WaFlow gateway se
WAFLOW_GATEWAY_URL=https://gw.learningwithearning.org
WAFLOW_SESSION_ID=apna-session-id
WAFLOW_GATEWAY_TOKEN=apna-gateway-token
ADMIN_WHATSAPP=923097606706
```
Phir 🌐 `php artisan optimize:clear && php artisan optimize` chalayen.

- **Google Meet ka permanent link kaise banayen:** 🧭 calendar.google.com → koi bhi event banayen → "Add Google Meet video conferencing" → jo link mile woh copy kar lein.
- **Meeting ke din aur waqt badalne hon** to `config/booking.php` mein badal dein. Abhi Mon–Sat, 9am–7pm Pakistan time, 15 minute ki calls, aur har 30 minute baad naya slot hai.

---

## Backlinks: asal plan (poori list `BACKLINKS-KIT-URDU.md` mein hai)

Backlink ka matlab hai **doosri websites se aap ki website ka link**. Yeh aap apni site ke andar "add" nahi kar sakte. Google inhein is liye ahmiyat deta hai ke yeh doosri websites ki taraf se ek tarah ki "gawahi" hoti hai. Aap ke paas pehle se 10 se zyada live sites hain, aur yahi aap ka sab se bara faida hai:

1. **Apni sites ke footer mein credit link lagayen.** Code `deploy/backlink-credit-snippet.html` mein ready hai: *"Website by GrowmioTech"*.
   - Apni sites par aaj hi lagayen: learningwithearning.org, ustaad / verilead / waflow subdomains, onetechsmart.store.
   - Client sites (restromanage.com, zahaglobal.co, netopz.com, teamcabinets) par **owner se ijazat le kar** lagayen.
   - Link ka text hamesha brand ka naam ho ("GrowmioTech"). "best laravel developer" jaise keywords wala text Google spam samajhta hai.
2. **Directories:** Clutch, GoodFirms, DesignRush, Sortlist, aur LinkedIn company page. Har jagah growmiotech.com ka link dein.
3. **WaFlow Pro / Verilead ke pages** par "Made by GrowmioTech" link dein. Chrome Web Store listing par bhi website link daal dein.
4. **Har hafte 1 blog post.** Achha content waqt ke sath khud links kamata hai.

Ek hi domain ke saare subdomains (learningwithearning.org wale) Google aam tor par **ek** website ginta hai. Is liye mukhtalif domains (restromanage.com, zahaglobal.co, netopz.com, onetechsmart.store) se aane wale links zyada qeemti hain.

---

# (Pichla) v2 guide: deployment, launch aur client lane ka plan

> Har command ke sath likha hai ke woh **kahan** chalani hai:
> 🖥️ **Aap ka Windows PC** · 🌐 **Server (cPanel Terminal ya SSH)** · 🧭 **Browser / panel**

---

## 0. Upload se pehle

1. ⚠️ **Security:** server ki `.env` mein `APP_DEBUG=false` aur `APP_ENV=production` zaroor set karein (step 2 mein tareeqa hai).
2. ⚠️ **GitHub par leak hua key:** purani `ff` file ka `APP_KEY` GitHub repo par push ho chuka hai. Agar woh key kisi live app mein use ho rahi hai to us app par 🌐 `php artisan key:generate` chalayen, aur 🧭 GitHub par repo ko Private kar dein.
3. 🧭 **Backup:** cPanel → File Manager mein purana folder Compress karke download kar lein, aur phpMyAdmin se database Export kar lein.
4. 🧭 **Mailbox:** `hello@growmiotech.com` bana lein. Jab tak nahi banta, har enquiry **younisofficial2566@gmail.com** par bhi aati rahegi, is liye koi lead zaya nahi hogi.

### Purana agency.learningwithearning.org delete karne se pehle
`learningwithearning.org` aap ka main domain hai, aur `agency.` us ka sirf ek subdomain hai. Hosting delete karne se pehle mera mashwara hai ke 3–6 mahine ke liye ek **301 redirect** laga dein. Is ka koi kharcha nahi, aur purane links aur Google ki ranking growmiotech.com par shift ho jayegi:
- 🧭 cPanel → **Domains → Redirects** → Type: *Permanent (301)* → `agency.learningwithearning.org` → `https://growmiotech.com` → "Redirect with or without www" → Add.
- Is ke baad us subdomain ki files delete kar sakte hain. Redirect phir bhi kaam karta rahega.
- Agar seedha delete karna hai to woh bhi theek hai. growmiotech.com par koi asar nahi hoga, bas purane links 404 denge.

---

## 1. Files upload karna

Is version mein purana Vue/Pakistan code **nikal diya gaya hai**. Agar aap naya ZIP purane folder ke upar extract karenge to purani files wahan pari reh jayengi. Woh site ko kharab nahi karengi, lekin kachra ban jayengi. Is liye pehle purane folders delete karein.

**cPanel (Apache):**
1. 🖥️ ZIP ko apne PC par unzip karein.
2. 🧭 File Manager mein site ke folder (jahan `artisan` file hai) mein jayen aur yeh folders **delete** karein: `app`, `config`, `resources`, `routes`, `tests`, `public/build`, `public/images`, `public/videos`.
3. ❌ Yeh cheezen **delete na karein:** `.env`, `vendor/`, `storage/`.
4. 🧭 Naya ZIP upload karke Extract karein, aur overwrite allow kar dein.
5. 🧭 Agar `public/robots.txt` majood hai to use delete kar dein. robots.txt ab Laravel khud banata hai.

`composer.json` nahi badla, is liye server ka purana `vendor/` hi chalega. CSS/JS (`public/build`) ZIP mein ready hai, server par `npm` chalane ki zaroorat nahi.

**VPS (Nginx):** 🖥️ PowerShell se `scp growmiotech-site.zip user@SERVER_IP:/var/www/`. Phir 🌐 server par purane folders upar wali list ke mutabiq hata kar `unzip -o` karein, aur `sudo chown -R www-data:www-data storage bootstrap/cache` chala dein.

---

## 2. Server ki `.env`

🧭 File Manager mein `.env` kholen (ya 🌐 `nano .env`):

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://growmiotech.com
SITE_URL=https://growmiotech.com

MAIL_MAILER=smtp
MAIL_HOST=mail.growmiotech.com
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=hello@growmiotech.com
MAIL_PASSWORD=mailbox-ka-password
MAIL_FROM_ADDRESS=hello@growmiotech.com
MAIL_FROM_NAME="GrowmioTech"
```

Yeh values tab add karein jab cheezen ready hon. Jab tak khali hain, site safe fallback dikhati hai:
```
BOOKING_URL=https://calendly.com/aap-ka-link/15min
PRICE_FIXED_FROM_USD=        # sirf number
PRICE_HOURLY_USD=
PRICE_MONTHLY_USD=
GA4_ID=G-XXXXXXXXXX
GSC_VERIFICATION=xxxxxxxx
LINKEDIN_COMPANY_URL=https://www.linkedin.com/company/...
FOUNDER_LINKEDIN_URL=https://www.linkedin.com/in/...     # Younis ki LinkedIn profile
CLUTCH_URL=https://clutch.co/profile/...
```
LinkedIn aur Clutch ke links dete hi footer, About page aur Google schema mein khud aa jayenge. Yeh trust ke liye bohot faida mand hain.

---

## 3. Commands (🌐 server, site ke folder mein)

```
php artisan migrate --force
php artisan admin:create
php artisan optimize:clear
php artisan optimize
```

**`admin:create` ke bare mein:**
- Email poochega to sirf **Enter** dabayen. `younisofficial2566@gmail.com` khud aa jayega.
- Password poochega. **Dhyan dein:** jo password aap ne chat mein diya tha woh sirf 7 characters ka hai, jab ke system kam az kam 8 maangta hai. Woh chat mein likha bhi ja chuka hai, is liye **naya, lamba password** rakhein (12+ characters behtar hain).
- Password kisi bhi file ya code mein save nahi hota. Database mein hash ho kar jata hai, is liye ZIP mein bhi nahi hai.
- 🧭 Login karein: `https://growmiotech.com/admin`

cPanel mein Terminal na ho to 🧭 Cron Jobs mein ek dafa yeh command chala kar phir cron delete kar dein: `cd /home/USERNAME/SITE_FOLDER && php artisan migrate --force && php artisan optimize:clear && php artisan optimize`. (`admin:create` interactive hai, is ke liye Terminal ya SSH chahiye. Hosting support se Terminal enable karwa sakte hain.)

---

## 4. Test (🧭 browser)

1. `growmiotech.com` → nayi site khule. Header mein "Hire a developer" nazar aaye.
2. `/hire-laravel-developer`, `/services/laravel-maintenance-support`, `/work/onetechsmart`, `/about` (sirf Younis nazar aayen), aur dono naye blog posts kholen.
3. `/pakistan` → home par redirect ho. `/work/one-tech-mart` → `/work/onetechsmart` par.
4. `/sitemap.xml` mein 24 URLs hon. `/robots.txt` aur `/llms.txt` khulen.
5. **Contact form** apne doosre email se bhejen. Teen cheezen check karein: (a) admin panel mein message nazar aaye, (b) hello@ aur Gmail dono par email aaye, (c) bhejne wale ko confirmation email mile.
6. 🧭 Kisi page ka link apne aap ko LinkedIn ya WhatsApp par bhejen. Branded preview image nazar aani chahiye. (LinkedIn purana cache dikhaye to https://www.linkedin.com/post-inspector/ par link daal dein.)
7. 🧭 https://search.google.com/test/rich-results aur https://pagespeed.web.dev par test karein.

---

## 5. Launch ke baad ki checklist

1. 🧭 **Search Console:** https://search.google.com/search-console → Domain property `growmiotech.com` → Namecheap → Advanced DNS mein TXT record add karein → Verify.
2. 🧭 **Sitemap:** Sitemaps → `sitemap.xml` → Submit.
3. 🧭 **Indexing request** (URL Inspection → Request indexing), 2–3 din mein in pages ke liye: `/`, `/hire-laravel-developer`, `/services/white-label-laravel-development`, `/australia`, `/uae`, `/services/crm-whatsapp-automation`, `/work/waflow-hub`, aur paanchon blog posts.
4. 🧭 **GA4:** analytics.google.com → property → web stream → `G-...` ID `.env` mein daalein → 🌐 `php artisan optimize:clear && php artisan optimize`. Site khud "cta_click" event bhejti hai, is se pata chalega ke log kaun sa button daba rahe hain.
5. 🧭 **Directories** (Clutch, GoodFirms, DesignRush, Sortlist): har jagah **bilkul same** details daalein:
   - Name: `GrowmioTech` · Location: `Multan, Punjab, Pakistan` · Phone: `+92 309 7606706` · Email: `hello@growmiotech.com` · Website: `https://growmiotech.com`
   - Description: *"GrowmioTech is a small Laravel and custom web app development studio based in Multan, Pakistan, led by developer Muhammad Younis. We work with businesses and agencies in the UAE and Australia on custom web apps and SaaS, CRMs with WhatsApp automation, AI features, Laravel maintenance and white-label Laravel development."*
   - Portfolio mein sirf yeh 3 asal projects daalein: WaFlow Hub, OneTechSmart, Academy LMS.
6. **Reviews:** har khush client se Clutch ya Google review maangein. Website par testimonial sirf client ki ijazat ke sath, uske asal alfaaz mein, `config/testimonials.php` mein daalein.
7. 📸 **Sab se bara trust booster:** WaFlow Hub aur Academy LMS ke **asal screenshots** (naam aur number blur karke) mujhe bhejen. Is waqt in dono case studies par illustration lagi hui hai. Asal screen dekh kar client ka bharosa kai guna barh jata hai.

---

## 6. Agle 8 hafton ka blog plan

Pehle se 5 articles live hain: white-label, custom CRM UAE, offshore Australia, WaFlow build story, aur WhatsApp app vs API.

| Hafta | Title | Keyword |
|---|---|---|
| 1 | Laravel vs WordPress for business web apps: when each makes sense | laravel vs wordpress for business |
| 2 | What a white-label development agreement should include (checklist for agencies) | white label development agreement |
| 3 | How much does a custom CRM cost in the UAE? What drives the price | custom crm cost uae |
| 4 | Upgrading an old Laravel app: a practical step-by-step guide | laravel upgrade service |
| 5 | Adding AI to your business app without risking customer data | ai integration for business apps |
| 6 | Laravel maintenance checklist: what to check every month | laravel maintenance checklist |
| 7 | Building a SaaS MVP in Laravel: what to include in version one | laravel saas mvp |
| 8 | Pakistan–Australia time zones: how offshore collaboration actually works | offshore developers australia time zone |

Har post 800–1,200 alfaaz ki ho, asal tajurbe se likhi ho, aur kam az kam ek service page aur ek case study ko link kare. Post add karne ke liye `config/blog.php` mein ek entry banayen aur `resources/views/site/blog/posts/{slug}.blade.php` mein text daal dein.

---

## 7. Imandari se: "100% client" ke bare mein

Main aap se jhoot nahi bolunga. **Duniya ki koi website ya SEO 100% client ki guarantee nahi de sakti.** Jo bhi yeh guarantee de raha hai, woh sach nahi bol raha. Is site se jo ho sakta tha woh maine kar diya hai: international positioning, trust, asal proof, har page par clear CTA, fast speed, aur poora technical SEO. Client aane ke chances ab bohot behtar hain, lekin client **aap ki outreach se** aayenge, khaas tor par pehle 2–3 mahine.

**Google se traffic ka realistic timeline:**
- Indexing: 1–4 hafte
- Brand search ("GrowmioTech"): 2–6 hafte
- Long-tail ("whatsapp crm laravel", "white label laravel developer for agencies"): 2–4 mahine
- Competitive ("offshore laravel developers australia"): 6–12 mahine ya zyada

---

## 8. Client lane ka asal plan: 7 din, phir har hafta

| Din | Kaam |
|---|---|
| 1 | Younis ki LinkedIn profile neeche wale text se update karein, aur company page banayen. Dono links `.env` mein daalein. |
| 2 | 40 Australian web agencies ki list banayen: Clutch.co/au → Web Development, 2–20 logon wali agencies; LinkedIn par "web agency Sydney / Melbourne / Brisbane" search karein. Har agency ke founder ya technical director ka naam note karein. |
| 3 | Pehli 20 agencies ko connection request + message bhejen (template A). |
| 4 | 30 UAE businesses ko message bhejen (template B). Education, real estate, clinics aur training institutes, yani woh jin ki sales WhatsApp par chalti hai. |
| 5 | Baqi 20 agencies ko message bhejen + pehle din walon ko follow-up (template C). |
| 6 | Upwork aur Contra par profile banayen (text neeche hai). "Laravel", "WhatsApp CRM" aur "white label" jobs par 5 proposals bhejen, har ek mein case study ka link ho. |
| 7 | Sab ko follow-up karein, Clutch/GoodFirms profiles mukammal karein, aur jo reply karein unhein 15-min call offer karein. |

**Is ke baad har hafte:** 100 naye personalised messages, 1 blog post, aur 5 Upwork proposals. Aam tor par 100 messages par 3–8 replies aate hain. Pehla client 2–6 hafte ki lagatar mehnat se aata hai.

### LinkedIn headline (Younis)
> Laravel developer · Custom web apps, WhatsApp CRMs & white-label Laravel for agencies · UAE & Australia · GrowmioTech

### LinkedIn "About" (Younis)
> I build custom web apps and Laravel systems for businesses and agencies in the UAE and Australia. I'm the lead developer at GrowmioTech, a small studio in Pakistan, one hour ahead of Dubai, with a working day that overlaps Australian afternoons.
>
> Recent work: WaFlow Hub, a Laravel + Vue WhatsApp CRM with a Node.js gateway that runs 15+ WhatsApp numbers from one inbox, with broadcasts, seen tracking and AI-drafted replies the team approves. It's in daily use. I also built the OneTechSmart e-commerce store (live) and an academy LMS used every day.
>
> How I work: weekly demos, your repository from day one, NDA on request, and full code ownership on payment. Agencies: I work white-label, under your brand.
>
> Start small: a paid task, a code review or a fixed first release. → growmiotech.com

### Upwork / Contra overview
> Laravel developer for custom web apps, CRMs and WhatsApp automation. I built WaFlow Hub, a Laravel + Vue system running 15+ WhatsApp numbers from one inbox (in daily production use), a live Laravel e-commerce store (onetechsmart.store) and an academy LMS. Stack: Laravel, PHP 8, MySQL, Vue.js, Node.js, REST APIs, queues, Linux VPS. You get weekly demos, code in your own repository, and clear written estimates. Agencies: white-label and NDA on request. Case studies: growmiotech.com/work

### Template A: Australian agency (LinkedIn)
> Hi [Name], I run GrowmioTech, a small Laravel studio. We work white-label for agencies when their devs are fully booked: your brand, your process, NDA on request, code in your repo. Recent work: a Laravel + Vue WhatsApp CRM running 15+ numbers from one inbox (growmiotech.com/work/waflow-hub). If you ever have Laravel overflow, happy to start with a small paid task so you can judge the code. Worth a 15-min chat?

### Template B: UAE business
> Hi [Name], quick question: does your team handle leads on more than one WhatsApp number? We built a system that runs 15+ WhatsApp numbers from one inbox, with broadcast "seen" tracking and a list of leads waiting for a reply. It's in daily use. We're one hour ahead of Dubai, so same working day. Happy to show you in 15 minutes: growmiotech.com/services/crm-whatsapp-automation

### Template C: follow-up (3–4 din baad)
> Hi [Name], just following up on my note. No pressure at all. If Laravel or WhatsApp CRM work comes up later, here's a short write-up of how we built our WhatsApp inbox system: growmiotech.com/blog/how-we-built-a-whatsapp-crm-in-laravel

---

## 9. Yeh cheezen aap check kar lein

1. **AED quotes:** UAE page par likha hai ke aap AED mein quote kar sakte hain. Agar yeh sach nahi to `resources/views/site/uae.blade.php` aur `config/content.php` (uae_faqs) se yeh line hata dein.
2. **Pricing FAQ:** "milestone payments" aur "bug fixes after launch" aap ki policy ke mutabiq hain ya nahi, dekh lein.
3. **Younis ke facts** (`config/content.php` → team): 3 saal ka tajurba, kaam ke din aur waqt. Sab sahi hain ya nahi, confirm kar lein.
4. **Dubai time:** site par sahi baat likhi hai ke Pakistan Dubai se 1 ghanta **aage** hai.
