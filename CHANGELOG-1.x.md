1.6.1
-----

* Fix AssetMapper detection with Symfony 8.2, where AssetMapper ships its own bundle

1.6.0
-----

* Allow multiple targets, whose values are joined using a dash
* The Stimulus controller `target` value has been replaced by `targets` (array of field IDs); update your form theme
  if you overrode the `leapt_slug_widget` block

1.5.0
-----

* Allow Stimulus bundle v3

1.4.0
-----

* Allow trigger from a select field
* Test against PHP 8.4 & 8.5
* Allow Symfony 8

1.3.0
-----

* Allow Symfony 7
* Drop support for Symfony < 6.4
* Add a default stylesheet to render readonly inputs with a gray background

1.2.0
-----

* Add importmap config for AssetMapper

1.1.0
-----

* Customizable icons
* Require Stimulus bundle

1.0.0
-----

First stable release.
