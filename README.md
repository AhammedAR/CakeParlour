# The Cake Parlour

PHP and MySQL bakery website. Brand text lives in `config/brand.php`.

This project can be stored on GitHub. GitHub Pages cannot run it, because the site needs PHP and MySQL.

## Local XAMPP

1. Keep Apache and MySQL running.
2. Open `http://localhost/CakeParlour/`.
3. If the database is not ready, open `install.php` and create it.

Local defaults are in `config/config.php`: host `127.0.0.1`, database `CakeParlour_DB`, user `root`, empty password.

## Put the code on GitHub

Do not upload `config/config.local.php`. That file holds live database passwords.

```bash
git init -b main
git add .
git commit -m "Prepare Cake Parlour for GitHub and InfinityFree"
gh repo create CakeParlour --private --source=. --remote=origin --push
```

Use a private repo if the project still contains client details.

## Host on InfinityFree

InfinityFree can run this site for free. Your laptop does not need to stay on.

1. Create a free account at [infinityfree.com](https://www.infinityfree.com/).
2. Create a hosting account and wait until the domain is active.
3. In the control panel, open **MySQL Databases** and create a database.
4. Copy these values:
   - MySQL Host Name, like `sql123.infinityfree.com`
   - MySQL DB Name, like `if0_12345678_cake`
   - MySQL User Name, like `if0_12345678`
   - Password: the **hosting account password**, not the client-area password
5. Copy `config/config.local.example.php` to `config/config.local.php`.
6. Paste the InfinityFree database values into `config.local.php`. Change the admin username and password.
7. Upload the project into InfinityFree `htdocs` with File Manager or FileZilla. Upload the files inside this folder, not the folder itself, if the site should open at the domain root.
8. Make sure these folders exist and are writable:
   - `uploads/gallery`
   - `uploads/updates`
9. Open `https://your-subdomain.infinityfreeapp.com/install.php` and click **Create database**.
10. Open the homepage, then the admin panel at `AdmintheCakeParlour.php`.
11. After setup works, keep `install.lock` in place. Delete `install.php` from the live host if you want extra safety.

InfinityFree does not use `localhost` for MySQL. The host must be the `sqlXXX.infinityfree.com` name from the control panel.

## After a code change

GitHub stores the new code. InfinityFree does not auto-deploy from GitHub. Upload the changed files again, and leave `config.local.php` on the server.
