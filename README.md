# NP System 1.1.0

A modular child block theme for the installed Ipsum parent theme (`ipsum`). The theme ZIP does not include WordPress, Ipsum, ACF PRO, Contact Form 7 or paid assets.

## Requirements

- A working WordPress installation.
- The Ipsum parent theme installed. Activate Ipsum before activating NP System.
- ACF (free or PRO) is optional for field groups and Local JSON; ACF PRO is required for the bundled ACF blocks. Native Gutenberg blocks do not require ACF.

## Local setup

1. Copy or clone this repository into your WordPress themes directory as `wp-content/themes/np-system/`. For this XAMPP installation, that is `D:\xampp85\htdocs\wpnew\wp-content\themes\np-system\`.
2. In the WordPress admin, go to Appearance > Themes and activate NP System. Keep the Ipsum parent theme installed.
3. Create or edit a Page named Rewind Studio. In its page settings, select Template > Rewind Studio and save.
4. Add and arrange Gutenberg blocks on the page. Edit the Rewind Studio header and footer from Appearance > Editor > Patterns > Template Parts.
5. Test changes on a local or staging site before deploying them to production.

The Rewind Studio page starts with editable page content; the theme does not automatically create page content, database menus, or migrate Site Editor customizations.

## How the theme works

- Shared setup lives in `functions.php` and `inc/`; `theme.json`, `style.css`, and `parts/` provide shared theme configuration and styles.
- Each landing page is a module in `landing-pages/<slug>/`. A module is discovered when it has a matching `templates/<slug>.html` template. Its assets and blocks are kept inside that module.
- The theme loads shared CSS site-wide and loads a module's CSS and JavaScript only for a page using that module's template. Module styles and scripts should be scoped to that module.
- Block metadata is discovered from each module's `blocks/` directory. ACF Local JSON is loaded from both the shared `acf-json/` directory and module-specific `acf-json/` directories.
- WordPress Site Editor customizations are stored in the site's database and are not included in this repository. Back them up separately.

## Install / update

1. Back up the current theme directory, database and any customizations made since the original ZIP.
2. Keep Ipsum installed. Upload this ZIP under Appearance > Themes > Add New > Upload Theme. If WordPress offers to replace the existing NP System theme, review and accept the replacement. Keep the directory name `np-system`.
3. Activate NP System. Create or edit a Page named Rewind Studio. In the page settings, select Template > Rewind Studio, then save. Visit that page's permalink. The page content is intentionally left editable/empty until you build the Gutenberg sections.
4. Edit Rewind Studio Header and Rewind Studio Footer under Appearance > Editor > Patterns > Template Parts. Select each Navigation block and create/save a distinct named menu (e.g. Rewind Studio Primary, Rewind Studio Footer). Defaults are inline links; no database menus or IDs are installed automatically. Do not reuse another module's saved menu unless intended.
5. Give your sections the HTML anchors `about`, `services`, `work`, `contact`. Replace placeholder social URLs, studio copy and branding. Same-page fragment links are intentional.
6. If previous Site Editor customizations override files, back them up and reset only the relevant template/part customizations, then reapply intentional changes. This ZIP cannot migrate your live database. Generic page/front-page/project templates continue to reference the parent theme's generic header/footer.

## Push this theme to GitHub

1. Create a new, empty repository on GitHub named `np-system`. Do not initialize it with a README, `.gitignore`, or license; this local repository already has its own history and files.
2. From this theme's directory, review the files that will be published:

   ```sh
   git status
   ```

   The `.gitignore` excludes local environment files, dependencies, logs, editor files, and other local-only files. Check the list carefully and never push credentials, database dumps, or private customer data.
3. Add the GitHub repository as the remote, replacing `YOUR-USERNAME` with your GitHub username:

   ```sh
   git remote add origin https://github.com/YOUR-USERNAME/np-system.git
   ```

4. Stage and commit the changes you want to publish:

   ```sh
   git add .
   git status
   git commit -m "Prepare NP System theme"
   ```

   If Git reports that there is nothing to commit, the current files are already committed.
5. Push the current `master` branch to GitHub:

   ```sh
   git push -u origin master
   ```

   GitHub may ask you to authenticate. Use Git Credential Manager or a GitHub personal access token when prompted; never put a token in the remote URL or commit it to the repository.

For later updates, review `git status`, then run `git add .`, `git commit -m "Describe your changes"`, and `git push`. Pushing the repository does not automatically update a live WordPress site; deploy the theme separately after testing.

## Module contract

```
np-system/
  functions.php             # shared bootstrap
  style.css                 # neutral global utilities
  theme.json                # shared block theme configuration
  inc/                      # shared module/asset/block/ACF helpers
  templates/<slug>.html
  parts/<slug>-header.html
  parts/<slug>-footer.html
  landing-pages/<slug>/
    assets/css/style.css
    assets/js/main.js
    assets/fonts/
    assets/images/
    blocks/<block>/block.json
    acf-json/
  acf-json/                 # shared ACF JSON fallback
