# Catalogue performance tools

Use these tools to check for regressions and tune the framework integrations. Run commands from the repository root. Keep measurements local.

Use a full checkout with PHP 8.4, OPcache, PDO SQLite, Intl, Mbstring, Composer 2 and Node 22. Run Composer install in each of the seven app directories with its checked-in lockfile. Keep the local catalogue package in place. Stop other workloads before measuring.

Use the same Composer settings for every app. Run `composer dump-autoload -o --no-plugins --no-scripts` in each app directory before timing. On Windows with a batch wrapper, set `$env:PHP_BINARY = php -r "echo PHP_BINARY;"` in PowerShell.

## Profiles

Run both profiles from the repository root to compare them in one session.

```sh
node tools/benchmarks/run.mjs --profile=both
```

| App | Standard | Production |
| --- | --- | --- |
| Atom | Live page discovery | Native page route cache |
| Yii 1, Yii 2, Yii 3, Slim | Live page discovery | Shared compiled page cache |
| Laravel | Live page discovery and configuration | Artisan route and configuration caches |
| Symfony | Compiled production container and router | Same, as a control |

The shared cache requires cache-aware versions of `atom-fm/page` and the four adapters. The runner checks for the cache after warmup and rejects a run if it is missing or rewritten during measurement. Native Atom uses its fixed `storage/page-routes.php` path. Use a dedicated checkout with no existing Atom route cache and no other servers running. The runner removes its temporary caches on exit. Laravel uses isolated cache paths for both profiles.

Use `--profile=standard` or `--profile=production` to run one profile. The optional positional arguments are measured cycles, rounds and warmup cycles. Defaults are `20 7 5`. A quick check is `node tools/benchmarks/run.mjs 1 1 1 --profile=both`. The runner alternates profile order within each round and writes `results-standard.json` and `results-production.json` in the benchmark directory. To reprint the comparison, run

```sh
node tools/benchmarks/report.mjs tools/benchmarks/results-production.json tools/benchmarks/results-standard.json
```

Omitting the profile retains the original standard command and output path, `tools/benchmarks/results.json`.

## Workload

Each round starts a separate PHP development server per application on loopback with a fresh temporary SQLite database and a new cookie jar. Only one server and one request run at a time. Each round shifts the starting app by three positions. In seven rounds each app occupies each position once. The runner requests production mode, disables debug, enables CLI OPcache and disables JIT. Cache preparation and warmup are excluded from the timings.

Each cycle uses nine sample products. It measures the following in order.

1. List products with GET /products. Check the two newest products, the edit link and the current price.
2. Open GET /products/9/edit. Check the price and read the CSRF token.
3. Submit an invalid price to the edit URL. Require 422, the retained input and validation markup.
4. Submit a valid edit using the returned token. Alternate between 12.03 and 17.49, requiring a 303 redirect to /products.
5. Follow the redirect outside the timings to verify the saved price and consume the flash message.

Timing covers opening a new HTTP connection through receiving the last body byte. The client sends URL-encoded form data and retains session cookies. Startup, warmups, response assertions, assets, browser scripting and MorphDOM are excluded. Any failed check stops the run. A cycle total is the sum of its four measured requests. P95 uses nearest rank.

These numbers compare these particular examples under serial local requests. They include framework bootstrap, middleware, validation, templates, session handling and SQLite. They do not isolate framework overhead or predict throughput with concurrent production workers. Compare several runs on the same machine before drawing conclusions from small differences.

## View state

Run from the examples repository root with PHP OpenSSL, OPcache, PDO SQLite,
Mbstring, Composer 2 and Node 22. Only the native Atom example needs dependencies.

```sh
composer install --working-dir=atom --prefer-dist --optimize-autoloader
node tools/benchmarks/view-state.mjs
```

The runner checks installed Framework and Page archives against `atom/composer.lock`,
copies the installed app to a temporary directory and adds the [draft fixture](ViewState.php)
to the copied product form. It rebuilds the optimized autoloader there. The example
source, its route cache and the user's database stay untouched.

Each production run compares signed pages, encrypted pages, plain sessions and
encrypted sessions at 1, 8, 32 and 128 KiB of JSON. A padded ASCII field controls
the size. The edit response supplies a snapshot for the invalid submission and
the validation response supplies the next snapshot for the save. Both POSTs must
restore the expected revision and size. The final GET verifies the database outside
the timed cycle.

The default is `node tools/benchmarks/view-state.mjs 12 4 16`. Arguments are measured
cycles, rounds and warmup cycles. Each round rotates the modes and sizes. Each
combination starts a fresh server with a random application key, isolated SQLite
database and file session. At least 16 warmups allow two snapshots per cycle to
fill the 32-entry history. The 1 MiB history budget may evict older entries sooner.

The command prints a Markdown table and saves the latest successful run in
`tools/benchmarks/view-state.json` (ignored by Git). Copy the file before running again
to preserve a baseline. Regenerate a report without rerunning the workload with
`node tools/benchmarks/view-state-report.mjs` or pass a saved JSON path.

Request columns show median milliseconds. Cycle median and nearest-rank p95 use
the sum of four HTTP timings per cycle. Token bytes measure one snapshot reference
or payload. Session bytes include the entire PHP session file. File size and
snapshot count are sampled after the last cycle of each round. The report shows
the maximum storage values across rounds. Local HTTP timings exclude browser
rendering and network throttling.

## Lifecycle profiling

To keep temporary files on the checkout drive, set TEMP and TMP on Windows or TMPDIR on Unix to a writable directory on that drive before starting Node.

To compare native Atom and Yii 2, install both apps normally from their lockfiles, without an optimized autoloader. Use the same PHP and Node setup as above, including the PHP_BINARY setting for Windows wrappers. Composer must be on PATH. Run these commands from the examples root.

```sh
node tools/benchmarks/profile.mjs 12 6 4
node tools/benchmarks/profile-report.mjs
```

The arguments are measured cycles, rounds and warmup cycles. Six rounds balance mode order and app order. The profiler makes disposable copies of both installed applications, including their vendors and local catalogue package. It uses the same four HTTP requests, response checks and isolated SQLite setup as the seven-app benchmark. Neither the checkout nor its installed dependencies are patched. The copies are removed after the run.

- **Control** keeps the installed autoloader and code unchanged.
- **Trace** wraps selected PHP methods with monotonic timers in disposable copies. It records calls, PHP file counts and raw nanoseconds in `tools/benchmarks/profile.json`. Timers start just before the entry script loads Composer and stop after the application returns. This excludes PHP shutdown, including any deferred session writes. The HTTP measurement includes the extra trace output to disk. Trace timings are for attribution, not for speed rankings.
- **Optimized** runs `composer dump-autoload -o --no-plugins --no-scripts` on a separate copy without probes. Compare this mode with control to measure the effect of Composer's optimized classmap.

The probes subtract nested measured calls from parent stages. The Composer lookup timer covers `findFile`. Other autoload time includes Composer class loading and Yii's own autoloader. The template parser, renderer and PDO probes cover the same package methods in both applications. Framework-specific categories group different methods doing related work and may include uninstrumented calls. The diagnostic table shows inclusive timings and lookup counts separately. For example, component definition time already includes class loading. Do not add it to the autoload rows.

Local filesystem speed, path lengths, cache state and background work can change these results. Use comparisons within a run. Temporary copies can differ materially from the original checkout. The examples use the same environment as the seven-app benchmark (`APP_ENV=prod`). Native Atom accepts both `prod` and `production` for its route cache. Lifecycle profiling uses live route discovery.
