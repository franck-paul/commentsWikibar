# commentsWikibar

[![Release](https://img.shields.io/github/v/release/franck-paul/commentsWikibar)](https://github.com/franck-paul/commentsWikibar/releases)
[![Date](https://img.shields.io/github/release-date/franck-paul/commentsWikibar)](https://github.com/franck-paul/commentsWikibar/releases)
[![Issues](https://img.shields.io/github/issues/franck-paul/commentsWikibar)](https://github.com/franck-paul/commentsWikibar/issues)
[![License](https://img.shields.io/github/license/franck-paul/commentsWikibar)](https://github.com/franck-paul/commentsWikibar/blob/main/LICENSE)

## Présentation

Ajoute une barre d’outils de mise en forme au formulaire de commentaire lorsque la syntaxe wiki de Dotclear est utilisée (et Markdown si cette syntaxe est installée et sélectionnée).

Remarque : la syntaxe Markdown est également prise en charge si le plugin correspondant est installé et sélectionné pour les commentaires publics.

## Types d’URL supplémentaires

Le plugin prend en charge les URL standard des billets et des pages. Pour ajouter d’autres contextes, utilisez le comportement `initCommentsWikibar` et ajoutez le type d’URL voulu au paramètre fourni.

Exemple pour ajouter le type d’URL `Entry` :

```php
/**
 * @param  ArrayObject<array-key, string> $supported_modes
 */
public static function initCommentsWikibar(ArrayObject $supported_modes): string
{
    $supported_modes->append('Entry');

    return '';
}
```

## Assistance

[Github](https://github.com/franck-paul/commentsWikibar)

## Traduction

[Transifex](https://www.transifex.com/open-time/commentswikibar-dotclear-2-plugin/)
