# Silon Toolkit

Silon Oy:n WordPress-sivustojen yhteinen mu-plugin. Yksi PHP-tiedosto per ominaisuus; tiedoston
alun docblock kertoo, mitä ominaisuus tekee.

## Asennus

Composer-riippuvuutena sivuston `composer.json`:ssa:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "git@github.com:Silon-Oy/silon-toolkit.git"
        }
    ],
    "require": {
        "silon-oy/silon-toolkit": "dev-main"
    }
}
```

Ympäristökohtaiset ominaisuudet edellyttävät `WP_ENVIRONMENT_TYPE`-vakiota sivuston
`wp-config.php`:ssä.

Koodityylin tarkistus ja korjaus: `composer lint`, `composer lint-all` ja `composer lint-fix`.
