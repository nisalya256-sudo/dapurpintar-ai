# Applying Laravel migrations to Aiven PostgreSQL

The project's migrations use Laravel schema types supported by PostgreSQL. Laravel maps `mediumText` and `longText` to PostgreSQL `text`; unsigned integer types are represented as PostgreSQL integers. The `after()` position hint is ignored by PostgreSQL. The migrations contain no enum or JSON columns. `recipes` is created before the migration that adds `image_url`.

The nullable `user_id` columns in `recipes` and `sessions` are `foreignId`-typed, but the current migrations do not add SQL foreign-key constraints for them. This is compatible with PostgreSQL; add any future constraints with a separate migration after checking existing data.

The `recipes does not exist` error means the `recipes` migration has not been applied to the database used by the app, or the migration history and actual schema are out of sync. Do not use `migrate:fresh` or manually mark a migration as complete to work around it.

## Run from PowerShell

Run this from the project root using an Aiven account that is allowed to create tables. The password is requested securely and is not placed in the command history. `migrate:status` is read-only; review its output and take a backup before applying pending migrations.

```powershell
$env:DB_CONNECTION = 'pgsql'
$env:DB_HOST = Read-Host 'Aiven PostgreSQL host'
$env:DB_PORT = Read-Host 'Aiven PostgreSQL port'
$env:DB_DATABASE = Read-Host 'Aiven database name'
$env:DB_USERNAME = Read-Host 'Aiven username'
$env:DB_SSLMODE = 'require'

$securePassword = Read-Host 'Aiven password' -AsSecureString
$passwordPointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($securePassword)

try {
    $env:DB_PASSWORD = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($passwordPointer)

    php artisan config:clear
    if ($LASTEXITCODE -ne 0) { throw 'Could not clear Laravel configuration cache.' }

    php artisan migrate:status
    if ($LASTEXITCODE -ne 0) { throw 'Could not read migration status; do not apply migrations until the connection is fixed.' }

    $confirmation = Read-Host 'Review pending migrations and backup, then type MIGRATE to continue'
    if ($confirmation -ne 'MIGRATE') { throw 'Migration cancelled.' }

    php artisan migrate --force
    if ($LASTEXITCODE -ne 0) { throw 'One or more migrations failed. Review the Laravel log before retrying.' }
}
finally {
    Remove-Item Env:DB_PASSWORD -ErrorAction SilentlyContinue
    [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($passwordPointer)
}
```

After migration, run `php artisan migrate:status` again and confirm the recipes migrations are marked as run. If `recipes` is still missing while its migration is marked as run, stop and investigate the database/schema selected by the connection; do not drop tables or reset migration history.

For Vercel, set `APP_ENV=production` and `APP_DEBUG=false` so uncaught exceptions do not expose SQL, database host details, or stack traces to visitors. Configure the same `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and `DB_SSLMODE=require` values in the deployment environment. Apply migrations once from a trusted CLI or deployment job, not from a serverless request, then redeploy the app.
