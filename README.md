# Secure Student Registration System (MFA + RBAC + Audit Trail)

## Kusakinisha (XAMPP)
1. Nakili folder `secure-sms` kwenye `C:\xampp\htdocs\`
2. Washa Apache na MySQL kwenye XAMPP
3. Fungua phpMyAdmin > Import > chagua `database.sql`
4. Hariri `config/config.php` (DB_USER, DB_PASS, BASE_URL) kama inahitajika
5. Fungua http://localhost/secure-sms/setup.php kutengeneza admin wa kwanza
6. FUTA `setup.php`
7. Ingia: password kisha OTP (DEV_MODE=true inaonyesha OTP kwenye skrini)

## Features za usalama
- Password hashing (bcrypt) na password policy
- MFA kwa OTP (hash, dakika 5, majaribio 3)
- Account lockout (majaribio 5, dakika 15)
- RBAC: admin / teacher / student
- PDO prepared statements (SQL Injection)
- htmlspecialchars (XSS) na Content-Security-Policy
- CSRF token kwenye kila POST
- Session: HttpOnly, SameSite, regenerate id, timeout dakika 15
- Audit log na ripoti ya login zilizoshindwa

## Majaribio ya usalama (kwa documentation)
- OWASP ZAP: Automated Scan kwenye http://localhost/secure-sms/
- SQLMap: sqlmap -u "http://localhost/secure-sms/students.php?q=a" --cookie="PHPSESSID=..."
- Jaribu mwenyewe: login mara 5 vibaya, OTP vibaya mara 3, fungua /admin/users.php kama student (403), ingiza <script> kwenye jina
