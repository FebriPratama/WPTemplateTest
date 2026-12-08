# Fresh Consultant

[Panduan instalasi dan penggunaan AI](README.id.md)

A classic PHP WordPress theme for the three supplied Fresh Consultant designs. The theme uses the Bootstrap 5.3.9 grid, navbar, dropdown, collapse, buttons and forms. Bootstrap Icons 1.13.2 and the Montserrat and Inter variable fonts are bundled locally.

**Requirements** WordPress 6.6 or later and PHP 8.1 or later. The sample installer requires WordPress image processing with WebP support and a writable Media Library. Forms use WordPress mail. No plugin is required by the theme.

## Installation

1. Clone or download this repository, name the resulting directory `fresh-consultant`, and copy it into `wp-content/themes/`. Activate **Fresh Consultant** under **Appearance → Themes**.
2. To reproduce the supplied layouts quickly, open **Appearance → Konten contoh Fresh** and select **Pasang konten contoh**. This adds editable pages, course posts, Media Library images, filter categories, and menus. It fills empty theme settings and assigns the catalog to the front page when a static front page is unassigned. On a fresh site, this takes the place of the default latest-posts home. Review and replace the sample material before publishing.
3. In **Settings → Reading**, verify the static homepage and posts page. In **Appearance → Menus**, assign **Navigasi utama** and **Navigasi footer**. The primary menu supports one level of submenu links. The parent label remains a clickable link.
4. In **Appearance → Customize → Site Identity**, choose a logo. Open the **Fresh Consultant** section to assign the contact and registration pages, footer identity and contact details, white logo, badges, social links, and the registration email recipient.
5. Check the site language and time zone under **Settings → General**. The reference copy and built-in labels are in Indonesian. Theme strings use the `fresh-consultant` text domain. Imported blocks, pages, terms, and menus can be edited and translated as site content.

## Content management

| Area | Edit in WordPress |
| --- | --- |
| Catalog hero and introduction | Edit the page using **Katalog pelatihan**. Its title is the hero headline, excerpt is the short label above it, and featured image is the decorative hero photo. The block editor can add an introduction above the filters. |
| Training card and detail | Create a **Post**, assign the **Detail pelatihan** template, and set its title, featured image and image description in the Media Library. Under **Informasi pelatihan**, fill the display date and optional certification notice. Select the course categories described below. |
| Course sections and schedule | Insert **Bagian detail pelatihan** under Patterns → Fresh Consultant. Edit each heading, paragraph, Details block, checklist, and schedule table. Keep heading anchors `overview`, `kurikulum`, `persyaratan`, `fasilitas`, `metode` and `jadwal` for the matching section links. A link appears when its anchored H2 is present. |
| Registration | Assign **Pendaftaran pelatihan** to a page. Its title, excerpt, featured image and introduction blocks are editable. Select that page in the Customizer so the detail CTA opens the form with the course prefilled. The detail page also has a compact form. |
| Header and footer | Use Menus for link labels, order and destinations. Use the Customizer for the shared phone number, email, address, logos, badges, social URLs and registration recipient. Social icons appear when their URLs are configured. |
| Editorial content | Use the standard page and post editor. Ordinary posts use the normal blog template, archives, search and WordPress comments. |

### Catalog categories

The sample installer creates the native categories used to classify course posts. For a manual setup, create top-level categories with these slugs in **Posts → Categories**.

| Parent or group slug | Use |
| --- | --- |
| `fresh-certified` | Assign this category for the Sertifikasi section. |
| `fresh-non-certified` | Assign this category for the Non Sertifikasi section. |
| `fresh-training-category` | Add and assign a child such as K3 & Safety. |
| `fresh-training-method` | Add and assign a child such as Online or Tatap Muka (Offline). |
| `fresh-training-city` | Add and assign a child such as Yogyakarta. |

Use one certification group and one child per filter family. The catalog includes published, public posts using the training template. It shows 12 posts per group per page, with independent group pagination. Sort by publication date or title. The course date is editable display text. Related courses prefer the current course’s training category.

### Registration email

