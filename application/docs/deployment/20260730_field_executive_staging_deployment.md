# Field Executive staging deployment — 2026-07-30

## Release

- Feature commit: `9159916` — `Add field executive functionality`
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

## Verification after deployment

1. Open the Hostinger staging site and sign in with an authorized assignment user.
2. Confirm the Field Executive menu links are visible.
3. Create an advance entry and confirm it is shown correctly in the ledger.
4. Check the assignment dashboard does not show PHP errors.

## Rollback

If a critical problem is found, revert the merge commit on `staging` and push the
revert to `origin/staging`; do not force-push the staging branch.
