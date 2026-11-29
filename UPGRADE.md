# Upgrade guide

What to change in your project when you move to a version that breaks something. The full list of changes is in the [CHANGELOG](CHANGELOG.md).

## From 0.4 to 0.5

- Ibexa 4.6 is no longer supported: the package requires PHP 8.3 or later, Ibexa `^5.0` and Symfony `^7.4`. A project that is still on Ibexa 4.6 keeps `"masilia/editorial-toolbox": "^0.4"`.
- Nothing changes in the configuration, the routes or the Twig functions.
