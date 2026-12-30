<?php
// ====== MIPANGILIO ======
define('DB_HOST', 'localhost');
define('DB_NAME', 'secure_sms');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP default ni tupu. Badilisha production.

define('APP_NAME', 'Secure SMS');
define('BASE_URL', '/secure-sms'); // folder ndani ya htdocs

define('DEV_MODE', true);        // true = OTP inaonyeshwa kwenye skrini. Weka false production (inatuma email)
define('MAX_ATTEMPTS', 5);       // majaribio ya password kabla ya kufungwa
define('LOCK_MINUTES', 15);      // muda wa akaunti kufungwa
define('OTP_MINUTES', 5);        // OTP inaisha baada ya dakika 5
define('OTP_MAX_ATTEMPTS', 3);   // majaribio ya OTP
define('SESSION_TIMEOUT', 900);  // sekunde 900 = dakika 15
