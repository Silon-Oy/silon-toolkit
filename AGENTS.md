# Silon Toolkit

Silon Oy:n WordPress-sivustojen yhteinen mu-plugin, joka asennetaan jokaiselle sivustolle
Composerin kautta (asennus: `README.md`).

## Languages

- Code and comments: English
- Commit messages: English
- PR descriptions: Finnish
- Issue comments: Finnish
- Documentation: Finnish
- Plans: Finnish

## Arkkitehtuuri ja konventiot

- MU-plugin: latautuu automaattisesti ennen tavallisia plugineja. Juuren `silon-toolkit.php`
  lataa kaikki saman hakemiston PHP-tiedostot `glob()`-kutsulla, joten uusi ominaisuus on uusi
  tiedosto ilman erillistä rekisteröintiä.
- Jokainen ominaisuus omassa tiedostossaan, ei monoliittiluokkaa. Tiedoston alussa docblock, joka
  kuvaa, mitä ominaisuus tekee, ja ABSPATH-tarkistus.
- Staattiset luokat ilman instantiointia (`Class::init()`). Namespace `SilonToolkit`, kun luokkia
  tarvitaan.
- Ympäristökohtaiset ominaisuudet ovat ehdollisia `wp_get_environment_type()`-kutsun perusteella
  (edellyttää `WP_ENVIRONMENT_TYPE`-vakion sivuston `wp-config.php`:ssä).
- Ei tietokantamuutoksia: option-arvot ylikirjoitetaan `pre_option_*`-filttereillä.
