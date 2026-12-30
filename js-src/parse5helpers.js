import {parse} from 'parse5';

function findFirst(node, predicate) {
    if (predicate(node)) return node;
    for (const child of node.childNodes ?? []) {
        const found = findFirst(child, predicate);
        if (found) return found;
    }
    return undefined;
}

export function extractBlogJson(html) {
    const document = parse(html);
    const script = findFirst(document, node => node.tagName === 'script' && node.attrs?.some(
        attr => attr.name === 'type' && attr.value === 'application/prs.blog+json'));
    return script?.childNodes?.filter(node => node.nodeName === '#text').map(node => node.value).join('');
}
