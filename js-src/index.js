import fs from "node:fs/promises";

const files = await fs.readdir('.');
await Promise.all(files.map(file => console.log(file)));
