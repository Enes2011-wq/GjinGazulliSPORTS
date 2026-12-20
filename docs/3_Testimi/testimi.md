# Moduli 3: Testimi i Aplikacioneve

## 1. Plani i Testimit
* **Qëllimi:** Verifikimi i saktësisë së shtimit, shfaqjes, rezervimit, ndryshimit, fshirjes, kërkimit, statistikave dhe `localStorage`.
* **Fushëveprimi:** Ndërfaqja web (`index.html`, `css/style.css`, `js/app.js`) dhe skriptet SQL.
* **Mjedisi:** Google Chrome / Firefox (Desktop dhe Mobile) dhe XAMPP (phpMyAdmin).
* **Të dhënat:** Të dhëna fiktive (5 terrene, 6 termine).
* **Orari:** 16.12.2026 – 18.12.2026.
* **Kriteret e përfundimit:** Të gjitha 10 test cases kalojnë me sukses dhe Console (`F12`) nuk ka gabime.

## 2. Rishkrimi i 2 Kërkesave të Paqarta
1. **E paqartë:** *"Faqja të duket mirë në telefon."* $ightarrow$ **E qartë:** *"Faqja të shfaqet pa rrëshqitje horizontale në ekrane me gjerësi 375px."*
2. **E paqartë:** *"Formulari të kontrollojë gabimet."* $ightarrow$ **E qartë:** *"Formulari të mos lejojë ruajtjen nëse data/ora janë bosh, nëse orari është i zënë, ose nëse rezervuesi ka më pak se 3 shkronja."*

## 3. Vlerësimi i Rrezikut (Gjasa × Dëmi)
1. Rezervimi i të njëjtit terren në të njëjtën datë dhe orë: $4 	imes 5 = \mathbf{20}$ (Prioriteti 1)
2. Ruajtja e të dhënave në `localStorage` pas rifreskimit: $3 	imes 5 = \mathbf{15}$ (Prioriteti 2)
3. Validimi i formularit dhe mbrojtja me `textContent`: $3 	imes 4 = \mathbf{12}$ (Prioriteti 3)
4. Llogaritja e statistikave (totali dhe mesatarja): $2 	imes 3 = \mathbf{6}$ (Prioriteti 4)

## 4. Skenarët e Testit (4 Funksione)
1. Rezervimi i një termini të lirë dhe përditësimi i statistikave.
2. Shtimi i një termini të ri dhe bllokimi i orarit të dubluar.
3. Ndryshimi i terminit dhe fshirja e tij në rolin Admin.
4. Kërkimi me tekst, filtrimi sipas sportit dhe ruajtja pas rifreskimit (`F5`).

## 5. 10 Test Cases

| ID | Lloji | Parakushtet | Hapat | Të dhënat | Rezultati i pritur |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Pozitiv | Faqja e hapur | Kliko "Rezervo" te termini #2, shkruaj emrin | `"Dardan Hoxha"` | Statusi bëhet `"I rezervuar"`, rezervuesi `"Dardan Hoxha"`. |
| **TC-02** | Pozitiv | Faqja e hapur | Plotëso formularin e shtimit dhe kliko "Ruaj Terminin" | Terreni 1, `2026-12-28`, `19:00`, `I lire` | Shtohet termini i ri në tabelë. |
| **TC-03** | Negativ | Ekziston termini #1 (`2026-12-21`, `18:00`) | Provo të shtosh termin në të njëjtin terren, datë dhe orë | Terreni 1, `2026-12-21`, `18:00` | Bllokohet dhe shfaqet `"Ky terren është i zënë në këtë datë dhe orë!"`. |
| **TC-04** | Negativ | Faqja e hapur | Zgjidh `"I rezervuar"`, lëre rezervuesin bosh, kliko Ruaj | Rezervuesi: `""` | Shfaqet gabimi `"Shkruani emrin e rezervuesit (së paku 3 karaktere)!"`. |
| **TC-05** | Pozitiv | Termini #1 ekziston | Kliko "Ndrysho" te #1, ndrysho orën, kliko "Përditëso" | Ora: `17:00` | Ora e terminit #1 përditësohet në `17:00`. |
| **TC-06** | Pozitiv | Roli = `Admin` | Kliko "Fshij" te një termin dhe konfirmo | ID: `6` | Termini #6 fshihet nga tabela. |
| **TC-07** | Pozitiv | Ka termine të ndryshme | Zgjidh `"Futboll"` dhe shkruaj `"Ulpiana"` | `"Futboll"`, `"Ulpiana"` | Shfaqet vetëm termini i `Stadiumi Ulpiana 7x7`. |
| **TC-08** | Pozitiv | Është shtuar një termin | Shtyp `F5` (Refresh) | — | Termini i shtuar mbetet në tabelë (nga `localStorage`). |
| **TC-09** | I pazakontë | Termini #1 është i rezervuar | Shto lojtar me tag HTML në emër | `<script>alert(1)</script>` | Shfaqet si tekst i thjeshtë pa ekzekutuar kod. |
| **TC-10** | I pazakontë | Termini #5 (Tenis, max 4) ka 2 lojtarë | Shto 2 lojtarë, pastaj provo të shtosh të 5-tin | `"Lojtar 5"` | Bllokohet me mesazhin `"Është arritur limiti maksimal prej 4 lojtarësh!"`. |

## 6. Klasat e Ekuivalencës dhe Vlerat Kufitare (Fusha: `Emri i Rezervuesit`)
* **Klasa e pavlefshme:** $0 \le 	ext{gjatësia} \le 2$ karaktere (refuzohet).
* **Klasa e vlefshme:** $\ge 3$ karaktere (pranohet).
* **Vlerat kufitare:** `2 karaktere` ("Ab") $ightarrow$ Gabim; `3 karaktere` ("Ana") $ightarrow$ Pranohet; `4 karaktere` ("Bler") $ightarrow$ Pranohet.

## 7. Matrica e Gjurmueshmërisë
* **KF1 (Shfaqja):** TC-01, TC-07
* **KF2 (Shtimi/Rezervimi):** TC-01, TC-02
* **KF3 (Ndryshimi/Fshirja):** TC-05, TC-06
* **KF4 (Kërkimi/Filtrimi):** TC-07
* **KF5 (Statistikat):** TC-01, TC-06
* **KF6 (Lojtarët):** TC-09, TC-10
* **KJF2 (localStorage):** TC-08
* **KJF3 (Validimi/Siguria):** TC-03, TC-04, TC-09