Set the recipient in **Appearance → Customize → Fresh Consultant**. An empty recipient uses the site administration email. The public contact email is a separate setting. Each form validates fields on the server, checks a WordPress nonce, and sends through `wp_mail()`. The recipient receives submissions by email. Review your site’s privacy text and configure a working mail transport before accepting real submissions. SMTP configuration depends on the host. The bundled forms require no mail plugin.

The three-step form uses training requirements, contact details, then review. Both forms display Indonesian validation feedback beside the affected fields. On submission, the browser moves to the success or error notification. When JavaScript is unavailable, the two field groups remain submit-capable on one page. A redirect after submission shows the result and keeps browser refresh from replaying the POST. Form values stay in the browser until submission. A failed submission asks the visitor to retry. Card hover effects, form step transitions, and notification animations respect reduced-motion preferences.

## Design decisions and assets

- **Design1.1** shows the overlaid header and photographic hero, search and category filters, two three-column card grids, and common footer. The grid is one column on phones, two at 768px, and three at 992px and above.
- **Design1.2** shows a title and photo, date, format and location, section navigation, course blocks, a compact inquiry form, and related courses. The form stacks beneath the course content on smaller screens. Course modules use native Gutenberg Details blocks so editors can manage them directly and visitors can toggle them with the keyboard.
- **Design1.3** shows the left-side illustration and the first step. Contact and review were inferred from the compact form and the three-part progress indicator. The illustration stacks above the form on smaller screens. The sample excerpt corrects “Lengkapi date” to “Lengkapi data.”
- Text sizes, blue and navy colors, card spacing, and footer structure were matched from the supplied raster references. Smaller text and interactive borders use stronger contrast. Montserrat and Inter approximate the reference because original font files were unavailable.
- The supplied PNGs were the only artwork provided. The sample photos, logo variants, and badge graphics are extracted from those images as separate assets. The catalog hero photo and the dedicated sample card crop had overlay text and controls removed from their rasters before use. Minor retouching is visible on close inspection. Replace these files through the Media Library when original brand assets are available.
- The reference has a visual example of a five-page paginator. The sample content creates two real pages per group, and the site displays only available pages and applicable links. Sample social URLs come from public company profiles and can be changed in the Customizer. Auxiliary pages have minimal editable content because their layouts were outside the supplied references.
- The sample uses the dates visible in the supplied images. The detailed course keeps its in-person method consistent across the card and detail. Confirm or replace the sample dates, contact details and certification artwork before public use.

## Search and landing-page motion

The navigation search uses a compact light panel. When it opens, focus moves to the search field. Escape closes the panel and returns focus to the search button.

The catalog hero label and headline enter separately. The label moves down and fades in, then the headline rises and fades in. The catalog search and course headings also have entrance transitions. Training cards below the initial viewport fade in and rise as they enter view. Cards entering together start 115 ms apart in reading order, up to a 575 ms delay. Each card plays once per page load. Keyboard focus reveals its card immediately. Anime.js 4.5.0 loads locally on the catalog template. It is bundled from the `animejs/animation` module so the site only ships the animation engine it uses. Visitors using reduced motion see the page in its resting state. [Anime.js documentation](https://animejs.com/documentation/animation)

## Skeleton loading

The theme shows layout-specific placeholders on public pages, with a preset 850 ms minimum after the page structure is ready. Open **Appearance → Customize → Fresh Consultant → Durasi skeleton (ms)** to set any duration from 0 to 3000 ms. Set it to **0** to disable the skeleton and remove the artificial delay.

The catalog waits for the skeleton to clear before playing its animations. Reduced-motion visitors see static placeholders, and visitors with JavaScript disabled can use the page immediately.

## Implementation and maintenance

The theme uses the native document title and head/footer hooks and leaves canonical URLs, metadata, and structured data to WordPress and SEO plugins. The featured images use WordPress attachment dimensions and responsive sources. Hero imagery loads eagerly, while catalog card images load lazily. The frontend uses local assets, and the registration scripts and course styles load on the relevant pages. The package contains the theme files and local dependencies.

Bootstrap and Bootstrap Icons use their included MIT licenses. The bundled fonts include their SIL Open Font Licenses. Production email delivery, third-party SEO or caching behavior, and field Core Web Vitals depend on the deployed site and were outside the local checks.
