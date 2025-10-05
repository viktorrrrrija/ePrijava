# ePrijava Laravel Projekt

**Verzija:** 1.0.0  
**Laravel Framework:** 12.29.0  
**Frontend:** Blade, Tailwind CSS, Alpine.js, Vite  
**Baza podataka:** MySQL

---

## 🟢 Pokretanje aplikacije

1. **Instalacija zavisnosti i kreiranje `.env` fajla**
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```
- Podesi vrednosti za bazu podataka (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) u `.env`.

2. **Pokretanje servera**
```bash
php artisan serve       # backend
npm run dev             # frontend (Vite)
```

3. **Pristup aplikaciji**
- Otvori browser: [http://localhost:8000](http://localhost:8000)

---

## ⚙️ Korišćene tehnologije i alati


| Komponenta                     | Tehnologije / Alati                   |
| ------------------------------ | ------------------------------------- |
| Backend framework              | Laravel Framework 12.29.0             |
| Backend CLI                    | artisan                               |
| Backend server                 | php artisan serve                     |
| Front-end tehnologije          | Blade, HTML5, Tailwind CSS, Alpine.js |
| Front-end build alat           | Vite, npm                             |
| Baze podataka                  | MySQL                                 |
| Upravljanje bazom podataka     | phpMyAdmin                            |
| Autentifikacija i autorizacija | Laravel Breeze, Middleware            |
| Izvoz podataka                 | PhpSpreadsheet                        |
| Rute i kontroleri              | RESTful                               |
| Razvojno okruženje             | Visual Studio Code, XAMPP             |
| Ostalo                         | DIA, Canva                            |

---

