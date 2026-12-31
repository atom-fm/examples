import { execFileSync, spawn } from "node:child_process";
import { randomBytes } from "node:crypto";
import { once } from "node:events";
import { existsSync, mkdirSync, rmSync } from "node:fs";
import { join } from "node:path";
import { fileURLToPath } from "node:url";

const apps = ["atom", "yii1", "yii2", "yii3", "symfony", "laravel", "slim"];
const client = fileURLToPath(new URL(".", import.meta.url));
const php = process.env.PHP_BINARY || "php";

async function run(app) {
    if (!apps.includes(app)) throw Error("Unknown browser app " + app);
    console.log("Testing " + app);
    const cwd = join(client, "..", app);
    const env = { ...process.env, ATOM_BROWSER_TESTS: "1" };
    const secret = randomBytes(32);
    const database = "browser-" + randomBytes(12).toString("hex") + ".sqlite";
    const options = ["-d", "variables_order=EGPCS"];
    const runConsole = (...args) => execFileSync(php, [...options, ...args, "--no-interaction"], { cwd, env, stdio: "inherit" });
    const storage = join(cwd, "storage");
    mkdirSync(storage, { recursive: true });
    const standalone = env.ATOM_TEST_DEFAULT_DATABASE === "1";
    const file = join(storage, standalone ? "catalogue.sqlite" : database);
    if (standalone) {
        if (existsSync(file)) throw Error("Default database test requires a fresh standalone app");
        delete env.CATALOGUE_DATABASE;
    } else {
        env.CATALOGUE_DATABASE = file;
    }
    let server;
    let log = "";
    try {
        if (app === "yii1" || app === "yii2") env.CATALOGUE_COOKIE_KEY = secret.toString("hex");
        if (app === "yii3") {
            env.APP_ENV = "dev";
        }
        if (app === "symfony") {
            env.APP_ENV = "browser";
            env.APP_DEBUG = "0";
            env.APP_SECRET = secret.toString("hex");
            // The non-debug browser container otherwise retains old component registrations.
            runConsole("bin/console", "cache:clear");
        }
        if (app === "laravel") {
            env.APP_KEY = "base64:" + secret.toString("base64");
            env.SESSION_DRIVER = env.CACHE_STORE = "file";
        }

        server = spawn(php, [...options, "-S", "127.0.0.1:0", "-t", "public", "public/index.php"], {
            cwd, env, windowsHide: true, stdio: ["ignore", "inherit", "pipe"],
        });
        const origin = await new Promise((resolve, reject) => {
            const timer = setTimeout(() => reject(Error("PHP startup timed out")), 10000);
            timer.unref();
            server.once("error", reject);
            server.once("exit", () => reject(Error("PHP exited before startup")));
            server.stderr.on("data", chunk => {
                log = (log + chunk).slice(-6000);
                const match = log.match(/http:\/\/127\.0\.0\.1:\d+/);
                if (match) {
                    clearTimeout(timer);
                    resolve(match[0]);
                }
            });
        });
        for (const test of ["state.test.mjs", "catalogue-uri.test.mjs", "catalogue.test.mjs"]) {
            const args = [test, origin];
            const child = spawn(process.execPath, args, {
                cwd: client, stdio: "inherit", windowsHide: true,
                env: { ...process.env, ATOM_CHECK_PAGE_TITLE: app === "atom" ? "0" : "1", ATOM_CHECK_CATALOGUE_HOME: ["laravel", "slim"].includes(app) ? "1" : "0" },
            });
            const [code] = await once(child, "exit");
            if (code !== 0) throw Error(app + " failed " + test);
        }
        if (!existsSync(file)) throw Error("Expected SQLite database at " + file);
    } catch (error) {
        console.error(log);
        throw error;
    } finally {
        if (server?.pid && server.exitCode === null && server.signalCode === null) {
            const stopped = once(server, "exit");
            server.kill();
            await stopped;
        }
        if (!standalone) rmSync(file, { force: true });
    }
}

const requested = process.argv.slice(2);
for (const app of requested.length ? requested : apps) await run(app);
