import { execFileSync, execSync } from "node:child_process";
import { cpSync, mkdtempSync, readFileSync, rmSync, writeFileSync } from "node:fs";
import { tmpdir } from "node:os";
import { join } from "node:path";
import { fileURLToPath } from "node:url";
import assert from "node:assert/strict";
import { metadata, php, run } from "./run.mjs";

const here = fileURLToPath(new URL(".", import.meta.url));
const work = mkdtempSync(join(tmpdir(), "atom-profile-"));
const rows = [];
const apps = ["atom", "yii2"];
const modes = ["control", "trace", "optimized"];
const options = { windowsHide: true, stdio: "inherit" };
try {
    for (const app of apps) {
        console.log("Preparing isolated copies:", app);
        const base = join(work, "control", app);
        for (const folder of ["vendor", "public", "catalogue", "composer.json", "composer.lock",
            ...(app === "atom" ? ["app"] : ["src", "views"])]) {
            cpSync(join(here, "..", app, folder), join(base, folder), {
                recursive: true, dereference: true, filter: path => !path.includes(".sqlite") && !path.endsWith(".cookie-key"),
            });
        }
        for (const mode of ["trace", "optimized"]) {
            const cwd = join(work, mode, app);
            cpSync(base, cwd, { recursive: true, dereference: true });
            if (mode === "trace") {
                writeFileSync(join(cwd, ".profile-copy"), "");
                execFileSync(php, [join(here, "instrument.php"), app], { cwd, ...options });
            } else {
                execSync("composer dump-autoload -o --no-plugins --no-scripts --quiet", { cwd, ...options });
            }
        }
    }
    console.log(metadata);
    for (let r = 0; r < metadata.rounds; r++) {
        const order = r % modes.length;
        for (const mode of [...modes.slice(order), ...modes.slice(0, order)]) {
            console.log(mode);
            for (const app of r % 2 ? [...apps].reverse() : apps) {
                const cwd = join(work, mode, app);
                const samples = await run(app, r + 1, cwd);
                let traces;
                if (mode === "trace") {
                    const file = join(cwd, "trace.ndjson");
                    traces = readFileSync(file, "utf8").trim().split("\n").map(line => JSON.parse(line));
                    rmSync(file);
                    assert.equal(traces.length, 5 * (metadata.warmup + metadata.cycles));
                }
                for (const [i, sample] of samples.entries()) {
                    for (const [j, scenario] of ["list", "edit", "invalid", "save"].entries()) {
                        const trace = traces?.[(metadata.warmup + i) * 5 + j];
                        if (trace) {
                            assert.equal(trace.status, [200, 200, 422, 303][j]);
                            assert.equal(trace.method, j < 2 ? "GET" : "POST");
                            assert(trace.self[j === 3 ? "write" : "render"] > 0);
                        }
                        rows.push({ mode, app, round: r + 1, scenario, ms: sample[scenario], trace });
                    }
                }
            }
        }
    }
    writeFileSync(join(here, "profile.json"), JSON.stringify({ metadata, rows }));
} finally {
    rmSync(work, { recursive: true, force: true, maxRetries: 3 });
}