```

For another landing page, use a lowercase hyphenated slug (e.g. `creative-agency`). Copy the Rewind template and parts under the new filenames, update all slugs/classes/content, create its module directory and assets, and add entries under `customTemplates` and `templateParts` in theme.json. The loader requires a matching `templates/<slug>.html` and module directory. Select the new template on the new WordPress page. No new PHP enqueue or registration hooks are needed. Use independent core Navigation blocks and a separate saved menu for each part. Use a dedicated image or paragraph brand, not the global Site Title or Site Logo.

## CSS and JS

Frontend enqueues global CSS and only the assigned page module's main CSS/JS. Generic pages and posts receive only the global theme CSS (in addition to WordPress, parent theme and plugin assets). A static homepage assigned a module template is prioritized through `frontpage_template_hierarchy`. The block editor loads all modules' scoped CSS to support template switching and standalone part editing; module frontend JS is not loaded there. Each module's CSS must scope rules to unique brand classes (`.lp-rewind-studio`, `.rewind-header`, `.rewind-footer`); scope JS to the matching wrapper. Parent/theme.json and plugin assets are still shared; use block-specific asset metadata and conditional third-party library enqueues as needed.

The Rewind header has a solid background until the hero exists. To overlay it, add `rewind-overlay-header` to both the className attribute and the class attribute of the outer group in `templates/rewind-studio.html` (or add it to the outer Group's Additional CSS classes in Site Editor). Reserve adequate top padding in the hero. Footer uses a placeholder gradient; add the original graphic to module assets and update CSS. Mobile layout and visual fidelity need browser testing with final fonts and assets.

## ACF and native blocks

Add block folders under each module's `blocks/`, containing a valid block.json plus rendering/styles/scripts as needed. The system discovers and registers these on init. ACF blocks require a legitimate ACF PRO installation; native blocks do not. Use unique block names (`acf/rewind-hero`, `acf/creative-agency-hero`) and set the block category to the module slug (`rewind-studio`). Module categories are registered automatically; all registered blocks are available in the inserter. No actual ACF content blocks are bundled because the original theme did not include them.

ACF Local JSON reads the shared default directory and each module's `acf-json/`. With ACF 6.2+, new field groups targeting blocks exclusively within one module save to its writable module directory; existing module JSON stays there. Shared or ambiguous field groups use the default save path. For other ACF items, export/move JSON manually into a module folder as appropriate, ensuring keys remain unique. Use one canonical JSON file per key. Do not commit credentials. Configure CF7 forms, SMTP, and portfolio post types separately. The existing `single-project.html` template is retained but no project CPT is created by this update.

## Verification

PHP syntax, theme JSON, template references, ZIP integrity and a stubbed asset/module routing test were checked. No running WordPress/Ipsum/ACF instance was available. Test the installation, menu editing, actual homepage routing, editor canvas, mobile navigation, and form delivery on staging before production. The original ZIP remains unchanged.
