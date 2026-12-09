# File Manager

A PHP file manager for files and directories within a per-user base directory.
The application includes MySQL/MariaDB authentication with TOTP two-factor
authentication and is under development. It does not include a database
migration or automated tests.

## Features

- List files and folders, with breadcrumb navigation
- Upload and download files; download folders as ZIP archives
- Create, rename, move, and delete files and folders
- Preview images, PDFs, videos, and text files
- Switch between modern and classic themes
- Sign in with a password and TOTP code; users can set up two-factor
  authentication on their first login
- Admin area for creating users (requires an additional system-specific shell
  script; see below)

## Requirements

- PHP 8.3 or later (`index.php` uses `json_validate()`)
- A PHP-enabled web server with the `mysqli`, `fileinfo`, and `zip` extensions
- MySQL or MariaDB
- Composer to install PHP dependencies
- Write access for runtime logs and read/write access for the web server user to
  the configured user directories

The `mysqli` and `zip` extensions are required for database access and ZIP
downloads. Previews also depend on supported file types and server
configuration.

## Setup

1. Place the application on a PHP-enabled web server. The routes use hard-coded
   URLs under `/services/filemanager_new`, so the application expects to be
   served at that URL path. Installing it under a different path requires
   changes to the PHP files.
2. Install the PHP dependencies:

   ```bash
   cd services/filemanager_new
   composer install --no-dev
   ```

   Composer installs `spomky-labs/otphp` for TOTP support.
3. Create a database and a `users` table. No SQL schema is included. The
   application accesses these columns: `id`, `loginID`, `username`,
   `credentials`, `email`, `userpath`, `user_privileges`, `totp_secret`, and
   `totp_enabled`. `credentials` must contain a password hash created with
   `password_hash()`. `userpath` must point to an existing user directory.
   Initially, `totp_secret` can be empty and `totp_enabled` must be `0` to
   trigger two-factor setup on the user's first login.
4. Configure the database connection in `config/config.json`. The application
   expects a JSON array containing one object with the keys `ip_address`,
   `port`, `username`, `password`, and `databasename`. Use credentials that
   match your database server.
5. Create the user directories and add at least one user to `users` with a
   password hash. After a successful sign-in, users without two-factor
   authentication configured are guided through its setup.
6. Open `/services/filemanager_new/` in a browser and sign in. The application
   manages files and folders in the directory specified by `userpath`.

### Creating users in the admin area

The user creation page under `config/create_user/` also depends on
`/var/createfolder.sh`. The script is called with the submitted username and
must output a directory path, which is then stored as `userpath`. This
system-specific integration is not included in the repository and must be set
up for the target environment. Users can instead be added to the database
manually.

## Configuration and operation

- Database settings are read from `config/config.json`. This file contains
  credentials and must not be publicly accessible. Store it outside the web
  root or reliably block access to it at the web server level. The existing
  `config/.htaccess` does not currently block access because its rule is
  commented out.
- Restrict the web server to the directories the application needs. User files
  should be stored outside the web root.
- `api/stats.php` counts files at the hard-coded path
  `/storage/filemanager_data`; it does not use individual `userpath` values.
- `open.php` uses hard-coded system paths and starts external PHP scripts to
  handle PDFs and videos. These preview features need to be adapted to the
  target server environment.

## Security and project status

This file manager is a development project and is not secured for public or
production use. Before deployment, review and harden access control and storage
of database configuration, file operations, authentication, session and CSRF
protection, and external shell commands and system paths. Do not use default or
reused credentials. Treat any database passwords present in the repository as
exposed and replace them.

Automated tests, a complete installation wizard, and a database schema are not
currently included.
