# Changelog

## [3.0.0]

Doctrine is the site's choice: the bundle requires no Doctrine package and runs on omnibridge/eloquent as on
omnibridge/doctrine (omnisense/omnibase 7.2, omnibridge/symfony 3.2).

### Changed

- The back office's actions are pages of their own (omnipack/admin 2.2's `#[CrudAction]`, required):
  `Controller\Admin\Scholar\Sync` and `Publication\Approve`, `Reject` (`DecidesPublication`), each with the services
  it uses. `ScholarCrudController::setScholarServices()` is gone. Routes, addresses, tokens and permissions unchanged.
- `doctrine/orm`, `doctrine/doctrine-bundle` and `symfony/doctrine-bridge` leave `require` (they stay in
  `require-dev` for the Doctrine half of the suite). A site on Doctrine requires them itself, with
  `omnibridge/doctrine`; one on Eloquent requires `omnibridge/eloquent`. `doctrine/collections` (the entities'
  collections, no ORM) is required; `omnisense/omnibase` `^7.2`, `omnibridge/symfony` `^3.2`.
- `Theme`'s uniqueness is `Base\Validator\Constraints\UniqueEntity` in place of Symfony's; the pages' reads catch
  `Base\Database\Exception\TableNotFound` alone (DBAL's exception no longer named).
- Tested without Doctrine: `tests/WithoutDoctrineTest` boots the bundle on `Base\Testing\PackageKernel`, Doctrine's
  namespaces absent, makes the schema with `omnibridge:schema:create` and writes and reads through its repositories.

## 2.0.0

omnibase/scholar: a researcher's publications and CV, synchronised from the scholarly registries (omnisense/omnischolar), by theme and type - on omnisense/omnibase 7.0's agnostic repositories (the finder language), any persistence behind them.
