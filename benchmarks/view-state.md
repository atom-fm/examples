# Atom view state

Framework v0.8.0 / Page v1.6.0 / PHP 8.4.5 / production
win32 / AMD Ryzen 7 5700X 8-Core Processor / SQLite 3.46.0 / Node v22.17.0 / OPcache on
4 rounds x 12 measured cycles per configuration / 16 warmups per round
History limits of 32 snapshots and 1048576 bytes.

| JSON KiB | Mode | Cycle ms | p95 ms | List | Edit | Invalid | Save | Token B | Session file B | Snapshots |
|---:|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| 1 | Signed page | 30.24 | 76.61 | 8.35 | 6.16 | 6.32 | 7.36 | 1413 | 144 | 0 |
| 1 | Encrypted page | 28.28 | 49.24 | 7.91 | 5.93 | 5.96 | 6.81 | 1406 | 144 | 0 |
| 1 | Session | 33.90 | 48.91 | 9.61 | 5.81 | 8.75 | 9.17 | 51 | 48140 | 32 |
| 1 | Encrypted session | 37.25 | 64.23 | 10.02 | 6.12 | 9.22 | 10.03 | 51 | 49420 | 32 |
| 8 | Signed page | 29.85 | 47.79 | 8.20 | 6.15 | 6.54 | 7.30 | 10970 | 144 | 0 |
| 8 | Encrypted page | 30.65 | 46.63 | 8.32 | 6.27 | 6.56 | 7.82 | 10963 | 144 | 0 |
| 8 | Session | 45.01 | 104.20 | 10.39 | 6.16 | 9.28 | 13.81 | 51 | 353996 | 32 |
| 8 | Encrypted session | 39.24 | 78.43 | 10.90 | 6.35 | 9.50 | 10.87 | 51 | 355276 | 32 |
| 32 | Signed page | 37.06 | 60.46 | 8.46 | 6.64 | 8.19 | 10.10 | 43738 | 144 | 0 |
| 32 | Encrypted page | 35.79 | 81.62 | 8.29 | 6.67 | 8.34 | 11.40 | 43731 | 144 | 0 |
| 32 | Session | 36.96 | 48.98 | 10.06 | 6.45 | 9.28 | 9.95 | 51 | 1008147 | 23 |
| 32 | Encrypted session | 40.23 | 68.79 | 10.06 | 6.38 | 9.56 | 10.42 | 51 | 1009067 | 23 |
| 128 | Signed page | 40.44 | 89.78 | 8.38 | 8.38 | 11.39 | 12.12 | 174810 | 144 | 0 |
| 128 | Encrypted page | 39.34 | 65.43 | 8.19 | 8.20 | 11.09 | 10.03 | 174803 | 144 | 0 |
| 128 | Session | 36.96 | 197.44 | 9.44 | 6.23 | 8.94 | 10.87 | 51 | 874661 | 5 |
| 128 | Encrypted session | 37.27 | 73.74 | 9.96 | 6.55 | 9.57 | 10.17 | 51 | 874861 | 5 |

Timings show median milliseconds except for the p95 column. Storage columns show maximum bytes or counts across rounds.

[Methodology and rerun instructions](README.md#view-state)

At 128 KiB, both session modes retained five snapshots with a 51-byte browser reference.
The encrypted page token was seven bytes smaller than the signed token.
Plain sessions had a 36.96 ms median and a 197.44 ms p95 at this size.
Round timings varied considerably, so small differences in medians are inconclusive.
This local run excludes browser rendering and remote network transfer.
