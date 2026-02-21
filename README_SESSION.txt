SESSION EXPIRE FIX (V5.1.1)

We increased session lifetime to 24 hours in config/db.php:
- session.gc_maxlifetime = 86400
- session.cookie_lifetime = 86400
- cookie httponly + samesite=Lax (+ secure on https)

If your hosting overrides PHP settings, also set in cPanel > MultiPHP INI Editor:
- session.gc_maxlifetime = 86400
- session.cookie_lifetime = 86400
