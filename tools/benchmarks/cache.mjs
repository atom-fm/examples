import assert from "node:assert/strict";
import { execFileSync } from "node:child_process";
import { basename, join } from "node:path";
import { existsSync, readFileSync, readdirSync, statSync, unlinkSync } from "node:fs";

// Build caches outside timed requests. The runner owns a unique temporary directory per server.
export function prepareCache(app, profile, cwd, dir, env, php, flags) {
    const production = profile === "production";
    const files = [];
    const cleanup = () => {
        for (const path of files) if (existsSync(path)) unlinkSync(path);
    };
    const execute = (...args) => execFileSync(php, [...flags, ...args], { cwd, env, windowsHide: true });
    let verify = () => {};
    env.ATOM_PAGE_CACHE_DIR = "";
    try {
        if (app === "laravel") {
            // Relative paths work with Laravel's cache path normalization on Windows too.
            const paths = ["routes", "config"].map(key => "bootstrap/cache/" + basename(dir) + "-" + key + ".php");
            [env.APP_ROUTES_CACHE, env.APP_CONFIG_CACHE] = paths;
            files.push(...paths.map(path => join(cwd, path)));
            if (production) {
                execute("artisan", "config:cache");
                execute("artisan", "route:cache");
                assert(readFileSync(files[0], "utf8").includes("atomPage"), "Missing Laravel page routes");
                assert(statSync(files[1]).size > 0, "Missing Laravel configuration");
            }
        } else if (app === "atom") {
            const path = join(cwd, "storage/page-routes.php");
            assert(!existsSync(path), "Move the existing Atom route cache aside before benchmarking: " + path);
            if (production) {
                files.push(path);
                execute("-r", String.raw`require 'vendor/autoload.php';
                    $app = new App\Application();
                    $app->initialize();
                    (new Atom\Page\PageRouteCache())->build($app->getPages(), $app->getPaths());`);
                assert(readFileSync(path, "utf8").includes("ProductsPage"), "Missing Atom page routes");
            }
        } else if (app === "symfony") {
            verify = () => assert(readFileSync(join(cwd, "var/cache/prod/url_matching_routes.php"), "utf8")
                .includes("atom.page_controller."), "Symfony production matcher is missing Atom routes");
        } else if (production) {
            env.ATOM_PAGE_CACHE_DIR = dir;
            verify = () => {
                const file = readdirSync(dir).find(name => /^atom-pages-.*\.json$/.test(name));
                assert(file, app + " did not build a page cache. Install cache-aware versions of Page and the adapter.");
                const { plans } = JSON.parse(readFileSync(join(dir, file), "utf8"));
                assert(plans.some(plan => plan.descriptor.path === "/products"), "Missing compiled catalogue route");
                const stamp = statSync(join(dir, file)).mtimeMs;
                return () => assert.equal(statSync(join(dir, file)).mtimeMs, stamp, app + " rebuilt routes during measurement");
            };
        }
        return { verify, cleanup };
    } catch (error) {
        cleanup();
        throw error;
    }
}
