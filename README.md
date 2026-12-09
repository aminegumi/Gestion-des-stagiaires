# Internship Management System

Historical PHP project for internship requests, accounts, groups, supervision and attendance. Use only fictional records. This is not a deployable production service.

## Focused modernization

The two login entry points now share a parameterized MySQL query and verify password hashes. Intern and administrator portals reject mismatched roles. Legacy secretary access is disabled because its permissions have not been audited. Successful login regenerates the session; plaintext passwords are not stored in the new session. Login configuration comes from INTERNSHIP_DB_HOST, INTERNSHIP_DB_USER and INTERNSHIP_DB_PASSWORD.

Historical registration and password-change POST handlers are disabled until they can be migrated safely. Existing plaintext accounts need password resets in a reviewed provisioning workflow. Other historical CRUD, FTP, uploads, credentials, direct URL access and authorization remain unreviewed; never expose the old web root publicly or use it for real documents. Rotate old credentials if reused. This is a targeted authentication migration, not a complete security fix.

## Isolated verification

With PHP 8.2, mysqli and a disposable MySQL database named stage, configure the three environment variables above and run:

```bash
php tests/auth_contract_test.php
```

The test creates a temporary account table, checks hash verification, role separation, rejection of SQL injection and plaintext fallback. CI performs syntax checks on changed PHP files and runs the test on MySQL 8.4. The full original database schema and interface are not validated.

## Verified revision

Eight authentication checks and eight PHP syntax checks passed on MySQL 8.4. [CI evidence](https://github.com/aminegumi/internship-management-system/actions/runs/48357650320) · [Merged PR #2](https://github.com/aminegumi/internship-management-system/pull/2).
