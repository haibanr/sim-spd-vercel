import { cpSync, existsSync, mkdirSync, realpathSync } from 'node:fs';
import { dirname, resolve } from 'node:path';

const source = resolve('storage/app/public/images');
const destination = resolve('public/storage/images');

if (existsSync(destination) && realpathSync(source) === realpathSync(destination)) {
    process.exit(0);
}

mkdirSync(dirname(destination), { recursive: true });
cpSync(source, destination, { recursive: true, force: true });
