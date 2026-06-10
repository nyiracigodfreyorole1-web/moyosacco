# Moyo Cooperative Savings & Credit Society Ltd — Chat Demo

Simple PHP + SQLite chat application. Place this folder inside your XAMPP `htdocs` directory.

Run with XAMPP:

1. Copy the `moyosacco` folder into `C:/xampp/htdocs/`
2. Start Apache from the XAMPP control panel
3. Open http://localhost/moyosacco/

Or run PHP built-in server (if you have `php` on PATH):

```powershell
php -S localhost:8000 -t "C:\xampp\htdocs\moyosacco"
```

Files:
- `index.php` — frontend chat UI
- `chat.php` — API (GET messages, POST new message)
- `db_init.php` — creates `data/chat.db` (SQLite)
- `styles.css` — basic styles

Notes:
- This is a minimal demo. For production use add authentication, input validation, rate-limiting, and migrate to a proper DB.
