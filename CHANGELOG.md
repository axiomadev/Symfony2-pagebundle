CHANGELOG
=========

* 5.2.1
  * Added Detail plugin for CKEditor 4
  * README.md: Declared usage of CKEditor 4

* 5.2.0
  * Improved translation

* 5.1.0
  * Supports Symfony 5.1+, Sonata Admin 4

* 2.0.3 (17.10.2015):
 * Fixed issue 8: separated base page classes into translatable and non-translatable.

* 2.0.1 (15.10.2015):

 * README.md: fixed example of AXIOMA Translatable validator annotation in custom page entity
 * README.md: added example of custom PageAdmin class

* 2.0.0 (13.10.2015):

 * Supports symfony 2.3, 2.7
 * Strict dependency on axioma/admin-bundle removed
 * Added option for using tabs in create/update form
 * All labels are now translatable for easy overriding
 * Bundle renamed to one form with others ("Axioma" added)
 * Validation for entities added
 * Readme updated


* 1.1.0 (2014-07-01):

 * d00455236: Fixed some i18n issues. Added translations.
 * 16e24f5bd: Added i18n support. A bit of code optimization/refactoring.
 * b05643052: Added "active" and "seoTitle" fields to the BasePage class (so updated the admin class too). Updated readme file. Added new option 'show_seo_fields' which toggles display of SEO fields in admin class.
 * f2294b321: Added missed important note for documentation.
 * 63389a99d: Done major refactoring (added bundle configuration options, added ability to extend Entity class - added MappedSuperclass, etc).
