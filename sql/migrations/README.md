Migration instructions

This folder contains a migration SQL file to add `course_enrollments` and the
`target_course_id` column to `announcements` so you can enable targeted notifications.

Run using phpMyAdmin: import the file `20251015_add_enrollments_and_announcement_target.sql` into your `kabaleclass` database.

Or from Windows cmd with mysql client (replace user/password as needed):

mysql -u root -p kabaleclass < "C:\xampp\htdocs\Kabale Class\sql\migrations\20251015_add_enrollments_and_announcement_target.sql"

If your MySQL server requires a non-empty password, you'll be prompted after running the command.

If your MySQL version does not support `ADD COLUMN IF NOT EXISTS`, first check whether the column exists:

USE kabaleclass;
SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE table_schema = DATABASE() AND table_name = 'announcements' AND column_name = 'target_course_id';

If it returns 0, run:

ALTER TABLE `announcements` ADD COLUMN `target_course_id` INT NULL AFTER `coordinator_id`;

After running the migration, refresh the site and verify the new pages (Manage Enrollments) work.

Invites migration

To enable the invitation flow, run:

mysql -u root -p kabaleclass < "C:\xampp\htdocs\Kabale Class\sql\migrations\20251015_add_invites.sql"

