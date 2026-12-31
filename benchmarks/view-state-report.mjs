import assert from "node:assert/strict";
import { readFileSync } from "node:fs";

const { metadata: m, rows } = JSON.parse(readFileSync(process.argv[2] ?? new URL("view-state.json", import.meta.url)));
const modes = { signed: "Signed page", encrypted: "Encrypted page", session: "Session", protected: "Encrypted session" };
const keys = ["list", "edit", "invalid", "save"];
function median(values) {
    const sorted = values.slice().sort((a, b) => a - b);
    return ((sorted[Math.floor((sorted.length - 1) / 2)] + sorted[Math.floor(sorted.length / 2)]) / 2).toFixed(2);
}
console.log("# Atom view state\n");
console.log("Framework", m["atom-fm/framework"], "/ Page", m["atom-fm/page"], "/ PHP", m.version, "/", m.profile);
console.log(m.platform, "/", m.cpu, "/ SQLite", m.sqlite, "/ Node", m.node, "/ OPcache", m.opcache ? "on" : "off");
console.log(m.rounds, "rounds x", m.cycles, "measured cycles per configuration /", m.warmup, "warmups per round");
console.log("History limits of", m.maxCount, "snapshots and", m.maxBytes, "bytes.\n");
assert.equal(rows.length, m.sizes.length * Object.keys(modes).length * m.rounds * m.cycles);
console.log("| JSON KiB | Mode | Cycle ms | p95 ms | List | Edit | Invalid | Save | Token B | Session file B | Snapshots |");
console.log("|---:|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|");
for (const size of m.sizes) {
    for (const [variant, name] of Object.entries(modes)) {
        const samples = rows.filter(x => x.size === size && x.variant === variant);
        for (let round = 1; round <= m.rounds; round++) {
            assert.equal(samples.filter(x => x.round === round).length, m.cycles, "Incomplete round");
        }
        const totals = samples.map(x => keys.reduce((acc, k) => acc + x[k], 0)).sort((a, b) => a - b);
        assert(totals.every(Number.isFinite));
        const p95 = totals[Math.ceil(totals.length * 0.95) - 1].toFixed(2);
        const phases = keys.map(k => median(samples.map(x => x[k])));
        const storage = ["bytes", "session", "count"].map(k => Math.max(...samples.map(x => x[k])));
        console.log("| " + [size, name, median(totals), p95, ...phases, ...storage].join(" | ") + " |");
    }
}

console.log("\nTimings show median milliseconds except for the p95 column. Storage columns show maximum bytes or counts across rounds.");
