import fs from "node:fs/promises";
import {fileURLToPath} from "node:url";
import path from "node:path";

const dirname = path.dirname(fileURLToPath(import.meta.url));
await fs.mkdir(path.resolve(dirname, "../dist"), {recursive: true});

const files = await fs.readdir(path.resolve(dirname, '..'));
await Promise.all(files.map(async fileName => {
    if (fileName.endsWith('.html') || fileName.endsWith('.css')
        || fileName.endsWith('.js') || fileName.endsWith('.ico')
        || fileName.endsWith('.ico')) {
        console.log(fileName);
    }
}));
