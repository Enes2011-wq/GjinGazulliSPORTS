# 🏟️ Rezervimi i Terreneve Sportive (PHP + MySQL + JS)

Aplikacion web i thjeshtë dhe responsiv për rezervimin dhe menaxhimin e terreneve sportive (Futboll, Basketboll, Tenis, Volejboll), i punuar për Projektin Përfundimtar të klasës X-5 (SHME „Gjin Gazulli”, Prishtinë).

## Funksionet Kryesore
* **Lidhja me Databazën MySQL (`index.php`):** Leximi i terreneve dhe termineve direkt nga baza e të dhënave `rezervimi_terreneve`.
* **Shtimi, Rezervimi, Ndryshimi dhe Fshirja (CRUD):** Shtimi i termineve të reja, rezervimi me një klikim, lirimi, ndryshimi dhe fshirja (për Admin).
* **Kërkimi, Filtrimi dhe Statistikat në JavaScript (`js/app.js`):** Kod i thjeshtë (~200 rreshta) për kërkim në tabelë, filtrim sipas sportit/statusit, validim të formularit, llogaritje të statistikave dhe menaxhim të listës së lojtarëve.
* **Kyçja dhe Rolet (`php/login.php`, `php/register.php`):** Ndarja e roleve `admin` dhe `user` me sesione PHP dhe `password_hash()`.

## Teknologjitë e Përdorura
* **Frontend:** HTML5 Semantik, CSS3, JavaScript i thjeshtë (rreth 200 rreshta, pa framework)
* **Backend & Databaza:** PHP procedural (`mysqli`) dhe MySQL (`database/schema.sql`, `database/seed.sql`)

## Si Hapet Projekti (XAMPP)
1. Kopjoni dosjen `projekti-x5-rezervimi-i-terreneve-sportive` brenda `C:\xampp\htdocs\`.
2. Ndizni **Apache** dhe **MySQL** në XAMPP Control Panel.
3. Hape `http://localhost/phpmyadmin`, krijoni/importoni `database/schema.sql` dhe pastaj `database/seed.sql`.
4. Hape aplikacionin në shfletues: `http://localhost/projekti-x5-rezervimi-i-terreneve-sportive/index.php`.

## Llogaritë Testuese (Fjalëkalimi: `123456`)
* **Admin:** `admin`
* **Përdorues:** `arben`, `blerta`, `driton`, `elira`

## Autori dhe Licenca
* **Autori:** Nxënësi i klasës X-5 — SHME „Gjin Gazulli”, Prishtinë (2026/2027)
* **Licenca:** MIT License (`LICENSE`)
