<div align="center">

<a href="https://cipi.sh">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://cipi.sh/brand/cipi-logo-dark.svg">
    <img src="https://cipi.sh/brand/cipi-logo.svg" alt="Cipi" height="48">
  </picture>
</a>

# Cipi Blog · WordPress

**The same small blog as the other editions, on [WordPress](https://wordpress.org) with [Bedrock](https://roots.io/bedrock/), deployed by [Cipi](https://cipi.sh) on your own Ubuntu VPS.**

WordPress kept in Git and installed with Composer, zero-downtime releases, a theme with the shadcn/ui look — and Nginx's page cache, purged by the Cipi Cache plugin that comes preinstalled.

</div>

---

## The same blog, eight stacks

This repository is one of eight editions of the **same application**: the same pages, the same [shadcn/ui](https://ui.shadcn.com) look, the same demo posts and — where there is an admin area — the same admin account. Each is built on a different stack and deployed by [Cipi](https://cipi.sh) on a plain Ubuntu VPS.

| Edition | Stack | What it shows |
| --- | --- | --- |
| [laravel-php](https://github.com/cipi-sh/laravel-php) | Laravel · PHP-FPM | The classic: zero-downtime releases, queue, scheduler |
| [laravel-octane](https://github.com/cipi-sh/laravel-octane) | Laravel · Octane on FrankenPHP | An app kept in memory, with PHP-FPM as a safety net |
| [laravel-jit](https://github.com/cipi-sh/laravel-jit) | Laravel · PHP JIT | The JIT turned on for one app, with a CPU benchmark |
| [laravel-rust](https://github.com/cipi-sh/laravel-rust) | Laravel for Rust | A compiled binary, switched blue/green |
| [laravel-go](https://github.com/cipi-sh/laravel-go) | Laravel for Go | A compiled binary, switched blue/green |
| [symfony](https://github.com/cipi-sh/symfony) | Symfony | Doctrine migrations, Messenger, zero-downtime releases |
| **[wordpress](https://github.com/cipi-sh/wordpress)** | **WordPress (Bedrock)** | **WordPress from Git, with the Cipi page cache** |
| [node-ssr](https://github.com/cipi-sh/node-ssr) | Next.js (SSR) | A Node server, blue/green, with a seeder |

## What's inside

- **Public blog** — the home page with published posts (9 per page), and a page for each post at `/posts/{slug}/`. Drafts are never public.
- **Admin area** — WordPress's own dashboard (`/wp/wp-admin/`): write, edit, publish, unpublish and delete posts. The *Sign in* button of the theme opens WordPress's login page, styled like the rest of the blog.
- **The `cipi-blog` theme** — [`web/app/themes/cipi-blog`](web/app/themes/cipi-blog): a classic PHP theme whose markup uses the class names of the [shadcn/ui](https://ui.shadcn.com) components the React editions use, compiled by Tailwind CSS v4 into one stylesheet. No page builder, no JavaScript framework.
- **The Cipi Cache plugin, preinstalled** — [`cipi-sh/cache-wp`](https://github.com/cipi-sh/cache-wp) is required in `composer.json` and activated by the setup command: when you change a post, it purges just the pages that show it from Nginx's page cache. [Turn the cache on](#7-turn-on-the-cache) and it does the rest.
- **A setup command** — the must-use plugin [`web/app/mu-plugins/cipi-blog.php`](web/app/mu-plugins/cipi-blog.php) adds `wp cipi-blog seed`: theme, permalinks, the plugin, the demo account and posts. It also tells the footer which stack is serving.
- **Stack** — WordPress 7.2 on Bedrock, PHP 8.6, MariaDB. WordPress, the plugins and Bedrock's packages are Composer dependencies, pinned in `composer.lock`.
- **Server settings in Git** — [`cipi.yml`](cipi.yml).
- **CI/CD** — [`.github/workflows/deploy.yml`](.github/workflows/deploy.yml): on every push and pull request it installs WordPress against MariaDB, seeds it, serves it and checks the pages and the login; it deploys `main` to your Cipi server.

### The demo account

`wp cipi-blog seed` (and the `wp core install` before it, in the steps below) gives the site one administrator:

| Username | Email | Password |
| --- | --- | --- |
| `demo` | `demo@cipi.sh` | `Demo[123]@_CiPi!!!` |

WordPress accepts the email or the username on its login page.

> [!CAUTION]
> This password is public: it is written in this README. On a server reachable from the internet, change it right after the setup (see [Change the demo password](#6-change-the-demo-password)), or the dashboard is everybody's.

---

## Run it on your computer

### What you need

| Tool | Version |
| --- | --- |
| PHP | 8.6 or newer, with `mysqli`, `mbstring`, `intl` |
| Composer | 2 |
| Node.js | 22 or newer (for the stylesheet only) |
| MariaDB | 10.11+ (or MySQL 8) |
| [WP-CLI](https://wp-cli.org) | 2.x |

### Step by step

```bash
# 1. Get the code
git clone https://github.com/cipi-sh/wordpress.git cipi-blog
cd cipi-blog

# 2. Install WordPress, the plugins and the theme's stylesheet
composer install
npm install && npm run build                 # web/app/themes/cipi-blog/build/app.css

# 3. A database, and the configuration
mysql -u root -p -e "CREATE DATABASE blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
cp .env.example .env
#    then edit DB_USER and DB_PASSWORD in .env, and replace every 'generateme'
#    with a long random string (https://roots.io/salts.html makes a set)

# 4. Install the site, then set the blog up
wp core install --url=http://localhost:8000 --title="Cipi Blog" \
    --admin_user=demo --admin_email=demo@cipi.sh --admin_password='Demo[123]@_CiPi!!!' --skip-email
wp cipi-blog seed

# 5. Start
php -S localhost:8000 -t web
```

Open <http://localhost:8000> for the blog and <http://localhost:8000/wp/wp-admin/> for the dashboard. `npm run dev` rebuilds the stylesheet while you change the theme.

### Useful commands

```bash
wp cipi-blog seed               # again: restores the demo posts, keeps yours, leaves the password alone
wp post list --post_status=any  # the posts
wp cipi-cache status            # the Cipi Cache plugin (on your computer there is no Cipi to reach)
composer lint                   # code style (Laravel Pint, PER)
composer lint:fix
```

---

## Deploy it with Cipi

This takes a fresh Ubuntu VPS to a live blog with HTTPS and its page cache. Commands that start with `sudo cipi` run **on the server**, over SSH.

### 1. A server with Cipi

You need a fresh **Ubuntu 24.04 or 26.04** server (a real VM, not a container), ports 22, 80 and 443 open, and a domain whose `A` record points at it.

```bash
ssh root@your-server
wget -O - https://cipi.sh/setup.sh | bash
```

The install takes about ten minutes. From then on, connect as the `cipi` user and run every command with `sudo cipi …` ([installation guide](https://cipi.sh/docs/installation)).

### 2. Create the app

Point `blog.example.com` (your domain) at the server, then:

```bash
sudo cipi app create --wordpress --user=blog --domain=blog.example.com \
    --repository=https://github.com/cipi-sh/wordpress.git --docroot=web \
    --php=8.6 --node-build='npm ci && npm run build'
```

| Flag | Why |
| --- | --- |
| `--wordpress` | The *WordPress* app type: WordPress from Git, a new release for every deploy, an atomic switch, a rollback |
| `--user=blog` | The app's name and its Linux user |
| `--domain` | The domain Nginx answers on; it becomes `WP_HOME` |
| `--repository` | This repository. A public repository given by its `https://` address needs no deploy key. For your fork, use its SSH address (`git@github.com:you/wordpress.git`) and add the deploy key Cipi prints (`sudo cipi deploy blog --key`) as a read-only key |
| `--docroot=web` | A Bedrock project: Nginx serves `web/`, WordPress is in `web/wp` |
| `--php=8.6` | The PHP the app runs on, the version `composer.json` asks for (8.6 or newer). Servers installed with Cipi 5.9.1 or later have it as their default; on an older one, `sudo cipi php install 8.6` first |
| `--node-build` | Builds the theme's stylesheet in every release |

WordPress runs on MariaDB (or MySQL) only, and that is the database Cipi makes. It also writes `~/shared/.env`, which Bedrock reads: the database, the eight salts, `WP_HOME` and `WP_SITEURL` on `https://`, `DISALLOW_FILE_MODS=true` (the code comes from Git) and `DISABLE_WP_CRON=true` (cron runs from the app's crontab, every minute). Nothing to edit before the first deploy.

**Save the summary**: the database password is shown once.

### 3. Deploy

```bash
sudo cipi deploy blog
```

What happens, in a new folder `~/releases/N` while the live release keeps serving:

1. **Clone** the commit and link `.env` and `web/app/uploads` from `~/shared`.
2. **Composer** — `composer install --no-dev`: WordPress into `web/wp`, the Cipi Cache plugin into `web/app/plugins`.
3. **Assets** — `npm ci && npm run build`: the theme's stylesheet.
4. **Check** — the release has a WordPress to serve (`web/index.php`, `web/wp/wp-settings.php`), or the deploy stops with the site as it was.
5. **Switch** — `current` points at the new release in one step. With the page cache on, it is emptied.

### 4. HTTPS

```bash
sudo cipi ssl install blog
```

`WP_HOME` already starts with `https://`: nothing to change in WordPress.

### 5. Install WordPress and set the blog up

WP-CLI, once per server, then the two commands that make the site — run by Cipi as the app's user, in the live release:

```bash
sudo cipi package install wp-cli

sudo cipi app run blog wp core install --url=https://blog.example.com --title='Cipi Blog' \
    --admin_user=demo --admin_email=demo@cipi.sh --admin_password='Demo[123]@_CiPi!!!' --skip-email

sudo cipi app run blog wp cipi-blog seed
```

The seed command switches to the `cipi-blog` theme, sets the permalinks (`/posts/%postname%/`), activates Cipi Cache, removes WordPress's sample post and page, and writes the demo posts. It can run again at any time: it restores the demo posts, keeps the posts you added and leaves the account's password as it is.

Prefer the browser? Open `https://blog.example.com/wp/wp-admin/install.php`, create the `demo` user there, then run only `wp cipi-blog seed`.

Open `https://blog.example.com` — and `https://blog.example.com/wp/wp-admin/` for the dashboard.

### 6. Change the demo password

In the dashboard: **Users → Profile → Set New Password**. Or from the server:

```bash
sudo cipi app run blog wp user update demo --user_pass='a-long-new-password'
```

(the password then ends up in the shell history).

### 7. Turn on the cache

The Cipi Cache plugin is already installed and active, but it has nothing to purge until the server keeps pages. One command:

```bash
sudo cipi cache blog on
```

```text
✓ Page cache on for 'blog' — pages kept 10m, up to 256m on disk
```

From now on Nginx keeps each page PHP makes for a visitor who is not signed in, and answers the next visitors from it — PHP does not even start. Check it: ask for the same page twice and look at the header Cipi adds.

```bash
curl -sI https://blog.example.com/ | grep -i x-cache-status    # X-Cache-Status: MISS
curl -sI https://blog.example.com/ | grep -i x-cache-status    # X-Cache-Status: HIT
```

| `X-Cache-Status` | Means |
| --- | --- |
| `MISS` | Not kept yet: PHP made it, and it is kept now |
| `HIT` | Answered from the cache, without PHP |
| `BYPASS` | Never cached, on purpose: you are signed in, `/wp/wp-admin`, the login page, the REST API, a `POST`… |

**Check that the plugin reaches Cipi** — in the dashboard, **Cipi Cache → Check the connection**, or:

```bash
sudo cipi app run blog wp cipi-cache status
```

Now an edit no longer waits for pages to expire: save a post and the plugin purges its page, the home page and its pagination, the feeds and the sitemaps — and nothing else. So the pages can be kept much longer:

```bash
sudo cipi cache blog ttl 8h
```

More, when you need it:

```bash
sudo cipi cache blog                         # on or off, how long, how many pages are kept
sudo cipi cache blog purge /posts/hello-from-cipi/ '/page/*'   # some pages, by hand
sudo cipi cache blog clear                   # every page (a deploy does it by itself)
sudo cipi cache blog storage memory          # keep the pages in RAM, for a slow disk
sudo cipi cache blog off                     # back to PHP for every request
```

In the dashboard, the toolbar has *Purge this page* and the list of posts *Purge from cache*. The panel has the same settings in the app's **Cache** tab.

> [!NOTE]
> **The object cache.** `sudo cipi cache blog object on` gives a WordPress a Valkey of its own and writes its `WP_REDIS_*` lines into the `wp-config.php` Cipi manages. A Bedrock site has no such file: its configuration is in Git (`config/application.php`), so Cipi refuses rather than write lines a deploy would remove. A blog read by anonymous visitors is served by the page cache anyway; the object cache helps the dashboard and signed-in users. The full guide: [Cache WordPress with Cipi](https://cipi.sh/guides/wordpress-cache).

### 8. Server settings from `cipi.yml`

[`cipi.yml`](cipi.yml) keeps this app's server settings in Git: the PHP version (8.6) and settings of the app, how many releases to keep, a database snapshot before each deploy and the stylesheet build.

```bash
sudo cipi yml validate blog
sudo cipi yml plan blog      # shows what would change
sudo cipi yml apply blog     # applies it, all or nothing
sudo cipi yml auto blog on   # from now on, after every successful deploy
```

To have Cipi probe `/` every five minutes and roll back an unhealthy release by itself, uncomment the `health:` block with your domain.

---

## Deploy from GitHub Actions

[`.github/workflows/deploy.yml`](.github/workflows/deploy.yml) runs the tests on every push and pull request, and deploys `main` to your Cipi server once they pass:

| Job | When | What |
| --- | --- | --- |
| **WordPress** | every push and pull request | `composer install`, Pint, the stylesheet build, then `wp core install` and `wp cipi-blog seed` against a MariaDB service, the site served with PHP and its pages, the 404 of a draft and the login checked |
| **Deploy with Cipi** | pushes to `main` (and *Run workflow*), after the tests | asks your server to deploy, checks the health URL, rolls back if the new release does not answer |

The deploy job is **skipped until you configure it**, so forks and pull requests stay green. The server still does the build: CI gives the order and waits for the result. The script it runs is [`.github/cipi-deploy.sh`](.github/cipi-deploy.sh).

### 1. Choose how CI reaches the server

| | API (recommended) | SSH |
| --- | --- | --- |
| The secret can | deploy, roll back, read the status — nothing else | run any `cipi` command as root |
| Server needs | the Cipi API installed on a domain of its own | port 22 open to GitHub's runners |
| Waits for the result | yes (polls the deploy job) | yes |

### 2a. Set it up with the API

On the server, once. The API is a separate app on its own domain: point `api.example.com` at the server first.

```bash
sudo cipi api api.example.com
```

Create a token that can only deploy:

```bash
sudo cipi api token create --name=github-blog --abilities=deploy-manage --expires=2027-12-31
```

The token is shown once. In GitHub, open the repository → **Settings → Secrets and variables → Actions**:

| Kind | Name | Value |
| --- | --- | --- |
| Secret | `CIPI_API_URL` | `https://api.example.com` |
| Secret | `CIPI_API_TOKEN` | the token |
| Variable | `CIPI_APP` | `blog` |
| Variable | `HEALTH_URL` | `https://blog.example.com/` |

If the API is limited by IP (`sudo cipi api ip-whitelist`), remember that GitHub's hosted runners change address at every run.

### 2b. Or set it up with SSH

On your computer, make a key used only by CI and authorize it on the server:

```bash
ssh-keygen -t ed25519 -C "github-blog" -f ./ci_deploy -N ""
ssh cipi@your-server "sudo cipi ssh add '$(cat ./ci_deploy.pub)'"
ssh-keyscan -t ed25519 your-server        # → SERVER_KNOWN_HOSTS
```

| Kind | Name | Value |
| --- | --- | --- |
| Secret | `SERVER_HOST` | the server's IP or hostname |
| Secret | `SERVER_SSH_KEY` | the whole content of `./ci_deploy` |
| Secret | `SERVER_KNOWN_HOSTS` | the `ssh-keyscan` line (check its fingerprint against the server's) |
| Variable | `CIPI_DEPLOY_VIA` | `ssh` |
| Variable | `CIPI_APP` | `blog` |
| Variable | `HEALTH_URL` | `https://blog.example.com/` |

Then delete `./ci_deploy` and `./ci_deploy.pub` from your computer.

### 3. Optional settings

| Variable | Default | Meaning |
| --- | --- | --- |
| `CIPI_DEPLOY_VIA` | `api` | `api` or `ssh` |
| `CIPI_DEPLOY_TIMEOUT` | `15` | Minutes to wait for the deploy over the API. |

The job runs in the GitHub **environment** `production`: under **Settings → Environments → production** you can require a reviewer before each deploy, or keep the secrets there instead of at repository level.

### 4. One trigger per app

Cipi also deploys on `git push` through its own webhook. With the pipeline in charge, turn that off, or every push deploys twice (and the second deploy hits the lock):

```bash
sudo cipi app webhook auto blog off
```

If you turn on `rollback_on_unhealthy` in `cipi.yml`, Cipi rolls back an unhealthy release by itself: the pipeline then turns red without a second rollback being needed.

### 5. Try it

Push a commit to `main` and open the **Actions** tab: *WordPress* run first, then *Deploy with Cipi*. On the server:

```bash
sudo cipi deploy blog --status     # running, queued or idle
sudo cipi deploy blog --audit      # who deployed what, from where
```

If you'd rather deploy on every push **without** tests, skip this section: the Cipi webhook does it ([auto-deploy](https://cipi.sh/docs/auto-deploy)).

---

## Everyday operations

```bash
sudo cipi app show blog                    # everything about the app
sudo cipi app env blog                     # edit ~/shared/.env
sudo cipi deploy blog --rollback           # back to the previous release
sudo cipi app run blog wp plugin list
sudo cipi app run blog wp core update-db   # after WordPress itself is updated
sudo cipi app run --commands blog          # the WP-CLI commands worth a click
sudo cipi app logs blog --types            # every log the app has
sudo cipi cache blog                       # the page cache
```

**Plugins and updates come from Git.** wp-admin shows no plugin installer and no update buttons (`DISALLOW_FILE_MODS`): a plugin added there would live in one release and vanish with the next deploy. Add it with Composer and push:

```bash
composer require wp-plugin/redirection      # plugins and themes of wordpress.org, from WP Packages
composer update roots/wordpress             # a WordPress update
git commit -am "Add Redirection" && git push
```

WordPress writes no log until asked. To look into a problem, send it outside the releases:

```bash
sudo cipi app env blog --set=WP_DEBUG=true
sudo cipi app env blog --set=WP_DEBUG_LOG=/home/blog/logs/wordpress.log
sudo cipi app logs blog --type=wordpress
```

Turn `WP_DEBUG` off again when you are done. A rollback moves the code back, not the database.

## Where things are

```text
web/app/themes/cipi-blog/
├── functions.php              # stylesheet, title, login page, the shadcn/ui class names
├── header.php · footer.php    # the same header and footer as the other editions
├── index.php · single.php     # home (with pagination) and post
├── page.php · 404.php
├── parts/                     # logo, post card, post body, pagination
├── icons.php                  # the Lucide icons the theme uses
└── assets/app.css             # Tailwind v4 source, built to build/app.css
web/app/mu-plugins/cipi-blog.php   # wp cipi-blog seed, and what the footer says about the stack
data/posts.json                # the demo posts, the same in every edition
config/application.php         # Bedrock: WordPress's configuration, read from .env
composer.json · composer.lock  # WordPress, Cipi Cache, Bedrock's packages
cipi.yml                       # server settings
.github/workflows/deploy.yml   # CI/CD
```

## Troubleshooting

| Problem | Fix |
| --- | --- |
| The page has no styles | The stylesheet was not built: `sudo cipi app edit blog --node-build='npm ci && npm run build'` (or `node_build` in `cipi.yml`), then deploy |
| Every post answers `404` | The permalinks were not written: run `wp cipi-blog seed` again, or `sudo cipi app run blog wp rewrite flush` |
| *Error establishing a database connection* | Check the `DB_*` lines: `sudo cipi app env blog` |
| `WP-CLI is not installed on this server` | `sudo cipi package install wp-cli` |
| The deploy stops at *wp-settings.php not found* | Composer did not install WordPress: look at the deploy log, `sudo cipi app logs blog --type=deploy` |
| Cipi Cache says it cannot reach Cipi | The page cache is off: `sudo cipi cache blog on` |
| Always `MISS` | A plugin sends a cookie to everyone (often a PHP session): `curl -sI <page>` shows the headers |
| Always `BYPASS` in the browser | You are signed in: try a private window |
| No *Add New* under Plugins | On purpose: plugins come from `composer.json`, then a deploy |
| The CI deploy job is skipped | The variable `CIPI_APP` is missing, or the push is not on `main` |
| CI: `401` from the API | The token expired or lacks `deploy-manage`: `sudo cipi api token list` |

More: [WordPress apps on Cipi](https://cipi.sh/docs/wordpress-apps) · [WordPress from Git with zero-downtime deploys](https://cipi.sh/guides/wordpress-git-zero-downtime) · [Cache WordPress with Cipi](https://cipi.sh/guides/wordpress-cache) · [CI pipelines](https://cipi.sh/docs/ci-pipelines).

## License

MIT. Built on [Bedrock](https://github.com/roots/bedrock) by Roots (MIT, see [LICENSE-bedrock.md](LICENSE-bedrock.md)). [Cipi](https://cipi.sh) is free and open source under the MIT license — made in Italy by [Andrea Pollastri](https://web.ap.it).
