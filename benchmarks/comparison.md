# Catalogue HTTP benchmark

Windows, AMD Ryzen 7 5700X 8-Core Processor. PHP 8.4.5, OPcache enabled, JIT off, SQLite 3.46.0, Node v22.17.0.

7 rounds, 5 warmup cycles and 20 measured cycles per round per app. Times in milliseconds, lower is faster.

[Methodology and rerun instructions](README.md) � [Examples revision](https://github.com/atom-fm/examples/commit/6a5b26e95172e8958151937d2afb1d58a4731c02)

## What stood out

- Yii 2 had the lowest median total. Yii 1 and Slim finished within 1.4 ms of it. Slim had the lowest p95 total.
- Symfony and Atom differed by 0.94 ms at the median. Atom was faster in three rounds and Symfony in four. Symfony had a lower p95 in this run.
- Comparing Atom with Yii 2, saving showed the largest median difference (4.70 ms). Profiling the save path would help explain the gap.
- These measurements cover local HTTP requests on the PHP development server with one client. They exclude browser rendering, JavaScript, warmups and the verification requests. The seven examples include their own middleware and session handling.

## Median request latency and four-request totals

| Framework | List | Edit | Invalid | Save | Median total | P95 total | Relative to Atom |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Yii 2 | 6.86 | 6.53 | 6.89 | 5.51 | 26.29 | 41.45 | 0.68× |
| Yii 1 | 7.54 | 7.03 | 7.17 | 5.06 | 26.91 | 45.23 | 0.70× |
| Slim | 6.89 | 6.62 | 6.71 | 7.30 | 27.67 | 38.76 | 0.72× |
| Symfony | 9.04 | 8.78 | 9.43 | 10.33 | 37.74 | 50.63 | 0.98× |
| Atom | 9.01 | 8.98 | 9.86 | 10.21 | 38.68 | 65.13 | 1.00× |
| Yii 3 | 11.27 | 10.96 | 11.47 | 12.03 | 46.09 | 66.60 | 1.19× |
| Laravel | 17.94 | 17.79 | 17.84 | 17.19 | 71.28 | 116.43 | 1.84× |

Totals sum the four timed requests within each cycle before calculating percentiles. The redirect follow-up is excluded.

## P95 request latency

| Framework | List | Edit | Invalid | Save |
| --- | ---: | ---: | ---: | ---: |
| Yii 2 | 11.41 | 10.06 | 11.24 | 8.15 |
| Yii 1 | 13.14 | 12.12 | 12.56 | 7.23 |
| Slim | 9.88 | 9.68 | 10.47 | 10.23 |
| Symfony | 12.62 | 13.09 | 13.08 | 13.83 |
| Atom | 15.51 | 15.05 | 17.04 | 16.28 |
| Yii 3 | 16.71 | 16.79 | 17.41 | 16.93 |
| Laravel | 30.51 | 30.42 | 28.90 | 26.75 |

## Median total by round

| Framework | 1 | 2 | 3 | 4 | 5 | 6 | 7 |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Yii 2 | 38.28 | 26.54 | 23.70 | 26.12 | 24.67 | 28.02 | 25.82 |
| Yii 1 | 32.06 | 27.93 | 25.42 | 24.54 | 26.01 | 28.03 | 44.91 |
| Slim | 25.04 | 26.80 | 25.93 | 28.92 | 26.82 | 34.73 | 32.94 |
| Symfony | 42.64 | 35.10 | 36.56 | 36.11 | 36.57 | 42.43 | 45.36 |
| Atom | 56.22 | 38.38 | 33.05 | 33.63 | 36.31 | 44.78 | 52.09 |
| Yii 3 | 49.93 | 42.15 | 44.26 | 44.22 | 44.03 | 50.87 | 59.94 |
| Laravel | 72.66 | 67.89 | 68.67 | 69.22 | 69.41 | 83.21 | 100.33 |
