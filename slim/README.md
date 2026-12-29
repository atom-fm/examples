# Field Notes with Slim 4

This example uses [atom-fm/slim](https://packagist.org/packages/atom-fm/slim). Use PHP 8.4 with Intl and Mbstring, and Composer 2.

```sh
composer install
composer demo
```

Open [Field Notes](http://127.0.0.1:8080/). Try a two-character note to trigger validation, then save a longer note and open the archive. Reload to check that the note persists.

Data lives in your browser session. Use a private window for a fresh session. Stop the server with Ctrl+C.

## Follow a request

Start with the [page](app/Pages/FieldNotesPage.php) and the [template](app/Views/FieldNotes.atom.html). The framework handles routing and sessions. Atom Pages invokes the form action, and Atom Client uses MorphDOM to update the page.

The [browser suite](https://github.com/atom-fm/examples/tree/main/tests) also exercises nested state and session isolation.
