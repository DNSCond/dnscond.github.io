from datetime import datetime, timezone
import requests, pathlib, re, json


def main():
    fetch_queue = [
        # path url, path fs,
        # ('dnscond.github.io/index.php', 'index.php',),
        ('require/header3/domContentLoadedPromise.js', 'require/header3/domContentLoadedPromise.js',),
        ('require/header3/ANTStylesheet.css', 'require/header3/ANTStylesheet.css',),
        ('require/JSONScript.js', 'require/JSONScript.js',),
        ('gallery/favicon.ico', 'gallery/favicon.ico',),
    ]

    basepath = pathlib.Path(r'D:\var\www\BOTs\dnscond.github.io')
    # fetch_queue.extend([(f'dnscond.github.io/{i}', f'{i}',) for i in (basepath / 'blog').iterdir()])

    for i in fetch_queue:
        path = basepath / i[1]
        url = f'http://localhost/{i[0]}?isntLocalhost=1'
        resp = requests.get(url)
        path = path.with_suffix('.html') if path.suffix == '.php' else path
        path.parent.mkdir(parents=True, exist_ok=True)
        with open(path, 'wb') as file:
            file.write(replacer(resp.content))
    response = requests.post(
        'http://localhost/dnscond.github.io/blog/parseSimpleChangelogTextFormat.php',
        data=(basepath / 'blog/blog.txt').read_text('utf8'))
    response.raise_for_status()
    url = 'http://localhost/dnscond.github.io/blog/dev-template.php'
    entries = list()
    for entry in response.json():
        body_html = entry['body']
        del entry['body']
        file_name = datetime.fromtimestamp(entry['datetime'], tz=timezone.utc).strftime("%Y%m%dT%H%M%S")
        entry['headers']['xCanonical'] = f'https://dnscond.github.io/blog/{file_name}.html'
        script = json.dumps(entry, indent=1).replace('\x3c/', '\\u003c/')
        entry['body'] = body_html
        body_text = f"<SCRIPT type=application/prs.blog+json>{script}</SCRIPT>\n{entry['body']}"
        entry['headers'] = {f'x{k}': v for k, v in entry['headers'].items()}
        entry['headers']['fDatetime'] = str(entry['datetime'])
        entry['headers']['xFileName'] = file_name + '.html'
        entry['headers']['fAuthor'] = entry['user']
        body = requests.post(url, data=body_text, headers=entry['headers']).content
        with open((basepath / 'blog' / (file_name + '.html')), 'wb') as file:
            file.write(replacer(body))
        # with open((basepath / 'blog' / (file_name + '.json')), 'wt', encoding='utf8') as file:
        #     json.dump(entry, file, indent=2)
        entry['url'] = file_name + '.html'
        entries.append(entry)
    body = requests.post('http://localhost/dnscond.github.io/blog/index.php', json=entries).content
    with open((basepath / 'blog' / 'index.html'), 'wb') as file:
        file.write(replacer(body))
    body = requests.post('http://localhost/dnscond.github.io/index.php?isntLocalhost=1', json=entries).content
    with open((basepath / 'index.html'), 'wb') as file:
        file.write(replacer(body))
    resp = requests.get('http://localhost/require/header3/nightLight.css.php')
    with open('./require/header3/nightLight.css', 'wb') as file:
        file.write(replacer(resp.content))
    pass


def replacer(cont):
    return re.sub(
        b"<link href='/require/header3/nightLight\\.css\\.php\\?n=[01]' rel=stylesheet>",
        b"<link href='/require/header3/nightLight.css' rel=stylesheet>", cont)
    pass


if __name__ == '__main__':
    main()
pass
