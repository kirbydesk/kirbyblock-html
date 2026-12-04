# Kirbyblock HTML
An HTML block for Kirby's PageWizard: code that goes into the page as it is – e.g. an embed or a script that shows its content where the block stands (a cookie list in the imprint). The panel shows the code as text and never runs it. Spacing and width in the grid as with every block.

Its fields are types of their own (`pwhtmlcode`, `pwhtmllabel`): the Content Wizard writes no code into the block, the Translate Wizard does not translate it.

## Modify

**Override snippet:**
- Stub file: `site/snippets/blocks/_pwhtml.php` (inactive)
- Remove underscore to activate: `pwhtml.php` (active, replaces plugin snippet)

## Tech Note

- `.kirbyup` → Triggers automatic build via KirbyUp
- `.stub` → Generates underscore copies for customization
