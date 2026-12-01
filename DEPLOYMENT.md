# Deploying to Hostinger with GitHub

Once this is set up, every change merged into the `main` branch on GitHub goes live on **mohaddam.com** automatically.

> Articles, gallery photos and messages live only on the server (database + `/uploads`). Deployments never touch them.

**Plan:** first launch on Hostinger's **free temporary domain** (e.g. `something-123456.hostingersite.com`) so you and the client can review everything privately. When he approves, switch to **mohaddam.com** (see the end of this guide). Nothing has to be rebuilt.

---

## 0. Create the website on a temporary domain

hPanel → **Websites** → **Add website** (or **Create or migrate a website**)

1. Choose **Empty website / Custom PHP** (not WordPress, not the Website Builder).
2. When asked for a domain, choose **Use a temporary domain**. Hostinger creates a free address ending in `.hostingersite.com`.
3. Open the new website's **Manage** page. Do steps 1–7 below *on this website*.
4. Write down the temporary address. In step 4 it goes into `base_url`.

> On the temporary domain, keep `'noindex' => true` in `config.php` (the default). This hides the preview from Google, so the temporary address never competes with mohaddam.com in search results.

## 1. Set the PHP version

hPanel → **Websites** → *mohaddam.com* → **Manage** → **Advanced → PHP Configuration**

- Choose **PHP 8.2** (anything from 8.1 up works).
- Under **PHP options**, set:
  - `upload_max_filesize` = **64M**
  - `post_max_size` = **64M**
  - `memory_limit` = **512M** (needed to resize large phone photos)
- Make sure the **gd**, **fileinfo**, **exif** and **pdo_mysql** extensions are enabled. They are on by default.

## 2. Create the database

hPanel → **Databases → MySQL Databases**

1. Create a database and a user, for example `u123456789_mohaddam` / `u123456789_admin`.
2. Write down the **database name**, **username** and **password**.

## 3. Connect GitHub (auto deployment)

hPanel → **Advanced → GIT**

1. **Empty `public_html` first.** Use File Manager and delete Hostinger's default `default.php` and any other files. Git can only deploy into an empty folder.
2. The repository is private, so Hostinger shows an **SSH key** on the GIT page. Copy it.
   In GitHub, open the repository → **Settings → Deploy keys → Add deploy key**, paste the key, give it a name like "Hostinger", leave *Allow write access* **unticked**, then save.
3. Back in hPanel, fill in:
   - **Repository:** `git@github.com:mizaaaan/mohadamlegal.git`
   - **Branch:** `main`
   - **Directory:** leave **empty** (this deploys into `public_html`)
4. Click **Create**, then **Deploy**.
5. Turn on **Auto Deployment** and copy the **Webhook URL**.
   In GitHub, open the repository → **Settings → Webhooks → Add webhook**:
   - Payload URL: *(paste the webhook URL)*
   - Content type: `application/json`
   - Event: *Just the push event*
   - Save

From now on, every push or merge to `main` deploys automatically.

## 4. Create `config.php` on the server (one time only)

hPanel → **File Manager** → `public_html`

1. Right-click `config.sample.php` → **Copy**, and name the copy `config.php`.
2. Edit `config.php`:
   ```php
   'base_url' => 'https://your-temporary-name.hostingersite.com', // later: https://mohaddam.com
   'db' => [
       'driver' => 'mysql',
       'host'   => 'localhost',
       'port'   => 3306,
       'name'   => 'u123456789_mohaddam',   // from step 2
       'user'   => 'u123456789_admin',      // from step 2
       'pass'   => 'your-database-password',
   ],
   'mail_from' => 'no-reply@mohaddam.com',
   'noindex' => true,   // keep true while on the temporary domain
   'debug' => false,
   ```
3. Save. Git ignores `config.php`, so deployments never overwrite it and the password never goes to GitHub.

## 5. Turn on SSL (HTTPS)

hPanel → **Security → SSL** → install the free SSL certificate.
The temporary `.hostingersite.com` address usually has SSL already. For `mohaddam.com`, install it when you switch domains.
The site redirects all visitors to `https://` automatically.

## 6. Create an email address for the contact form

hPanel → **Emails** → create `no-reply@mohaddam.com` (or whatever you put in `mail_from`).
Contact-form messages are sent to the email set in **Dashboard → Settings**, and every message is also saved in **Dashboard → Messages**.

> While on the temporary domain, contact-form **emails may not arrive** because the mohaddam.com mailbox isn't connected yet. That's expected. Messages are still saved in **Dashboard → Messages**. Do this step after switching to mohaddam.com.

## 7. First visit: create the admin account

Open **https://mohaddam.com**. You'll be taken to the setup page:

1. Enter Mohammad Adam's name, email and a strong password (at least 10 characters).
2. Leave **"Add sample articles and gallery photos"** ticked to see how the site looks with content. These samples can be deleted later.
3. Click **Create account**. The setup page then locks itself and can't be used again.

The dashboard is at **https://mohaddam.com/admin**.

## 8. Hand-over checklist for the client

In **Dashboard → Settings**:

- [ ] Upload a professional **portrait photo** (vertical, high quality)
- [ ] Check the name, title, email, phone, WhatsApp and office address
- [ ] Add LinkedIn / Instagram / X links
- [ ] Update the home-page numbers (years, matters, clubs, jurisdictions)

Then:

- [ ] **Articles:** delete the 3 sample articles and write the first real one
- [ ] **Gallery:** delete the sample images and upload real photos
- [ ] Ask the developer to update the About-page biography, career timeline and credentials, which are currently sample text in `app/views/about.php`

---

## Switching from the temporary domain to mohaddam.com

When the client approves the preview:

1. hPanel → the website → **Manage** → **Dashboard** → **Connect domain** (or *Change domain*), and choose **mohaddam.com**. Hostinger moves the site, so files, database and uploads stay as they are.
2. hPanel → **Security → SSL**: install the free SSL certificate for `mohaddam.com`.
3. In **File Manager**, edit `config.php`:
   - `'base_url' => 'https://mohaddam.com',`
   - `'noindex' => false,` (Google can now index the site)
4. Check that the Git **Auto Deployment** is still connected (Advanced → GIT). If Hostinger changed the webhook URL, update it in GitHub → Settings → Webhooks.
5. Optional: add the site to [Google Search Console](https://search.google.com/search-console) and submit `https://mohaddam.com/sitemap.xml`.

## Making changes later

1. Edit the code (or ask Claude), commit and push to a branch.
2. Open a pull request on GitHub and merge it into `main`.
3. Hostinger deploys within a few seconds. Content in the dashboard is unaffected.

## Troubleshooting

| Problem | Fix |
|---|---|
| "Almost there — copy config.sample.php" | `config.php` is missing (step 4). |
| Database connection error | Check the database name, user and password in `config.php`. |
| Photo upload fails for large photos | Raise `upload_max_filesize` / `post_max_size` (step 1). |
| Contact emails don't arrive | Create the `mail_from` mailbox (step 6) and check spam. Messages are always saved in the dashboard. |
| Forgot the admin password | In hPanel → phpMyAdmin, empty the `users` table and visit `/admin/setup` again. Content is kept. |
| Deployment doesn't run | Check the GitHub webhook's "Recent deliveries" and the Deploy key (step 3). |
