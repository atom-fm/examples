import { readFileSync } from "node:fs";

const input = process.argv[2] ?? new URL("results.json", import.meta.url);
const current = JSON.parse(readFileSync(input));
const m = current.metadata;
const names = { atom: "Atom", yii1: "Yii 1", yii2: "Yii 2", yii3: "Yii 3", symfony: "Symfony", laravel: "Laravel", slim: "Slim" };
const keys = ["list", "edit", "invalid", "save"];

function stats(values) {
    const a = [...values].sort((x, y) => x - y);
    const mid = Math.floor(a.length / 2);
    const median = a.length % 2 ? a[mid] : (a[mid - 1] + a[mid]) / 2;
    return { median, p95: a[Math.ceil(0.95 * a.length) - 1] };
}

function summarize({ metadata: m, samples }) {
    return Object.entries(names).map(([app, label]) => {
        const data = samples.filter(row => row.app === app);
        const totals = data.map(row => keys.reduce((sum, key) => sum + row[key], 0));
        const byRound = Array.from({ length: m.rounds }, (_, i) => {
            const group = totals.filter((_, j) => data[j].round === i + 1);
            if (group.length !== m.cycles || group.some(t => !Number.isFinite(t))) throw Error("Incomplete samples for " + app);
            return stats(group).median;
        });
        return { label, ...stats(totals), byRound, timings: keys.map(key => stats(data.map(row => row[key]))) };
    }).sort((a, b) => a.median - b.median);
}

const rows = summarize(current);
const fmt = value => value.toFixed(2);
const line = cells => console.log("| " + cells.join(" | ") + " |");
console.log("# Catalogue HTTP benchmark" + (m.profile ? " (" + m.profile + ")" : "") + "\n");
console.log(m.platform + ", " + m.cpu + ". PHP " + m.version + ", OPcache enabled, JIT off, SQLite " + m.sqlite + ", Node " + m.node + ".");
console.log("\n" + m.rounds + " rounds, " + m.warmup + " warmup cycles and " + m.cycles + " measured cycles per round per app. Times in milliseconds, lower is faster.\n");
console.log("## Median request latency and four-request totals\n");
line(["Framework", "List", "Edit", "Invalid", "Save", "Median total", "P95 total", "Relative to Atom"]);
line(["---", ...Array(7).fill("---:")]);
const baseline = rows.find(row => row.label === "Atom").median;
for (const row of rows) line([row.label, ...row.timings.map(t => fmt(t.median)), fmt(row.median), fmt(row.p95), fmt(row.median / baseline) + "×"]);
console.log("\nTotals sum the four timed requests within each cycle before calculating percentiles. The redirect follow-up is excluded.\n");
console.log("## P95 request latency\n");
line(["Framework", "List", "Edit", "Invalid", "Save"]);
line(["---", ...Array(4).fill("---:")]);
for (const row of rows) line([row.label, ...row.timings.map(t => fmt(t.p95))]);
console.log("\n## Median total by round\n");
line(["Framework", ...rows[0].byRound.map((_, i) => i + 1)]);
line(["---", ...Array(m.rounds).fill("---:")]);
for (const row of rows) line([row.label, ...row.byRound.map(fmt)]);

if (process.argv[3]) {
    const other = JSON.parse(readFileSync(process.argv[3]));
    if (m.profile !== "production" || other.metadata.profile !== "standard" || m.started !== other.metadata.started) {
        throw Error("Compare production and standard results from the same --profile=both run.");
    }
    const standard = summarize(other);
    console.log("\n## Production vs standard (four-request cycles)\n");
    line(["Framework", "Standard", "Production", "Change", "Standard p95", "Production p95", "Faster rounds"]);
    line(["---", ...Array(6).fill("---:")]);
    for (const row of rows) {
        const before = standard.find(entry => entry.label === row.label);
        const wins = row.byRound.filter((value, i) => value < before.byRound[i]).length;
        const delta = (row.median / before.median - 1) * 100;
        line([row.label, fmt(before.median), fmt(row.median), (delta > 0 ? "+" : "") + delta.toFixed(1) + "%",
            fmt(before.p95), fmt(row.p95), wins + "/" + m.rounds]);
    }
}
