# Field Executive staging deployment - 2026-07-30

## Release

- Feature commit: `9159916` - `Add field executive functionality`
- Feature branch: `local/staging-feature-field-executive`
- Staging merge: merged into `local/staging` on 2026-07-30

## Included changes

- Field Executive advance entry screen.
- Field Executive ledger screen.
- Assignment controller and admin model support.
- Field Executive links in the assignment dashboard and sidebar.

## Deployment path

The Hostinger staging site is configured to deploy from the GitHub branch named
`staging`. Pushing the merged `local/staging` branch to `origin/staging` triggers
the staging deployment.

## Commands used, in order

The feature commit had already been created and pushed to the feature branch.
The following commands were used to update staging. Run them from the repository
root, `C:\xampp\htdocs\himajal_localdev`:

```powershell
# 1. Get the latest remote staging reference.
git fetch origin staging

# 2. Move from the feature branch to local staging.
git switch local/staging

# 3. Merge the exact Field Executive feature commit into staging.
git merge --no-ff local/staging-feature-field-executive -m "Merge field executive feature into staging"

# 4. Validate the deployed PHP files.
php -l application/controllers/Assign.php
php -l application/models/Adminmodel.php
php -l application/views/assign/add_field_executive_advance.php
php -l application/views/assign/field_executive_ledger.php
php -l application/views/assign/lead_dashboard_emp.php
php -l application/views/includes/sidebar-assign.php

# 5. Commit this deployment record.
git add application/docs/deployment/20260730_field_executive_staging_deployment.md
git commit -m "Document field executive staging deployment"

# 6. Push the local staging branch to GitHub's staging branch.
# Hostinger staging auto-deploy then starts from this branch update.
git push origin local/staging:staging
```

Use `git status` before each commit and push to confirm that only intended files
are included. Do not use `git add .` while unrelated changes are present.

## Required staging database migration

The Field Executive ledger requires the table
`cre_field_executive_advance`. Git/Hostinger code deployment does not run SQL
migrations automatically, so import this tracked migration once into the
Hostinger staging database `u659646435_himajalstaging`:

`application/docs/db_migrations/20260730_create_cre_field_executive_advance.sql`

In Hostinger hPanel, open **Databases > phpMyAdmin**, select
`u659646435_himajalstaging`, choose **Import**, select that SQL file, and click
**Import/Go**. The statement uses `CREATE TABLE IF NOT EXISTS`, so it is safe to
run again. Do not import it into the production database while testing staging.

Confirm the result with:

```sql
SHOW TABLES LIKE 'cre_field_executive_advance';
```

## Verification after deployment

1. Open the Hostinger staging site and sign in with an authorized assignment user.
2. Confirm the Field Executive menu links are visible.
3. Create an advance entry and confirm it is shown correctly in the ledger.
4. Check the assignment dashboard does not show PHP errors.

## Rollback

If a critical problem is found, revert the merge commit on `staging` and push the
revert to `origin/staging`; do not force-push the staging branch.
