<?php

declare(strict_types=1);

// Insert balanced probes around named methods without rewriting expressions or return values.
function instrument(string $file, array $methods): void
{
    $tokens = PhpToken::tokenize(file_get_contents($file), TOKEN_PARSE);
    $edits = [];
    foreach ($tokens as $i => $token) {
        if ($token->id !== T_FUNCTION) {
            continue;
        }
        $name = $tokens[$i + 2]->text;
        if (!isset($methods[$name])) {
            continue;
        }
        $tag = $methods[$name];
        unset($methods[$name]);
        while ($tokens[$i]->text !== "{") {
            ++$i;
        }
        $edits[$i] = '{ \BenchTrace::enter("' . $tag . '"); try {';
        $depth = 1;
        while ($depth > 0) {
            $t = $tokens[++$i];
            if ($t->is(["{", T_CURLY_OPEN, T_DOLLAR_OPEN_CURLY_BRACES])) {
                ++$depth;
            } elseif ($t->is("}")) {
                --$depth;
            }
        }
        $edits[$i] = '} finally { \BenchTrace::leave(); } }';
    }
    if ($methods) {
        throw new RuntimeException("Missing methods in $file: " . implode(", ", array_keys($methods)));
    }
    $source = "";
    foreach ($tokens as $i => $token) {
        $source .= $edits[$i] ?? $token->text;
    }
    file_put_contents($file, $source);
}

if (!is_file(".profile-copy") || !in_array($argv[1], ["atom", "yii2"], true)) {
    exit(1);
}
copy(__DIR__ . "/trace.php", "trace.php");
$entry = file_get_contents("public/index.php");
$entry = str_replace("declare(strict_types=1);", 'declare(strict_types=1); require dirname(__DIR__) . "/trace.php";', $entry);
file_put_contents("public/index.php", $entry . PHP_EOL . 'BenchTrace::finish();');

$lib = "vendor/atom-fm/";
instrument("vendor/composer/ClassLoader.php", ["loadClass" => "autoload", "findFile" => "lookup"]);
instrument($lib . "example-catalogue/src/Products.php", [
    "__construct" => "connect", "all" => "read", "find" => "read", "save" => "write",
]);
instrument($lib . "components/src/Components.php", ["definitions" => "definitions"]);
instrument($lib . "view/src/Parser/ViewParser.php", ["parse" => "parse", "parseFile" => "parse"]);
instrument($lib . "view/src/Render/ViewRenderer.php", ["render" => "render"]);
instrument($lib . "page/src/PageActionDispatcher.php", ["dispatch" => "action"]);
if ($argv[1] === "atom") {
    $dir = $lib . "framework/src/";
    instrument($dir . "Application.php", [
        "__construct" => "construct", "initialize" => "boot", "initializeConfiguration" => "config",
        "initializeServices" => "services", "registerApplicationHooks" => "hooks", "registerModules" => "modules",
        "registerComponents" => "components", "registerPages" => "pages", "runBootstrappers" => "providers",
        "handleRequest" => "dispatch", "addProfilerHeaders" => "headers", "finishResponse" => "emit",
        "saveSession" => "session",
    ]);
    instrument($dir . "Page/PageInitializer.php", ["create" => "page", "initialize" => "page"]);
    instrument($dir . "Page/PageInputHydrator.php", ["hydrateForms" => "bind", "hydrateProperties" => "bind"]);
    instrument($dir . "Page/Form.php", ["validate" => "validate"]);
    instrument($dir . "Page/PageRenderer.php", ["renderTemplate" => "template"]);
    instrument($dir . "Page/PageActionHandler.php", ["resolveResult" => "result"]);
    instrument($dir . "Session/NativeSession.php", ["start" => "session"]);
    instrument($lib . "di/src/Injector.php", ["resolve" => "di"]);
} else {
    $dir = "vendor/yiisoft/yii2/";
    instrument($dir . "BaseYii.php", ["autoload" => "autoload"]);
    instrument($dir . "base/Application.php", ["__construct" => "construct", "bootstrap" => "boot"]);
    instrument($dir . "web/Application.php", ["handleRequest" => "dispatch"]);
    instrument($dir . "web/Response.php", ["send" => "emit", "redirect" => "result"]);
    instrument($dir . "web/Session.php", ["open" => "session"]);
    instrument($dir . "base/Controller.php", ["render" => "template"]);
    instrument($dir . "di/Container.php", ["get" => "di"]);
    instrument($lib . "yii2/src/Form.php", ["validate" => "validate"]);
    instrument($lib . "yii2/src/AtomViewRenderer.php", ["init" => "components"]);
    instrument($lib . "page/src/BoundForm.php", ["bind" => "bind"]);
    instrument("src/Pages/ProductsPage.php", ["init" => "page"]);
    instrument("src/Pages/ProductFormPage.php", ["init" => "page"]);
}
