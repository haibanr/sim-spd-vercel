import { cpSync, mkdirSync, rmSync } from 'node:fs';
import { resolve } from 'node:path';

const outputDirectory = resolve('vercel-output');

rmSync(outputDirectory, { recursive: true, force: true });
mkdirSync(outputDirectory, { recursive: true });

cpSync(resolve('public/build'), resolve(outputDirectory, 'build'), { recursive: true });
cpSync(resolve('storage/app/public/images'), resolve(outputDirectory, 'storage/images'), { recursive: true });
cpSync(resolve('public/robots.txt'), resolve(outputDirectory, 'robots.txt'));
