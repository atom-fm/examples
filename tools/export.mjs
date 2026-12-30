import { execFileSync, execSync } from "node:child_process";
import { copyFileSync, existsSync, mkdirSync, readFileSync, writeFileSync } from "node:fs";
import { dirname, join, resolve } from "node:path";
import { fileURLToPath } from "node:url";
import assert from "node:assert/strict";

const root = fileURLToPath(new URL("../", import.meta.url));
const [app, destination] = process.argv.slice(2);
if (!["atom", "yii1", "yii2", "yii3", "symfony", "laravel", "slim"].includes(app) || !destination) {
    throw Error("Usage: node tools/export.mjs <app> <new-output-directory>");
}

const output = resolve(destination);
mkdirSync(dirname(output), { recursive: true });
mkdirSync(output);

// Include only tracked app files. An uncommitted package can also be tested locally.
function sources(...args) {
    return execFileSync("git", ["ls-files", "-z", ...args], { cwd: root, encoding: "utf8" })
        .split("\0").filter(file => file && existsSync(join(root, file)));
}

const files = [
    ...sources("--", app),
    ...sources("--cached", "--others", "--exclude-standard", "--",
        "packages/catalogue/composer.json", "packages/catalogue/README.md", "packages/catalogue/schema.sql",
        "packages/catalogue/src/*.php", "packages/catalogue/templates/*.atom.html", "packages/catalogue/components/*.atom.html"),
];
for (const file of files) {
    const target = join(output, file.startsWith(app + "/") ? file.slice(app.length + 1) : file);
    mkdirSync(dirname(target), { recursive: true });
    copyFileSync(join(root, file), target);
}

function read(name) {
    return readFileSync(join(output, name), "utf8");
}

for (const file of ["composer.json", "README.md"]) {
    writeFileSync(join(output, file), read(file).replaceAll("../packages/catalogue", "packages/catalogue"));
}

// Let Composer regenerate the path and content hash without updating external packages.
const before = JSON.parse(read("composer.lock"));
execSync("composer update atom-fm/example-catalogue --no-install --no-plugins --no-scripts --no-audit --no-interaction", {
    cwd: output, stdio: "inherit",
});
const after = JSON.parse(read("composer.lock"));
const catalogue = before.packages.find(pkg => pkg.name === "atom-fm/example-catalogue");
catalogue.dist.url = "packages/catalogue";
for (const key of ["packages", "packages-dev"]) {
    assert.deepEqual(after[key], before[key], "The export changed dependencies beyond the local package path.");
}
