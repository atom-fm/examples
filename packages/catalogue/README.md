# Example catalogue

A local Composer package for the seven examples. No Packagist registration is needed. The package provides a plain PHP product model, price conversion, PDO storage, browsing actions, URI binding and Atom templates. The host supplies the CatalogueLayout component, save and delete actions, validation and routing.

Run Composer in an example directory. Composer links this package when supported. If Composer mirrored it instead, run `composer reinstall atom-fm/example-catalogue` after changing its files.

Each host owns its database in `storage/catalogue.sqlite`. Set `CATALOGUE_DATABASE` to override that path. The schema is applied only when the product table does not exist.
