import { readFileSync } from "node:fs";
import assert from "node:assert/strict";

const { metadata, rows } = JSON.parse(readFileSync(new URL("profile.json", import.meta.url)));
const { cycles, rounds, warmup, cpu, platform, version, sqlite } = metadata;
const median = values => {
    const a = [...values].sort((x, y) => x - y);
    return (a[Math.floor(a.length / 2)] + a[Math.floor((a.length - 1) / 2)]) / 2;
};
const fmt = n => n.toFixed(2);
const line = cells => console.log("| " + cells.join(" | ") + " |");
function table(columns) {
    line(columns);
    line(columns.map((_, i) => i ? "---:" : "---"));
}
const scenarios = ["list", "edit", "invalid", "save"];
const apps = ["atom", "yii2"];
const modes = ["control", "trace", "optimized"];
function select(app, scenario, mode) {
    const data = rows.filter(row => row.app === app && row.scenario === scenario && row.mode === mode);
    assert.equal(data.length, cycles * rounds);
    return data;
}
console.log("# Atom and Yii 2 lifecycle profile\n");
console.log(cpu + ", " + (platform === "win32" ? "Windows" : platform) + ", PHP " + version + ", SQLite " + sqlite + ", OPcache on, JIT off.\n");
console.log(rounds + " rounds × " + cycles + " cycles per app and mode, " + warmup + " warmups per round. Median times in ms.\n");
console.log("## HTTP latency\n");
table(["Request", "App", "Control", "With probes", "Optimized autoload", "Reduction vs control"]);
for (const scenario of scenarios) {
    for (const app of apps) {
        const [control, trace, optimized] = modes.map(mode => median(select(app, scenario, mode).map(r => r.ms)));
        line([scenario, app, fmt(control), fmt(trace), fmt(optimized), Math.round(100 * (1 - optimized / control)) + "%"]);
    }
}

console.log("\n## Paired differences by round\n");
console.log("Atom median minus Yii 2 median in each round, in ms. Positive values mean Atom took longer.\n");
line(["Request", "Mode", ...Array.from({length: rounds}, (_, i) => i + 1)]);
line(["---", "---", ...Array(rounds).fill("---:")]);
for (const scenario of ["list", "save"]) {
    for (const mode of ["control", "optimized"]) {
        const diff = Array.from({length: rounds}, (_, i) => {
            const [a, y] = apps.map(app => median(select(app, scenario, mode)
                .filter(row => row.round === i + 1).map(row => row.ms)));
            return fmt(a - y);
        });
        line([scenario, mode, ...diff]);
    }
}

const groups = [
    ["Composer file lookup", "lookup"],
    ["Other autoload work", "autoload"],
    ["Application construction and boot", "construct boot config services hooks modules providers"],
    ["Component setup", "definitions components"],
    ["Page route registration", "pages"],
    ["Dependency resolution", "di"],
    ["Page setup and binding", "page bind"],
    ["Template parsing", "parse"],
    ["View rendering", "render"],
    ["Other template and layout work", "template"],
    ["Action and result handling", "action result"],
    ["Validation", "validate"],
    ["SQLite open and schema check", "connect"],
    ["SQLite reads", "read"],
    ["SQLite write", "write"],
    ["Session methods", "session"],
    ["Request handling and response", "dispatch headers emit entry"],
];
const traces = ["list", "save"].flatMap(key => apps.map(app => select(app, key, "trace").map(row => row.trace)));
for (const t of traces.flat()) {
    const sum = Object.values(t.self).reduce((a, b) => a + b, 0);
    assert.equal(sum, t.inclusive.entry);
    assert(Object.keys(t.self).every(k => groups.some(([, keys]) => keys.split(" ").includes(k))));
}
function metric(label, fn, count = false) {
    line([label, ...traces.map(data => {
        const value = median(data.map(fn));
        return count ? value : fmt(value / 1e6);
    })]);
}
console.log("\n## Inside PHP, excluding nested probes\n");
table(["Stage", "Atom list", "Yii 2 list", "Atom save", "Yii 2 save"]);
for (const [label, keys] of groups) {
    metric(label, t => keys.split(" ").reduce((sum, key) => sum + (t.self[key] ?? 0), 0));
}
metric("Total inside entry script", t => t.inclusive.entry);
console.log("\n## Diagnostic counters and inclusive timings\n");
table(["Metric", "Atom list", "Yii 2 list", "Atom save", "Yii 2 save"]);
metric("PHP files included", t => t.files, true);
metric("Composer lookup calls", t => t.counts.lookup, true);
metric("Lookups in component definitions", t => t.lookups.definitions ?? 0, true);
metric("Component definitions including loading", t => t.inclusive.definitions ?? 0);
metric("Component definitions loading only", t => t.loads.definitions ?? 0);
metric("Autoload inside dependency resolution", t => t.loads.di ?? 0);
metric("Page registration including loading", t => t.inclusive.pages ?? 0);
console.log("\nZeros include stages with no matching probe. Stage medians do not sum to the median total. Diagnostic timings overlap the stage table. See [methodology](README.md#lifecycle-profiling).");
