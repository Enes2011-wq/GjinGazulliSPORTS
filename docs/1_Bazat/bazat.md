# Moduli 1: Bazat e Zhvillimit të Aplikacioneve

## 1. Përshkrimi i Aplikacionit
* **Problemi që zgjidh:** Lehtëson rezervimin e fushave sportive (futboll, basketboll, tenis, volejboll) duke shmangur mbivendosjen e orareve dhe duke treguar qartë terminet e lira dhe të rezervuara.
* **Kush e përdor:** Sportistët/klientët (për të kërkuar dhe rezervuar termine e shtuar lojtarë) dhe Administratorët (për të shtuar terrene, publikuar termine dhe fshirë orare).
* **Lloji i aplikacionit:** Aplikacion **Web** responsiv (punon në kompjuter dhe telefon).

## 2. Arkitektura (Frontend – Backend – Baza e të Dhënave)
```text
[ FRONTEND: HTML5 + CSS3 + JavaScript (localStorage) ]
                        |
                  HTTP (GET / POST)
                        v
[ BACKEND: PHP (Sesione, Kyçje, Logjika e Rezervimit) ]
                        |
                    SQL (MySQLi)
                        v
[ BAZA E TË DHËNAVE: MySQL (users, terrenet, terminet, rezervimet, lojtaret, rezervim_lojtaret) ]
```

## 3. Fazat e SDLC-së (një fjali për secilën fazë)
1. **Planifikimi:** Zgjodhëm temën "Rezervimi i terreneve sportive" dhe caktuam strukturën e repository-t dhe planin 10-ditor.
2. **Analiza:** Përcaktuam palët e interesit, 6 kërkesa funksionale, 3 jofunksionale dhe 5 user stories.
3. **Dizajnimi:** Krijuam skicën e ekranit, tabelën e entiteteve, normalizimin 3NF dhe diagramin ERD.
4. **Zhvillimi:** Programuam ndërfaqen në HTML, CSS, JavaScript dhe lidhjen me PHP/MySQL.
5. **Testimi:** Përgatitëm planin e testimit dhe ekzekutuam 10 test cases për të verifikuar funksionimin e saktë.
6. **Publikimi:** Ngarkuam projektin në GitHub, aktivizuam GitHub Pages dhe kryem smoke test-in.

## 4. Flowchart dhe Pseudokodi (Funksioni: `perditesoStatistikat`)

### Flowchart
```text
[FILLIMI]
    |
    v
[gjithsej = terminet.length, teLira = 0, totali = 0]
    |
    v
/ Për i = 0 deri në terminet.length - 1 / <---(Cikli)---+
    |                                                   |
    v                                                   |
< A është terminet[i].statusi == "I lire"? >            |
    | (PO)                        | (JO)                |
    v                             v                     |
[teLira = teLira + 1]     [totali = totali + cmimi] ----+
    |                             |
    +--------------+--------------+
                   | (Pas ciklit)
                   v
      [Shfaq statistikat në ekran]
                   |
                   v
                [FUNDI]
```

### Pseudokodi
```text
FUNKSIONI perditesoStatistikat()
    gjithsej <- gjatesia(terminet)
    teLira <- 0
    teRezervuara <- 0
    totaliTeArdhurave <- 0

    PËR i <- 0 DERI NË gjithsej - 1 BËJ
        NËSE terminet[i].statusi == "I lire" ATËHERË
            teLira <- teLira + 1
        PËRNDRYSHE
            teRezervuara <- teRezervuara + 1
            totaliTeArdhurave <- totaliTeArdhurave + cmimiTerrenit
        FUNDI NËSE
    FUNDI PËR

    SHFAQ gjithsej, teLira, teRezervuara, totaliTeArdhurave
FUNDI FUNKSIONIT
```

## 5. Për çka përdoret HTML, CSS, JavaScript dhe SQL
* **HTML:** Përdoret për strukturën semantike të faqes (koka, menyja, tabela e termineve, formularët).
* **CSS:** Përdoret për pamjen vizuale, ngjyrat, butonat dhe përshtatjen në telefon (`@media`).
* **JavaScript:** Përdoret për shfaqjen dinamike të të dhënave, filtrimin, validimin, llogaritjen e statistikave dhe ruajtjen në `localStorage`.
* **SQL:** Përdoret për krijimin e tabelave në MySQL (`schema.sql`) dhe regjistrimin/leximin e të dhënave (`seed.sql`).

## 6. Tabelat dhe çfarë ruhet në secilën
1. `users`: Përdoruesit e regjistruar (`id`, `username`, `password`, `role`).
2. `terrenet`: Fushat sportive (`id`, `emri_terrenit`, `lloji_sportit`, `kapaciteti`, `cmimi_per_ore`).
3. `terminet`: Oraret e lira dhe të rezervuara (`id`, `terreni_id`, `data`, `ora`, `statusi`).
4. `rezervimet`: Rezervimet e kryera nga përdoruesit (`id`, `termin_id`, `user_id`, `data_rezervimit`).
5. `lojtaret`: Lojtarët e regjistruar (`id`, `emri_lojtarit`, `pozita`).
6. `rezervim_lojtaret`: Tabela ndërmjetëse N:M që lidh rezervimet me lojtarët (`rezervim_id`, `lojtar_id`).

## 7. Licencat
* **Licenca e projektit:** MIT License (skedari `LICENSE`).
* **Fontet:** Fonte standarde të sistemit (`Segoe UI`, `Arial`, `sans-serif`) — pa licencë të jashtme.
* **Ikonat & Fotot:** Simbole standarde Unicode Emoji (`🏟️`, `⚽`) — të lira për përdorim.

## 8. Llogaritja e Çmimit të Projektit
* **Orët e punës:** 25 orë
* **Vlera e orës:** 12 € / orë ($25 	imes 12 = 300	ext{ €}$)
* **Shpenzimet (internet, energji):** 20 €
* **Fitimi:** 80 €
* **Çmimi total:** $300 + 20 + 80 = \mathbf{400	ext{ €}}$
