import assert from "node:assert/strict";
import { execFileSync, execSync } from "node:child_process";
import { randomBytes } from "node:crypto";
import { cpSync, mkdirSync, mkdtempSync, readdirSync, readFileSync, rmSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { fileURLToPath } from "node:url";
import { metadata, php, run } from "./run.mjs";

const here = fileURLToPath(new URL(".", import.meta.url));
const source = join(here, "../..", "atom");
const sizes = [1, 8, 32, 128];
const variants = [
    ["signed", "page", "0", "s1."],
    ["encrypted", "page", "1", "e1."],
    ["session", "session", "0", "r1."],
    ["protected", "session", "1", "r1."],
];
const [cycles = 12, rounds = 4, warmup = 16] = process.argv.slice(2).map(Number);
assert(process.argv.length <= 5 && [cycles, rounds, warmup].every(n => Number.isSafeInteger(n) && n > 0),
    "Usage: node tools/benchmarks/view-state.mjs [cycles] [rounds] [warmup]");
assert(warmup >= 16, "Two snapshots per cycle require at least 16 warmups to fill history.");
const measurements = { ...metadata, cycles, rounds, warmup, profile: "production", sizes, maxCount: 32, maxBytes: 1048576 };

function prepare(cwd) {
    const installed = JSON.parse(readFileSync(join(source, "vendor/composer/installed.json"))).packages;
    const lock = JSON.parse(readFileSync(join(source, "composer.lock"))).packages;
    for (const name of ["atom-fm/page", "atom-fm/framework"]) {
        const pkg = installed.find(p => p.name === name);
        const expected = lock.find(p => p.name === name);
        assert(pkg?.dist?.type === "zip" && pkg.dist.reference === expected?.dist?.reference &&
            pkg.version === expected.version && /^v?\d+\.\d+\.\d+$/.test(pkg.version),
            "Install the locked release of " + name + " with composer install --prefer-dist in atom/");
        measurements[name] = pkg.version;
    }
    for (const folder of ["app", "public", "vendor", "composer.json", "composer.lock"]) {
        cpSync(join(source, folder), join(cwd, folder), { recursive: true, dereference: true });
    }
    mkdirSync(join(cwd, "storage"));
    const page = join(cwd, "app/Pages/ProductFormPage.php");
    const text = readFileSync(page, "utf8");
    const init = /public function init\(\): void\s*\{/;
    assert(init.test(text), "ProductFormPage needs an init method for the view state fixture");
    cpSync(join(here, "ViewState.php"), join(cwd, "app/Pages/ViewState.php"));
    writeFileSync(page, text.replace(init, "use ViewState;\n\n    $&\n        $this->checkDraft();"));
    execSync("composer dump-autoload -o --no-plugins --no-scripts --quiet", { cwd, windowsHide: true });
}

function settings(size, store, encrypt, prefix) {
    const bytes = size * 1024;
    return {
        measurements,
        env: {
            ATOM_STATE_STORE: store, ATOM_STATE_ENCRYPT: encrypt, ATOM_STATE_KEY: randomBytes(32).toString("hex"),
            ATOM_STATE_HISTORY_COUNT: String(measurements.maxCount), ATOM_STATE_HISTORY_BYTES: String(measurements.maxBytes),
            ATOM_BENCH_STATE_BYTES: String(bytes),
        },
        phpFlags: ["-d", "session.save_handler=files", "-d", "session.serialize_handler=php"],
        snapshot(html) {
            const token = html.match(/<meta name="atom-state" content="([^"]+)"/)?.[1];
            assert(token?.startsWith(prefix), "Unexpected or missing Atom snapshot");
            if (store === "page" && encrypt === "1") {
                assert.equal(token.length, 3 + Math.ceil((bytes + 28) * 4 / 3), "Unexpected encrypted snapshot size");
            }
            return token;
        },
        inspect(dir, samples) {
            const files = readdirSync(dir).filter(name => name.startsWith("sess_"));
            assert.equal(files.length, 1);
            const file = readFileSync(join(dir, files[0]));
            const match = file.toString("latin1").match(/_atom_page_snapshots\|a:(\d+):/);
            const count = Number(match?.[1] ?? 0);
            if (store === "session") {
                assert(count > 0 && count <= measurements.maxCount);
                assert(count * bytes <= measurements.maxBytes, "Oversized session history");
            } else assert.equal(count, 0);
            for (const sample of samples) Object.assign(sample, { session: file.length, count });
        },
    };
}

const cwd = mkdtempSync(join(tmpdir(), "atom-state-"));
const rows = [];
try {
    prepare(cwd);
    console.log(measurements);
    // Rotate sizes and modes through all four positions over the default four rounds.
    for (let r = 0; r < rounds; r++) {
        for (const i of [0, 1, 3, 2]) {
            const size = sizes[(r + i) % sizes.length];
            for (const j of [0, 1, 3, 2]) {
                const [variant, store, encrypt, prefix] = variants[(r + j) % variants.length];
                console.log(size, "KiB", variant);
                const samples = await run("atom", r + 1, cwd, "production", settings(size, store, encrypt, prefix));
                rows.push(...samples.map(row => ({ ...row, size, variant })));
            }
        }
    }
} finally {
    rmSync(cwd, { recursive: true, force: true, maxRetries: 3 });
}
const output = join(here, "view-state.json");
writeFileSync(output, JSON.stringify({ metadata: measurements, rows }, null, 2) + "\n");
execFileSync(process.execPath, [join(here, "view-state-report.mjs"), output], { stdio: "inherit" });
