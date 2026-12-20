# Moduli 2: Dizajnimi i Aplikacioneve

## 1. Palët e Interesit
1. **Sportistët / Klientët:** Rezervojnë terrenet dhe shtojnë lojtarët.
2. **Administratori:** Shton terrene, publikon termine dhe menaxhon oraret.
3. **Pronari i kompleksit:** Kontrollon statistikat e rezervimeve dhe të ardhurat.

## 2. 6 Kërkesa Funksionale dhe 3 Jofunksionale
### Kërkesat Funksionale
1. Shfaqja e listës së terreneve sportive dhe termineve në tabelë.
2. Shtimi i një termini të ri përmes formularit me validim.
3. Rezervimi i një termini të lirë dhe lirimi i tij.
4. Ndryshimi i të dhënave të terminit dhe fshirja nga Administratori.
5. Kërkimi me tekst dhe filtrimi sipas sportit dhe statusit.
6. Shtimi/heqja e lojtarëve në një termin të rezervuar dhe llogaritja e statistikave.

### Kërkesat Jofunksionale
1. Faqja të përshtatet mirë në telefon dhe kompjuter (Responsivitet).
2. Të dhënat të ruhen në `localStorage` dhe të mos humbin pas rifreskimit.
3. Tekstet e përdoruesit të shfaqen me `textContent` për siguri (kundër XSS).

## 3. 5 User Stories
1. **Si** sportist, **dua** të filtroj terminet sipas sportit, **që të** gjej shpejt një fushë të lirë.
2. **Si** sportist, **dua** të rezervoj një termin me një klikim, **që të** siguroj orarin për ekipin tim.
3. **Si** sportist, **dua** të shtoj emrat e lojtarëve në terminin e rezervuar, **që të** di kush do të luajë.
4. **Si** administrator, **dua** të shtoj termine të reja dhe të fshij terminet e gabuara, **që të** mbaj sistemin të rregullt.
5. **Si** pronar, **dua** të shoh statistikat e termineve dhe të ardhurave, **që të** di fitimin ditor.

## 4. Skica e Ekranit Kryesor (Wireframe)
```text
+-------------------------------------------------------------------------+
| 🏟️ TerrenetSportive KS      Terrenet | Terminet | Shto | [Roli] [PHP]   |
+-------------------------------------------------------------------------+
| Rezervimi i Terreneve Sportive       | Statistikat:                     |
| [Shiko Terminet] [+ Shto Termin]     | Gjithsej: 6 | Të lira: 3         |
+-------------------------------------------------------------------------+
| Terrenet: [Arena 5x5] [Stadiumi 7v7] [Basket] [Tenis] [Volejboll]       |
+-------------------------------------------------------------------------+
| Orari: [Kërko...] [Sporti v] [Statusi v]                                |
| | ID | Terreni | Sporti | Data | Ora | Çmimi | Statusi | Veprime |      |
+-------------------------------------------------------------------------+
| Formulari: Shto Termin               | Menaxhimi i Lojtarëve            |
+-------------------------------------------------------------------------+
```

## 5. Tabela e Entiteteve
* `users`: `id` (INT PK), `username` (VARCHAR(50) NOT NULL UNIQUE), `password` (VARCHAR(255) NOT NULL), `role` (VARCHAR(20) NOT NULL DEFAULT 'user')
* `terrenet`: `id` (INT PK), `emri_terrenit` (VARCHAR(100) NOT NULL UNIQUE), `lloji_sportit` (VARCHAR(50) NOT NULL), `kapaciteti` (INT NOT NULL CHECK 2..24), `cmimi_per_ore` (DECIMAL(10,2) NOT NULL CHECK > 0)
* `terminet`: `id` (INT PK), `terreni_id` (INT NOT NULL FK), `data` (DATE NOT NULL), `ora` (TIME NOT NULL), `statusi` (VARCHAR(20) NOT NULL DEFAULT 'I lire')
* `rezervimet`: `id` (INT PK), `termin_id` (INT NOT NULL UNIQUE FK), `user_id` (INT NOT NULL FK), `data_rezervimit` (TIMESTAMP DEFAULT CURRENT_TIMESTAMP)
* `lojtaret`: `id` (INT PK), `emri_lojtarit` (VARCHAR(100) NOT NULL), `pozita` (VARCHAR(50) NOT NULL DEFAULT 'Lojtar')
* `rezervim_lojtaret`: `rezervim_id` (INT PK, FK), `lojtar_id` (INT PK, FK)

## 6. Matrica CRUD për Rolet

| Tabela | Përdoruesi (`user`) | Administratori (`admin`) |
| :--- | :---: | :---: |
| `terrenet` | Read | Create, Read, Update, Delete |
| `terminet` | Read, Update (rezervon/liron) | Create, Read, Update, Delete |
| `rezervimet` | Create, Read, Delete (të vetat) | Create, Read, Update, Delete |
| `lojtaret` | Create, Read, Delete | Create, Read, Update, Delete |

## 7. Normalizimi deri në 3NF
* **Tabela e keqe (0NF):** `Terminet_Kece(id, terreni, cmimi, data, ora, klienti, lojtaret_lista)`
  * *Anomalia e shtimit:* Nuk mund të shtosh një terren të ri pa krijuar një termin.
  * *Anomalia e ndryshimit:* Nëse ndryshon çmimi i terrenit, duhet ndryshuar në çdo rresht të tabelës.
  * *Anomalia e fshirjes:* Nëse fshihet termini i vetëm i një terreni, humbasin të dhënat e terrenit.
* **1NF:** Ndajmë listën e lojtarëve në tabelën `lojtaret` dhe tabelën ndërmjetëse `rezervim_lojtaret` (vlera atomike).
* **2NF:** Ndajmë të dhënat e terrenit në tabelën `terrenet` dhe oraret në `terminet`.
* **3NF:** Ndajmë të dhënat e përdoruesit në tabelën `users` dhe lidhim me çelësa të huaj në `rezervimet`.

## 8. Dy Futje të Gabuara në phpMyAdmin
1. **FK që nuk ekziston:** `INSERT INTO terminet (terreni_id, data, ora) VALUES (999, '2026-12-25', '18:00:00');`
   * *Çka ndodhi:* MySQL shfaqi gabimin `#1452 - Cannot add or update a child row: a foreign key constraint fails` sepse `terreni_id = 999` nuk ekziston.
2. **Vlerë jashtë CHECK:** `INSERT INTO terrenet (emri_terrenit, lloji_sportit, kapaciteti, cmimi_per_ore) VALUES ('Test', 'Futboll', 50, -5);`
   * *Çka ndodhi:* MySQL shfaqi gabimin `#3819 - Check constraint is violated` sepse kapaciteti lejohet 2–24 dhe çmimi duhet > 0.
