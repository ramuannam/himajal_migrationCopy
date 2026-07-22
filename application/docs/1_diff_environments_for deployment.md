Yes, that is even better.

Use three branches:

```text
local/dev   -> your working branch
staging     -> Hostinger staging
production  -> Hostinger live ERP
```

Best branch flow:

```text
local/dev -> staging -> production
```

Meaning:

1. You do normal coding on `local/dev`.
2. When ready to test, merge `local/dev` into `staging`.
3. Hostinger staging auto-deploys from `staging`.
4. After testing, merge `staging` into `production`.
5. Hostinger prod deploys from `production`.

Suggested commands:

```powershell
git checkout -b local/dev
git add .
git commit -m "Your change message"
git push origin local/dev
```

Move to staging:

```powershell
git checkout staging
git merge local/dev
git push origin staging
```

Move staging to prod:

```powershell
git checkout production
git merge staging
git push origin production
```

Then return to dev:

```powershell
git checkout local/dev
```

Hostinger setup:

```text
Staging site:
Branch: staging
Auto deploy: ON

Production site:
Branch: production
Auto deploy: OFF preferred
```

For prod, keep manual Redeploy. That way production only changes after you explicitly approve it.

Your runtime files still stay outside Git:

```text
application/config/env.php
uploads/
assets/qrcode/
application/cache/
application/logs/
```

So yes: `local/dev -> staging -> production` is the clean and safe workflow.
