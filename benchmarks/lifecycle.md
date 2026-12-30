# Atom and Yii 2 lifecycle profile

AMD Ryzen 7 5700X 8-Core Processor, Windows, PHP 8.4.5, SQLite 3.46.0, OPcache on, JIT off.

6 rounds × 12 cycles per app and mode, 4 warmups per round. Median times in ms.

## Findings

The two apps tied on the catalogue list after optimizing Composer autoloading. For saves, the median gap narrowed from 4.63 ms to 1.45 ms. Yii 2 still won all six save rounds. Both apps returned the expected invalid form, redirect, persisted price and flash message in every cycle.

Component loading is the first place to investigate. In the Atom example, [Application::modules](../atom/app/Application.php) calls Components::definitions during startup. ComponentSet checks every class with is_a and autoload enabled. On a save this triggered 124 Composer lookups despite returning a redirect. Yii 2 builds the set in AtomViewRenderer::init when rendering a view, so it skipped that work. The parser and renderer were close on the list, and both SQLite writes took about 2 ms.

Test deferring component registration until a renderer is requested, keeping asset routes registered and preserving validation of component definitions. Measure that change with optimized autoloading. The trace measures the original loader, so component setup time cannot be treated as the amount saved after optimization. Page discovery and DI are secondary candidates.

## Setup

Both apps were copied to disposable directories on the checkout drive. For this run, TEMP and TMP pointed to an empty directory under dist on that drive. A separate run using the Windows system temp directory produced much higher control times (Atom and Yii 2 list 24.26 and 17.40 ms, save 24.73 and 8.67 ms). Optimized classmaps narrowed the gap in both locations. Use the checkout-drive numbers below for comparison with the [seven-app baseline](comparison.md). Neither run measures production concurrency.

## HTTP latency

| Request | App | Control | With probes | Optimized autoload | Reduction vs control |
| --- | ---: | ---: | ---: | ---: | ---: |
| list | atom | 9.64 | 11.10 | 5.97 | 38% |
| list | yii2 | 7.56 | 9.36 | 5.98 | 21% |
| edit | atom | 9.50 | 11.20 | 5.72 | 40% |
| edit | yii2 | 7.21 | 9.18 | 5.55 | 23% |
| invalid | atom | 9.92 | 12.01 | 6.27 | 37% |
| invalid | yii2 | 7.66 | 9.15 | 5.84 | 24% |
| save | atom | 9.82 | 11.68 | 6.30 | 36% |
| save | yii2 | 5.19 | 6.25 | 4.85 | 7% |

## Paired differences by round

Atom median minus Yii 2 median in each round, in ms. Positive values mean Atom took longer.

| Request | Mode | 1 | 2 | 3 | 4 | 5 | 6 |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: |
| list | control | 2.85 | 2.03 | 1.97 | 2.16 | 2.71 | 0.92 |
| list | optimized | 0.50 | -0.04 | 0.23 | 0.49 | -0.85 | -0.10 |
| save | control | 5.42 | 4.88 | 3.86 | 4.93 | 4.94 | 4.41 |
| save | optimized | 1.88 | 0.76 | 1.51 | 1.58 | 0.57 | 1.58 |

## Inside PHP, excluding nested probes

| Stage | Atom list | Yii 2 list | Atom save | Yii 2 save |
| --- | ---: | ---: | ---: | ---: |
| Composer file lookup | 3.37 | 1.71 | 3.55 | 0.36 |
| Other autoload work | 0.97 | 0.99 | 0.97 | 0.40 |
| Application construction and boot | 0.47 | 0.18 | 0.48 | 0.18 |
| Component setup | 0.40 | 0.55 | 0.41 | 0.00 |
| Page route registration | 0.50 | 0.00 | 0.51 | 0.00 |
| Dependency resolution | 0.66 | 0.29 | 0.57 | 0.28 |
| Page setup and binding | 0.05 | 0.16 | 0.13 | 0.15 |
| Template parsing | 1.00 | 1.03 | 0.00 | 0.00 |
| View rendering | 1.07 | 1.11 | 0.00 | 0.00 |
| Other template and layout work | 0.18 | 0.75 | 0.00 | 0.00 |
| Action and result handling | 0.00 | 0.00 | 0.17 | 0.11 |
| Validation | 0.00 | 0.00 | 0.05 | 0.09 |
| SQLite open and schema check | 0.22 | 0.22 | 0.38 | 0.24 |
| SQLite reads | 0.07 | 0.10 | 0.04 | 0.04 |
| SQLite write | 0.00 | 0.00 | 2.13 | 2.19 |
| Session methods | 0.24 | 0.09 | 0.23 | 0.09 |
| Request handling and response | 0.31 | 0.23 | 0.38 | 0.30 |
| Total inside entry script | 9.63 | 7.73 | 10.16 | 4.62 |

## Diagnostic counters and inclusive timings

| Metric | Atom list | Yii 2 list | Atom save | Yii 2 save |
| --- | ---: | ---: | ---: | ---: |
| PHP files included | 309 | 252 | 300 | 96 |
| Composer lookup calls | 315 | 203 | 283 | 28 |
| Lookups in component definitions | 124 | 124 | 124 | 0 |
| Component definitions including loading | 1.41 | 1.60 | 1.43 | 0.00 |
| Component definitions loading only | 1.25 | 1.37 | 1.27 | 0.00 |
| Autoload inside dependency resolution | 1.01 | 0.20 | 0.97 | 0.17 |
| Page registration including loading | 0.92 | 0.00 | 0.94 | 0.00 |

Zeros include stages with no matching probe. Stage medians do not sum to the median total. Diagnostic timings overlap the stage table. See [methodology](README.md#lifecycle-profiling).
