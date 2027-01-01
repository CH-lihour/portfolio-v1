# Portfolio

A portfolio site built with plain PHP, Tailwind CSS, Alpine.js and Vite.

## Requirements

Install these first:

| Tool | Version |
| --- | --- |
| [PHP](https://www.php.net/downloads) | 8.4 or newer |
| [Composer](https://getcomposer.org/download/) | 2.x |
| [Node.js](https://nodejs.org/) (includes npm) | 22.13 or newer in the 22.x line, or 24 and newer |

PHPUnit also needs these PHP extensions: `dom`, `filter`, `json`, `libxml`,
`mbstring`, `phar`, `tokenizer`, `xmlwriter`. Most PHP installs include them.

No database or `.env` file is needed.

## Packages

`vendor/` and `node_modules/` are not in Git, so every fresh clone has to
install these packages.

**PHP (`composer install`)**

| Package | Version | Used for |
| --- | --- | --- |
| `phpunit/phpunit` | ^12.0 | Testing (dev only) |

Composer also generates the autoloader, so the site will not run without this step.

**JavaScript (`npm ci`)**

| Package | Version | Used for |
| --- | --- | --- |
| `vite` | ^8.4.6 | Building CSS and JS (dev only) |
| `tailwindcss` | ^4.3.5 | Styling (dev only) |
| `@tailwindcss/vite` | ^4.3.5 | Tailwind plugin for Vite (dev only) |
| `alpinejs` | ^3.17.6 | Interactivity |
| `lucide` | ^1.96.0 | Icons |

## Setup

Run all commands from the project root.

### 1. Install the PHP packages

```sh
composer install
```

### 2. Install the JavaScript packages

```sh
npm ci
```

### 3. Create the Vite config

Skip this step if `vite.config.js` already exists. Without it, the build fails
with `Cannot resolve entry module index.html`.

Create `vite.config.js` in the project root:

```js
import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [tailwindcss()],
    publicDir: false,
    build: {
        outDir: 'public/build',
        emptyOutDir: true,
        rollupOptions: {
            input: 'resources/js/app.js',
            output: {
                entryFileNames: 'app.js',
                assetFileNames: 'app[extname]',
            },
        },
    },
});
```

### 4. Build the CSS and JavaScript

```sh
npm run build
```

This creates `public/build/app.css` and `public/build/app.js`, which the layout loads.

### 5. Start the site

```sh
php -S localhost:8000 -t public
```

Open <http://localhost:8000>.

## Development

Keep two terminals open:

```sh
npm run dev
```

```sh
php -S localhost:8000 -t public
```

`npm run dev` rebuilds the assets when files change. Refresh the browser to see
the result.

## Troubleshooting

| Problem | Fix |
| --- | --- |
| `vendor/autoload.php` not found | Run `composer install` |
| `'vite' is not recognized` or `vite: not found` | Run `npm ci` |
| `Cannot resolve entry module index.html` | Create `vite.config.js` (step 3) |
| Page has no styling, or `/build/app.css` returns 404 | Run `npm run build` |
