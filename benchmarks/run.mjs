import { prepareCache } from "./cache.mjs";
import assert from "node:assert/strict";
import { execFileSync, spawn } from "node:child_process";
import { randomBytes } from "node:crypto";
import { once } from "node:events";
import { existsSync, mkdtempSync, rmSync, writeFileSync } from "node:fs";
import { request } from "node:http";
import { cpus, tmpdir } from "node:os";
import { join, resolve } from "node:path";
import { fileURLToPath } from "node:url";

const root = fileURLToPath(new URL("../", import.meta.url));
export const apps = ["atom", "yii1", "yii2", "yii3", "symfony", "laravel", "slim"];
export const php = process.env.PHP_BINARY || "php";
const args = process.argv.slice(2);
const option = args.find(arg => arg.startsWith("--profile="));
const profile = option?.slice("--profile=".length) ?? "standard";
assert(["standard", "production", "both"].includes(profile), "Use --profile=standard, production or both");
const [cycles = 20, rounds = 7, warmup = 5] = args.filter(arg => arg !== option).map(Number);
for (const n of [cycles, rounds, warmup]) assert(Number.isSafeInteger(n) && n > 0, "Use positive integers");
const flags = ["-d", "variables_order=EGPCS", "-d", "opcache.enable_cli=1", "-d", "opcache.jit=off",
    "-d", "opcache.file_update_protection=0", "-d", "display_errors=0"];
function probe() {
    return JSON.parse(execFileSync(php, [...flags, "-r",
        'echo json_encode([PHP_VERSION, (new PDO("sqlite::memory:"))->getAttribute(PDO::ATTR_SERVER_VERSION), (bool) (function_exists("opcache_get_status") && opcache_get_status(false)), extension_loaded("xdebug")]);'],
        { encoding: "utf8", windowsHide: true }));
}
if (!probe()[2]) flags.push("-d", "zend_extension=opcache");
const [version, sqlite, opcache, xdebug] = probe();
assert(opcache && !xdebug, "Enable OPcache and disable Xdebug for comparable results");
export const metadata = { version, sqlite, opcache, platform: process.platform, cpu: cpus()[0].model.trim(),
    node: process.version, cycles, rounds, warmup, started: new Date().toISOString() };

const edit = "/products/9/edit";

function field(html, name) {
    const input = html.match(/<input\b[^>]*>/gi)?.find(tag => tag.includes('name="' + name + '"'));
    const value = input?.match(/\bvalue="([^"]*)"/)?.[1];
    assert(value, "Missing " + name);
    return value;
}

function client(origin) {
    const cookies = new Map();
    return (path, status, form) => new Promise((resolve, reject) => {
        const body = form?.toString();
        const headers = { Accept: "text/html", Cookie: [...cookies.values()].join("; ") };
        if (body) Object.assign(headers, { "Content-Type": "application/x-www-form-urlencoded",
            "Content-Length": Buffer.byteLength(body) });
        const start = performance.now();
        const req = request(origin + path, { method: body ? "POST" : "GET", headers, agent: false }, res => {
            const chunks = [];
            res.on("data", data => chunks.push(data));
            res.on("error", reject);
            res.on("end", () => {
                const ms = performance.now() - start;
                if (res.statusCode !== status) return reject(Error(path + " expected " + status + ", received " + res.statusCode));
                for (const item of res.headers["set-cookie"] ?? []) {
                    const pair = item.split(";")[0];
                    cookies.set(pair.split("=")[0], pair);
                }
                resolve({ ms, html: Buffer.concat(chunks).toString(), location: res.headers.location });
            });
        });
        req.setTimeout(20000, () => req.destroy(Error("Request timed out")));
        req.on("error", reject);
        req.end(body);
    });
}

async function cycle(get, app, price, next, file, snapshot) {
    const list = await get("/products", 200);
    assert(existsSync(file), "The application did not use the isolated database");
    for (const expected of ["Product catalogue", "Safety glasses", "Wood mallet", "$" + price, edit])
        assert(list.html.includes(expected), "Missing " + expected);
    const form = await get(edit, 200);
    assert.equal(field(form.html, "price"), price);
    const csrf = app === "laravel" ? "_token" : "_csrf";
    const state = snapshot?.(form.html);
    const submit = (html, amount, token) => new URLSearchParams({
        ...(token ? { _state: token } : {}),
        [csrf]: field(html, csrf), _action: "form.submit(true)", name: "Safety glasses",
        description: "Clear impact-resistant lenses", price: amount,
    });
    const invalid = await get(edit, 422, submit(form.html, "bad", state));
    assert.equal(field(invalid.html, "price"), "bad");
    assert(invalid.html.includes('aria-invalid="true"'));
    const save = await get(edit, 303, submit(invalid.html, next, snapshot?.(invalid.html)));
    assert.equal(new URL(save.location, "http://localhost").pathname, "/products");
    // Follow the redirect outside the sample. Confirm persistence and consume the flash.
    const check = await get("/products", 200);
    assert(check.html.includes("$" + next) && check.html.includes("Product changes saved."));
    return { ...(state ? { bytes: state.length } : {}), list: list.ms, edit: form.ms, invalid: invalid.ms, save: save.ms };
}

export async function run(app, round, cwd = join(root, app), mode = "standard", options = {}) {
    const { cycles, warmup } = options.measurements ?? metadata;
    const samples = [];
    const dir = mkdtempSync(join(tmpdir(), "atom-bench-"));
    const secret = randomBytes(32);
    const env = { ...process.env, APP_DEBUG: "0", APP_ENV: app === "laravel" ? "production" : "prod",
        APP_SECRET: secret.toString("hex"), CATALOGUE_COOKIE_KEY: secret.toString("hex"),
        APP_KEY: "base64:" + secret.toString("base64"), SESSION_DRIVER: "file", CACHE_STORE: "file",
        CATALOGUE_DATABASE: join(dir, "catalogue.sqlite"), ATOM_BROWSER_TESTS: "0", ...options.env };
    delete env.PHP_CLI_SERVER_WORKERS;
    let cache, server;
    let log = "";
    try {
        cache = prepareCache(app, mode, cwd, dir, env, php, flags);
        server = spawn(php, [...flags, ...(options.phpFlags ?? []), "-d", "session.save_path=" + dir, "-S", "127.0.0.1:0", "-t", "public", "public/index.php"],
            { cwd, env, windowsHide: true, stdio: ["ignore", "ignore", "pipe"] });
        const origin = await new Promise((resolve, reject) => {
            const timer = setTimeout(() => reject(Error("Startup timed out")), 10000);
            timer.unref();
            server.once("error", reject);
            server.once("exit", () => reject(Error("Server stopped")));
            server.stderr.on("data", chunk => {
                log = (log + chunk).slice(-4000);
                const url = log.match(/http:\/\/127\.0\.0\.1:\d+/);
                if (url) { clearTimeout(timer); resolve(url[0]); }
            });
        });
        const get = client(origin);
        let checkCache;
        let price = "6.50";
        for (let i = 0; i < warmup + cycles; i++) {
            const next = i % 2 ? "17.49" : "12.03";
            if (i === warmup) checkCache = cache.verify();
            const times = await cycle(get, app, price, next, env.CATALOGUE_DATABASE, options.snapshot);
            if (i >= warmup) samples.push({ app, round, ...times });
            price = next;
        }
        checkCache?.();
        options.inspect?.(dir, samples);
        console.log("Round", round, mode, app, "OK");
        return samples;
    } catch (error) {
        console.error(app, log.slice(-1200));
        throw error;
    } finally {
        if (server?.pid && server.exitCode === null && server.signalCode === null) {
            const stopped = once(server, "exit");
            server.kill();
            await stopped;
        }
        cache?.cleanup();
        rmSync(dir, { recursive: true, force: true, maxRetries: 3 });
    }
}

if (resolve(process.argv[1]) === fileURLToPath(import.meta.url)) {
    const profiles = profile === "both" ? ["standard", "production"] : [profile];
    const samples = Object.fromEntries(profiles.map(mode => [mode, []]));
    console.log(metadata);
    for (let r = 0; r < rounds; r++) {
        const offset = (r * 3) % apps.length;
        const order = [...apps.slice(offset), ...apps.slice(0, offset)];
        for (const [index, app] of order.entries()) {
            for (const mode of (r + index) % 2 ? [...profiles].reverse() : profiles) {
                samples[mode].push(...await run(app, r + 1, undefined, mode));
            }
        }
    }
    for (const mode of profiles) {
        const results = join(root, "benchmarks", option ? "results-" + mode + ".json" : "results.json");
        writeFileSync(results, JSON.stringify({ metadata: { ...metadata, profile: mode }, samples: samples[mode] }, null, 2) + "\n");
        const compare = profile === "both" && mode === "production" ? [join(root, "benchmarks/results-standard.json")] : [];
        execFileSync(process.execPath, [join(root, "benchmarks/report.mjs"), results, ...compare], { stdio: "inherit" });
    }
}
