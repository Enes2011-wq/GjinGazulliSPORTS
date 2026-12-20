# Moduli 4: Publikimi i Aplikacioneve

## 1. Plani i Publikimit
* **Mjediset:** Mjedisi lokal (VS Code + XAMPP) dhe mjedisi publik (GitHub Pages).
* **Hapat e publikimit:**
  1. Krijimi i repository-t publik `projekti-x5-rezervimi-i-terreneve-sportive` në GitHub.
  2. Ngarkimi i skedarëve me së paku 10 commit-e.
  3. Aktivizimi i GitHub Pages (`Settings -> Pages -> Branch: main / root`).
  4. Kryerja e Smoke Test-it në lidhjen publike.
* **Komponentët e serverit:** GitHub Pages (CDN statik për HTML/CSS/JS) dhe XAMPP (Apache + MySQL/PHP për testim lokal).
* **Siguria:** Vetëm të dhëna fiktive, përdorimi i `textContent` në JS dhe `password_hash()` në PHP.
* **Rollback-u:** Nëse ka gabim pas një ndryshimi, përdoret `git revert <commit>` dhe `git push` për t'u kthyer te versioni i mëparshëm.

## 2. Smoke Testi (6 Kontrolle)
1. Hapja e faqes në GitHub Pages dhe ngarkimi i CSS-it.
2. Hapja e `F12 -> Console` dhe verifikimi që ka 0 gabime.
3. Kontrolli i shfaqjes së terreneve, tabelës dhe statistikave.
4. Testimi i rezervimit dhe shtimit të një termini të ri.
5. Rifreskimi i faqes (`F5`) për të verifikuar `localStorage`.
6. Kontrolli i pamjes në telefon (`375px`).
