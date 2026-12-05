Command Scheduler module for Magento 2
=========================
[![License](https://poser.pugx.org/tkotosz/command-scheduler-magento2/license)](https://packagist.org/packages/tkotosz/command-scheduler-magento2)
[![Latest Stable Version](https://poser.pugx.org/tkotosz/command-scheduler-magento2/version)](https://packagist.org/packages/tkotosz/command-scheduler-magento2)
[![CI](https://github.com/tkotosz/command-scheduler-magento2/actions/workflows/ci.yml/badge.svg)](https://github.com/tkotosz/command-scheduler-magento2/actions/workflows/ci.yml)

Schedule `bin/magento` commands from the Magento admin, so people with admin access can run the commands you allow
(like cleaning a cache) without access to the server. A cron job runs the scheduled commands, and the admin shows their
output.

## Requirements

- Magento 2.4.7 or newer (Open Source or Adobe Commerce), tested on 2.4.7, 2.4.8 and 2.4.9
- PHP 8.2 or newer

For older Magento versions, use version 1.x.

## Installation

```bash
composer require tkotosz/command-scheduler-magento2
bin/magento setup:upgrade
```

## Allowing commands

Only the commands you allow can be scheduled. By default that's `cache:clean`. Allow more in a `di.xml` of your own
module, with a label for each:

```xml
<type name="Tkotosz\CommandScheduler\Model\AllowedCommandsContainer">
    <arguments>
        <argument name="allowedCommands" xsi:type="array">
            <item name="Cache Clean" xsi:type="string">cache:clean</item>
            <item name="Reindex" xsi:type="string">indexer:reindex</item>
        </argument>
    </arguments>
</type>
```

The commands of Magento's modules and your own modules can be allowed. Magento's setup commands (like `module:status`
or `setup:upgrade`) can't: Magento only registers them for `bin/magento` itself.

## Usage

1. In the admin, go to **System > Tools > Schedule Commands** and click **Schedule Command**.
2. Choose a command, then fill in its options and arguments. Options that take no value are Include or Exclude.
3. The cron job runs the oldest pending schedule every 5 minutes (cron group `tkotosz_command_scheduler`). To run it
   right away: `bin/magento command-scheduler:process-next-schedule`.
4. Back on **Schedule Commands**, the **View Result** link shows the command's output.

Admin users need the **Tkotosz - CommandScheduler - Manage** permission (`Tkotosz_CommandScheduler::manage`). The
commands run in the cron job's process, with its file and database access, so allow only commands that are safe for
every admin user who has this permission.

## Upgrading from 1.x

- Version 2 needs Magento 2.4.7 or newer and PHP 8.2 or newer.
- The database table stays as it is: `bin/magento setup:upgrade` changes nothing in it, and existing schedules are kept.
  The table is now defined in `etc/db_schema.xml` instead of an install script.
- In code that uses the module's classes:
  - The statuses are constants of `CommandScheduleInterface` (`STATUS_PENDING`, `STATUS_RUNNING`, `STATUS_DONE`,
    `STATUS_FAILED`).
  - Scheduling a command that isn't allowed throws an `InvalidArgumentException`.

## Development

CI installs the module into the latest release of each supported Magento line (from the
[Mage-OS mirror](https://mirror.mage-os.org/)), first version 1.0.7, then this one, and runs
[tests/smoke-test.php](tests/smoke-test.php). The test schedules and processes commands the way the admin form and the
cron job do. See [.github/workflows/ci.yml](.github/workflows/ci.yml).

To run it in a Magento project that has the module:

```bash
php path/to/command-scheduler-magento2/tests/smoke-test.php
```
