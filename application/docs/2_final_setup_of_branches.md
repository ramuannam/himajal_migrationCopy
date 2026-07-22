Yes. On Hostinger Business plan, GitHub deployment should be available for custom PHP/HTML sites, so your CodeIgniter app should fit. Hostinger docs say Git integration is for custom PHP/HTML on web/cloud hosting plans.

**Overall Setup**
Use this flow:

```text
Local PC -> GitHub repo
GitHub staging branch -> Hostinger staging folder/site
GitHub production branch -> Hostinger live prod folder/site
```

Branches:

```text
local/dev
staging
production
```

**1. Connect Local To GitHub**
Inside local repo:

```powershell
cd C:\xampp\htdocs\public_html\lenappre2
git status
git commit -m "Prepare deployment-safe initial import"
git branch -M local/dev
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
git push -u origin local/dev
```

Then create staging and production branches:

```powershell
git checkout -b staging
git push -u origin staging

git checkout -b production
git push -u origin production

git checkout local/dev
```

**2. Connect GitHub To Hostinger Staging**
In Hostinger hPanel:

1. Go to **Websites**.
2. Open your staging website or staging subdomain.
3. Go to **Advanced → Git**.
4. Connect GitHub.
5. Select your repo.
6. Select branch:

```text
staging
```

7. Set root/install directory, for example:

```text
public_html/staging_lenappre2
```

or if staging subdomain has its own folder, use that folder.

8. Turn **Auto Deployment ON** for staging.

Now when you push to `staging`, Hostinger staging updates automatically.

**3. Connect GitHub To Hostinger Production**
In Hostinger hPanel for live ERP:

1. Go to live website.
2. Go to **Advanced → Git**.
3. Select same GitHub repo.
4. Select branch:

```text
production
```

5. Root directory should be live app folder:

```text
public_html/lenappre2
```

6. For production, keep **Auto Deployment OFF** if possible.

Then after testing staging, you manually click **Redeploy** for prod.

**4. Daily Workflow**
Work locally:

```powershell
git checkout local/dev
git add .
git commit -m "Your change"
git push origin local/dev
```

Move to staging:

```powershell
git checkout staging
git merge local/dev
git push origin staging
```

Test staging.

Move to production:

```powershell
git checkout production
git merge staging
git push origin production
```

Then in Hostinger prod Git page, click **Redeploy**.

**Important Hostinger Warning**
For first-time Git setup, Hostinger may want the target folder to be empty, or it may overwrite files in the target folder. So before connecting production, back up:

```text
public_html/lenappre2/application/config/env.php
public_html/lenappre2/uploads/
public_html/lenappre2/assets/qrcode/
public_html/lenappre2/application/logs/
public_html/lenappre2/application/cache/
```

After deployment, restore/create `application/config/env.php` on Hostinger.

Your GitHub repo will not contain runtime files, but production must keep them on server.
