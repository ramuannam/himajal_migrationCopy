Updated [.gitignore](C:/xampp/htdocs/public_html/lenappre2/.gitignore) with deploy-safe ignores for:

`uploads/`, `assets/qrcode/`, zip/sql/xls/csv backup files, logs, `phpinfo.php`, `php.ini`, `demo/`, `test/`, `assets/images/demo/`, `application/views_o/`, and `views/views/`.

Key findings before push:

- QR PNGs are generated/stored in `assets/qrcode/*.png`.
  Source references include `application/controllers/Common.php` and stock barcode views using:
  `FCPATH . "assets/qrcode/".$barcode_create.".png"`
- Uploads are stored in root `uploads/`.
  Code uses `upload_path => './uploads/'` in `application/controllers/Common.php` and `application/controllers/Hr.php`.
- Barcode/QR business data itself is mostly in DB tables like `barcode`, `barcode_spare`, `barcode_range`; the PNG files are generated output.
- `uploads/` has 0 tracked files right now, good.
- `assets/qrcode/` has 79,524 files already in Git index, dangerous for staging/prod.
- `application/views_o/` and `views/views/` have 728 staged files; they look like backup/extracted duplicate views.
- `phpinfo.php` and `php.ini` are staged and should not go to prod.

Before committing, run cleanup to keep files locally but remove them from Git index:

```powershell
git -c safe.directory=C:/xampp/htdocs/public_html/lenappre2 rm -r --cached assets/qrcode application/views_o views/views phpinfo.php php.ini
git -c safe.directory=C:/xampp/htdocs/public_html/lenappre2 add .gitignore
git -c safe.directory=C:/xampp/htdocs/public_html/lenappre2 status --short
```

For deployment, make sure staging/prod deploy does not delete or overwrite:

`uploads/`, `assets/qrcode/`, `application/cache/`, `application/logs/`

Also do not import local `.sql` dumps into prod unless intentional; prod DB data is separate from Git, but it can still be overwritten by a manual SQL import or deployment script.

```
.gitingnore file

#-------------------------
/nbproject/
.idea/*
.vscode/
## Sublime Text cache files
*.tmlanguage.cache
/tests/tests/
/tests/results/
# Runtime/user-generated data - preserve per environment
/uploads/*
!/uploads/.gitkeep
/assets/qrcode/*
!/assets/qrcode/.gitkeep
# Local/generated artifacts and backups
*.zip
*.rar
*.7z
*.bak
*.sql
*.xlsx
*.xls
*.csv
error_log
*.log
# Local diagnostics / server-only files
phpinfo.php
php.ini
# Scratch/demo folders not needed for application deploy
/demo/
/test/
/assets/images/demo/
# Extracted/backup copies found in this tree
/application/views_o/
/views/views/

```
