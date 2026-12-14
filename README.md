[![Tests](https://github.com/compucorp/uk.co.compucorp.eventsextras/actions/workflows/tests.yml/badge.svg)](https://github.com/compucorp/uk.co.compucorp.eventsextras/actions/workflows/tests.yml)

# EventsExtras

## What is CiviCRM EventsExtras Extension?

EventsExtras Extension provides a functionality to hide Events html fields on Manage Event including Event Info (New Event), Event Fee and Online Registration Pages. It also allows CiviCRM Administrators to set default (global) values for the fields that are hidden from pages.

When creating or updating CiviCRM Event pages, there are certain mandatory fields for which a value is required, for example, a Default Roles must be selected on the Event Info page in order to create a new Event. Ttherefore, if the Default Role field is hidden. the CiviCRM Administrator must always set the default global settings of Default Roles. 


## How do I get EventsExtras Extension?

EventsExtras needs CiviCRM 5.51 or later. If you are on an earlier version of CiviCRM, you will need to upgrade your site first, or contact info@compucorp.co.uk if you need help to do so.

If this is the first time you use an extension, please see [here](https://docs.civicrm.org/sysadmin/en/latest/customize/extensions/ "CiviCRM Extensions Installation") for full instructions and information on how to install and configure extensions.

You can get the latest release of EventsExtras from our [Github repository release page](https://github.com/compucorp/uk.co.compucorp.eventsextras/releases).

### Technical Requirements

* CiviCRM 5.51 or later. The automated tests run on CiviCRM 6.4.1 with PHP 8.3 (the `compucorp/php-fpm.civicrm:8.3` image) and PHPUnit 9.

## Running the tests

EventsExtras has a PHPUnit test suite under `tests/phpunit`. It runs against an installed CiviCRM site (for example one built with [civibuild](https://docs.civicrm.org/dev/en/latest/tools/civibuild/)), because the bootstrap uses `cv` to load CiviCRM. The headless tests install into a separate, empty test database, which `civicrm.settings.php` must name:

```php
$GLOBALS['_CV']['TEST_DB_DSN'] = 'mysql://user:password@host:3306/civicrm_test?new_link=true';
```

Then, from the extension directory:

```bash
phpunit9
```

The GitHub Actions workflow in `.github/workflows/tests.yml` builds such a site and runs this suite on every pull request.

## Support

Please contact us at following email address if you have any questions: <hello@compucorp.co.uk>

Paid support for this extension is available, please contact us either via Github or at <hello@compucorp.co.uk>
