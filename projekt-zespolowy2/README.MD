# Zadanie: Walidacje + CI/CD + Testy (wersja: Ömer)

## Uruchomienie lokalne (Windows + XAMPP)

1. Umieść repo w `C:\xampp\htdocs\projekt-zespolowy2`.
2. Upewnij się, że folder `data` jest zapisywalny przez Apache/PHP.
3. Uruchom Apache w XAMPP.
4. Otwórz w przeglądarce: `http://localhost/projekt-zespolowy2/public`

## API
- GET `api/get.php?email=...` — pobiera wpis po email (lub bez parametru zwraca listę).
- POST `api/submit.php` — tworzy wpis (JSON body). Wymagany nagłówek: `Authorization: Bearer KAYA_SECRET_2025`
- POST `api/delete.php` — usuwa wpis po email (JSON body `{ "email": "..." }`). Wymagany token.
- GET `api/health.php` — health check.

## Testy lokalne
- Uruchom serwer dla testów:
