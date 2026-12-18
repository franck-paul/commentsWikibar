# Changelog

## 9.4 — 2026-12-18

- Add dirty form monitoring (backend)

## 9.1, 9.2, 9.3 — 2026-12-14

- Multiple field management, backward compatible with current 3rd party modules
- New behavior 'commentsWikibarFields' to add more field
- Fix a typo in bootstrap.js

## 9.0 — 2026-11-08

- Cope with RTL
- Use Html/Form/Note rather than Para when it is applicable
- use ariaHidden() method - 2.40+
- Enforces some verification before registering module

## 8.0 — 2026-08-03

- Use App::url()-&gt;isType() where it is relevant
- Avoid using magic methods for user preferences and blog settings (2.39+)
- fav Icon
- Review icon colors (DC 2.39+)

## 7.7 — 2026-04-10

- DA -&gt; DC

## 7.6 — 2025-12-29

- Cope only with known URL types, others must registered theirs by using the initCommentsWikibar behavior

## 7.5 — 2025-12-29

- Allow Discussion URL

## 7.4 — 2025-12-29

- Add an helper method to use the wikibar on a field different than usual c_content (of comment)

## 7.3.1 — 2025-11-15

- Cope with disabled element (from config), fix #21

## 7.3 — 2025-10-07

- Use groups (format, br, block, link) for grouping buttons

## 7.2 — 2025-09-30

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 7.1 — 2025-09-22

- Use backend services rather than static calls

## 7.0 — 2025-09-07

- DC 2.36 compliance

## 6.16.2 — 2025-07-12

- Fix tooltip vertical position

## 6.16.1 — 2025-07-03

- URL is not required for inline quote

## 6.16 — 2025-07-01

- Use button title if no title is given
- Add dialog title for inline quote, foreign text and link

## 6.15 — 2025-06-30

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 6.14 — 2025-06-30

- Give back focus to button if dialog is canceled

## 6.13 — 2025-06-30

- Use .field rather than .fieldset for each paragraph containing a field in dialog Align right buttons (cancel, confirm) in dialog

## 6.12 — 2025-06-30

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 6.11 — 2025-06-29

- Use dialog for cite button

## 6.10 — 2025-06-27

- No need to have an empty choice at top for foreign text language selector

## 6.9 — 2025-06-27

- Factorize js???Dialog methods in a new jsDialog one.

## 6.8 — 2025-06-25

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 6.7 — 2025-06-25

- Language selector review (foreign text and links)

## 6.6 — 2025-06-24

- Fix caret position depending on current selection (none or not empty)

## 6.5 — 2025-06-24

- Cope with link title (wiki), link hreflang (markdown)

## 6.4 — 2025-05-24

- Add little CSS hack when used in combination with the a11yConfig plugin and contrast is enforced/inverted, closes #3

## 6.3.1 — 2025-05-13

- Fix icons display in settings page

## 6.3 — 2025-05-08

- Review CSS, now compatible with light/dark theme No more colors in SVG (now used as monochrome masks)

## 6.2 — 2025-05-05

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 6.1 — 2025-05-05

- Use Span(…) rather than Text('span', …) or Para(null, 'span')

## 6.0 — 2025-05-04

- Use Helper\Html\Form\Span rather than Text('span',…)

## 5.8 — 2025-04-09

- Color/look review, also take care of color scheme

## 5.7 — 2025-03-24

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.6 — 2025-03-24

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.5 — 2025-03-23

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.4 — 2024-09-11

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.3 — 2024-04-09

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.2 — 2024-01-09

- No more use space between buttons, use flex for layout

## 5.1 — 2023-10-27

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 5.0 — 2023-10-24

- Use instanced item constants rather than interface ones
- 2.28 compliance

## 4.0 — 2023-08-23

- Dotclear 2.27 compliance, PHP 8.1+

## 3.1.1 — 2023-06-27

- Add local static $init variable

## 3.1 — 2023-06-20

- Use dcCore::app()-&gt;adminurl-&gt;redirect() rather than Http::redirect()

## 3.0.2 — 2023-06-12

- Don't do things in frontend if plugin disabled

## 3.0.1 — 2023-06-03

- Add recommended tip for advanced options, closes #12
- Fix options not taken into account, addresses #12

## 3.0 — 2023-05-24

- Switch to namespace
- Prepare 2.26
- No more need of addNamespace()

## 2.0 — 2022-11-28

- Avoid notice on new installation

## 1.16 — 2022-11-21

- 2.24 compliance

## 1.15 — 2022-08-15

- Rebuild script
- Revert "Review CSS of toolbar"
- Review CSS of toolbar

## 1.14 — 2022-02-16

- New SVG icons
- Code refactoring (js prototype to class)
- Update default branch in _define.php for alternative repository
- Add alternative repository

## 1.13 — 2020-09-10

- Use dotclear methods rather than obsolete functions

## 1.12.4 — 2020-05-25

- Remove unecessary CSS rules, closes #9

## 1.12.3 — 2020-05-10

- Fix minimum core version to 2.15, closes #8
- Revert "Fix minimum core version to 2.15"
- Fix minimum core version to 2.15
- Add build.sh command to minify all js/css assets Add README.md Add GPL-v2 license file

## 1.12.2 — 2020-05-09

- Add mention about Markdown syntax if it's installed - Thank's Luce for this suggestion

## 1.12.1 — 2020-05-08

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 1.12 — 2020-05-04

- Code refactoring, embed js objects in dotclear common object, fix optional link title in markdown mode
- Remove globally exposed commentTb, remove support of IE9 (attachEvent)

## 1.11 — 2020-04-28

- fixed position of the tooltips after a window resize
- Remove sprite version of background image, textarea resizer, no more inline JS
- Switch buttons background image from PNG to SVG
- bug fixes: outline on tooltips on Chrome mac, positioning of the tooltips on small screens.
- fixed the bug where on iOS the tooltip was also read by VO after reading the button
- management of the escape key to hide all tooltips should be available on all the page, not only on focused buttons
- cleaned up css drop shadows on tooltips
- aria-hidden on spacers in the toolbar. They were focusable by VoiceOver on MacOS Mojave
- Autres correctifs et améliorations.

## 1.8 — 2014-12-31

- PO update
- way to default
- Add Markdown support
- no more maintained
- Ajout "Inline quote"

## 1.7.1 — 2013-11-28

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 1.7 — 2013-10-15

- new _define.php
- Cope with new favorites system
- new icons and fav
- Cope with new breadcrumb
- No more $GLOBALS at top level, and various
- 2.6 compliance
- various (next release will be 1.7)
- Cosmetic fix

## 1.6 — 2013-03-16

- Version 1.6
- harmonize &lt;label&gt;&lt;/label&gt; in forms
- Now uses core message function (dcPage::message)
- Add missing files
- Revert to original name and desc in define.php of plugins. Localized versions are not required here.

## 1.5 — 2012-04-04

- Add options to activate or desactivate each group of buttons

## 1.4 — 2012-03-22

- Ajout d'une option pour désactiver le texte préformaté (pre)
- Optimisation des images PNG (via http://www.smushit.com/ysmush.it/), merci Ombre (Patidou)

## 1.3 — 2012-03-13

- Fix URL control
- Add BR, PRE and BLOCKQUOTE to comments Wikibar
- Reformat JS source
- Import actual 1.1-RC1

## 1.2 — 2012-03-09

- Version de maintenance, sans changement fonctionnel notable relevé dans l’historique.

## 1.1-RC1 — 2014-10-27

- PO update
- way to default
- Add Markdown support
- new _define.php
- Cope with new favorites system
- new icons and fav
- Cope with new breadcrumb
- No more $GLOBALS at top level, and various
- Autres correctifs et améliorations.
