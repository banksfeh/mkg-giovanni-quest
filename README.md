# Giovanni's Return Quest · Guia MKG

Guia da quest **Giovanni's Return Quest** (PokeXGames) feito pelo clã **MKG**.

**Acesse:** https://banksfeh.github.io/mkg-giovanni-quest/

## Como editar

O site é feito em PHP puro:

- `includes/data.php`: todo o conteúdo do guia (clãs, times, duelos, recompensas)
- `index.php`: a página
- `assets/`: CSS, JS, fontes e imagens

Depois de mudar alguma coisa, gere o HTML estático e envie:

```bash
php build.php
git add -A && git commit -m "Atualiza guia" && git push
```

O GitHub Pages publica o `index.html` gerado. Para testar localmente, use o XAMPP (`http://localhost/mkg-geovani/`) ou `php -S localhost:8000`.

## Créditos

As informações vêm dos guias do Hyoo, das lives do MassRoon e do guia da comunidade. Os sprites são do PokéAPI, do pokesprite e do Pokémon Showdown. Pokémon e PokeXGames pertencem aos seus respectivos donos.
