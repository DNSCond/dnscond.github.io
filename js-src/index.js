import fs from "node:fs/promises";
import {fileURLToPath} from "node:url";
import path from "node:path";

const dirname = path.dirname(fileURLToPath(import.meta.url));
await fs.mkdir(path.resolve(dirname, "../dist"), {recursive: true});
const base = path.resolve(dirname, '..');
await moveFiles();
await moveFiles('blog');

const outdir = path.resolve(dirname, '../dist');
{
    const pathName = path.resolve(base, '..');
    for (const fileName of [
        'require/header3/ANTStylesheet.css',
        'require/header3/domContentLoadedPromise.js',
        'require/JSONScript.js', 'gallery/favicon.ico']) {
        await fs.mkdir(path.dirname(path.resolve(outdir, fileName)), {recursive: true});
        await fs.copyFile(path.resolve(pathName, fileName), path.resolve(outdir, fileName));
    }
}

async function moveFiles(...rest) {
    const pathName = path.resolve(base, '..', ...rest);
    const files = await fs.readdir(pathName);
    await Promise.all(files.map(async fileName => {
        if (fileName.endsWith('.html') || fileName.endsWith('.css')
            || fileName.endsWith('.js')) {
            await fs.readFile(path.resolve(pathName, ...rest, fileName), {encoding: 'utf8'}).then(
                content => fs.writeFile(path.resolve(dirname, "../dist", ...rest, fileName), content)
            );
        } else if (fileName.endsWith('.ico')) {
            await fs.copyFile(path.resolve(pathName, ...rest, fileName),
                path.resolve(dirname, "../dist", ...rest, fileName));
        }
    }));
}
