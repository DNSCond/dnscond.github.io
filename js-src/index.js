import {extractBlogJson} from "./parse5helpers.js";
import {fileURLToPath} from "node:url";
import fs from "node:fs/promises";
import path from "node:path";

const dirname = path.dirname(fileURLToPath(import.meta.url));
await fs.rm(path.resolve(dirname, '../dist'), {recursive: true, force: true});
await fs.mkdir(path.resolve(dirname, "../dist"), {recursive: true});
const outdir = path.resolve(dirname, '../dist'), runAt = new Date;
const base = path.resolve(dirname, '..');
await moveFiles();

{
    const rest = Array('blog');
    const pathName = path.resolve(base, ...rest);
    const files = await fs.readdir(pathName);
    await fs.mkdir(path.resolve(outdir, ...rest), {recursive: true}); // noinspection JSPrimitiveTypeWrapperUsage
    const step2 = new Array, contentMaps = await Promise.all(files.map(async fileName => {
        if (fileName.endsWith('.html')) {
            return await fs.readFile(path.resolve(pathName, fileName), {encoding: 'utf8'}).then(
                content => fs.writeFile(path.resolve(dirname, "../dist",
                    ...rest, fileName), content).then(() => content),
            );
        } else if (fileName.endsWith('.css') || fileName.endsWith('.js')) {
            await fs.copyFile(path.resolve(pathName, fileName), path.resolve(dirname, "../dist", ...rest, fileName));
        } else if (fileName.endsWith('.ico')) {
            await fs.copyFile(path.resolve(pathName, fileName), path.resolve(dirname, "../dist", ...rest, fileName));
        }
        return undefined;
    })).then(contents => contents.map(content => content ?
        JSON.parse(extractBlogJson(content) ?? 'null') : null));
    //await fs.writeFile(path.resolve(dirname, "../dist", 'output.json'), JSON.stringify(contentMaps, null, 2));
    for (const contentMap of contentMaps) {
        if (contentMap) {
            const xcanonical = htmlspecialchars12(contentMap?.headers?.xcanonical),
                dt = new Date(contentMap?.datetime * 1000).toUTCString(),
                title = htmlspecialchars12(contentMap?.headers?.title);
            // noinspection HtmlExtraClosingTag
            step2.push(`<item><title>${title}</title><link>${xcanonical}</link><pubDate>${dt}</pubDate></item>`);
        }
    }
    {
        step2.reverse();
        const title = 'DNSCond\'s Blog', pathName = path.resolve(dirname, "../dist", 'channel.rss');
        let rss = `<rss version="2.0"><channel><title>${title}</title><language>en-us</language>`;
        rss += `<description>${title}</description><docs>https://www.rssboard.org/rss-specification`;
        rss += `</docs>\n<generator>DNSCond-RSS/0.1.4</generator><link>https://antrequest.nl/</link>`;
        rss += `<ttl>1440</ttl>\n<lastBuildDate>${runAt.toUTCString()}</lastBuildDate>\n` + step2.join('\n');
        await fs.writeFile(pathName, `<?xml version="1.0" encoding="UTF-8"?>${rss}</channel></rss>`);
    }
}

function htmlspecialchars12(strx) {
    return strx?.replace(/&/g, '&amp;')?.replace(/\x3c/g, '&lt;');
}

for (const fileName of [
    'require/header3/nightLight.css',
    'require/header3/ANTStylesheet.css',
    'require/header3/domContentLoadedPromise.js',
    'require/JSONScript.js', 'gallery/favicon.ico']) {
    await fs.mkdir(path.dirname(path.resolve(outdir, fileName)), {recursive: true});
    await fs.copyFile(path.resolve(base, fileName), path.resolve(outdir, fileName));
}

async function moveFiles(replacer = passthrough => passthrough, ...rest) {
    const pathName = path.resolve(base, ...rest);
    const files = await fs.readdir(pathName);
    await fs.mkdir(path.resolve(outdir, ...rest), {recursive: true});
    return Promise.all(files.map(async fileName => {
        if (fileName.endsWith('.html') || fileName.endsWith('.css') || fileName.endsWith('.js')) {
            await fs.readFile(path.resolve(pathName, fileName), {encoding: 'utf8'}).then(replacer).then(
                content => fs.writeFile(path.resolve(dirname, "../dist", ...rest, fileName), content)
            );
        } else if (fileName.endsWith('.ico')) {
            await fs.copyFile(path.resolve(pathName, fileName), path.resolve(dirname, "../dist", ...rest, fileName));
        }
    }));
}
