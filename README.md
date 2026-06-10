# Class Reunion — WordPress Theme

A fully-featured, dark-themed WordPress theme built specifically for **high school class reunion websites**. Comes with every page, section, and feature a reunion committee needs — out of the box, no coding required to get running.

Built with a classic PHP WordPress theme architecture. No page builder, no dependencies, no bloat.

---

## What's Included

- **11 page templates** — Home, About, Directory, Then & Now, Memory Lane, Roll Call, In Memoriam, Reunion Weekend, Hall of Fame, Superlatives, Register
- **5 Custom Post Types** — manage all dynamic content from the WordPress dashboard
- **Live search + filter** on the Class Directory
- **Countdown timer** that counts down to reunion night
- **Spotify music player** — embed your era's playlist as a floating widget
- **Registration form** — submissions emailed directly to the admin
- **Fully responsive** — mobile navigation with hamburger menu, responsive grids
- **Zero plugin dependencies** — works on any standard WordPress install

---

## Table of Contents

1. [Requirements](#requirements)
2. [Installation](#installation)
3. [WordPress Configuration](#wordpress-configuration)
   - [Set the Front Page](#set-the-front-page)
   - [Create Pages](#create-pages)
   - [Set Up the Navigation Menu](#set-up-the-navigation-menu)
4. [Adding Content](#adding-content)
   - [Class Directory](#class-directory)
   - [Then & Now Photos](#then--now-photos)
   - [Memory Lane](#memory-lane)
   - [In Memoriam](#in-memoriam)
   - [Hall of Fame](#hall-of-fame)
   - [Senior Superlatives](#senior-superlatives)
5. [Customization](#customization)
   - [School Name & Branding](#school-name--branding)
   - [Colors & Fonts](#colors--fonts)
   - [Reunion Date & Location](#reunion-date--location)
   - [Spotify Playlist](#spotify-playlist)
   - [Registration Form Email](#registration-form-email)
   - [Social Media Links](#social-media-links)
   - [School Logo](#school-logo)
6. [File Structure](#file-structure)
7. [Tips & FAQ](#tips--faq)

---

## Requirements

- WordPress **6.0 or higher**
- PHP **8.0 or higher**
- Any standard WordPress host (Bluehost, SiteGround, WP Engine, Namecheap, etc.)
- No premium plugins required

---

## Installation

### Step 1 — Upload the theme

**Option A: WordPress Dashboard (easiest)**
1. Log in to your WordPress admin panel (`yoursite.com/wp-admin`)
2. Go to **Appearance → Themes**
3. Click **Add New → Upload Theme**
4. Click **Choose File**, select the theme `.zip` file, and click **Install Now**
5. Click **Activate**

**Option B: via FTP / File Manager**
1. Connect to your server via FTP (FileZilla) or your host's File Manager
2. Navigate to `wp-content/themes/`
3. Upload the entire theme folder
4. In your WordPress admin go to **Appearance → Themes** and click **Activate**

### Step 2 — Verify activation

After activating, visit your site. You should see the dark reunion design. Pages will be mostly empty until you complete the configuration steps below.

---

## WordPress Configuration

### Set the Front Page

WordPress defaults to showing a blog feed as the homepage. You need to switch it to a static page.

1. Go to **Settings → Reading**
2. Under "Your homepage displays," select **A static page**
3. Set **Homepage** to your `Home` page
4. Click **Save Changes**

---

### Create Pages

Create one WordPress page for each section. The theme matches page templates by **slug** — the URL segment for each page. Use the exact slugs in the table below.

Go to **Pages → Add New** for each one:

| Page Title | Slug | Notes |
|---|---|---|
| Home | `home` | Set as front page in Reading Settings |
| About the Reunion | `about` | |
| Class Directory | `directory` | |
| Then & Now | `then-and-now` | |
| Memory Lane | `memory-lane` | |
| Roll Call | `roll-call` | |
| In Memoriam | `in-memoriam` | |
| Reunion Weekend | `weekend` | |
| Hall of Fame | `hall-of-raiders` | |
| Senior Superlatives | `superlatives` | |
| Register / Submit | `submit` | |

**How to set the slug:**
When creating a page, look in the right sidebar under **Permalink**. Click **Edit** (or the URL field) and type the slug exactly as shown above — lowercase, hyphens, no spaces.

> **You don't need to add body content to any of these pages.** All the content and layout is built into the PHP templates. The pages just need to exist with the correct slug so WordPress knows which template to load.

---

### Set Up the Navigation Menu

1. Go to **Appearance → Menus**
2. Click **Create a new menu**, name it `Primary Navigation`, click **Create Menu**
3. In the left column under **Pages**, check all the pages you just created
4. Click **Add to Menu**
5. Drag items to reorder them (the desktop navbar is horizontal — 8 items maximum fits comfortably)
6. Under **Menu Settings → Display location**, check **Primary Navigation**
7. Click **Save Menu**

The mobile hamburger menu is automatic — it uses the same menu on smaller screens.

---

## Adding Content

All dynamic content is managed through **Custom Post Types** visible in your WordPress dashboard sidebar once the theme is active.

---

### Class Directory

Each person in the directory is a **Classmates** post. They appear on the Directory, Roll Call, and Then & Now pages.

1. Go to **Classmates → Add New**
2. Set the **Title** to the person's full name
3. Fill in the **Classmate Details** meta box below the editor:

| Field | What to enter |
|---|---|
| City / State | e.g., `Chicago, IL` |
| Occupation | e.g., `High School Coach & Teacher` |
| Family Status | e.g., `Married, 2 kids` |
| Maiden Name | Previous last name if applicable |
| Fun Fact | One memorable or surprising detail |
| LinkedIn URL | Full URL including `https://` |
| Instagram URL | Full URL including `https://` |
| Initials | 2–3 letters used as avatar placeholder, e.g., `AB` |
| Avatar Color | A hex color for the avatar background, e.g., `#1a5c8b` |

4. **Profile photo:** scroll up to **Featured Image** in the right sidebar → click **Set featured image** → upload their photo
5. Click **Publish**

---

### Then & Now Photos

Then & Now photos are attached to each classmate's post.

1. Open the classmate's post (**Classmates → [Name]**)
2. In the **Classmate Details** meta box, find:
   - **Then Photo (Attachment ID)** — their old/senior year photo
   - **Now Photo (Attachment ID)** — their current photo
3. To find an attachment ID:
   - Go to **Media → Library**, click the photo, look at the URL: `post=1234` — that number is the ID
4. Enter the ID numbers and click **Update**

> **Tip:** Install the free **Advanced Custom Fields (ACF)** plugin for a photo picker UI instead of manual ID entry — see [Tips & FAQ](#tips--faq).

---

### Memory Lane

Each memory is a **Memory** post. They appear on the Memory Lane page with category filtering.

1. Go to **Memories → Add New**
2. Set the **Title** to the memory name, e.g., `Homecoming 2005` or `Prom Night`
3. Fill in the **Memory Details** meta box:

| Field | What to enter |
|---|---|
| Category | Sports, Homecoming, Prom, Spirit Week, Senior Trip, or Graduation |
| Caption | A short subtitle or description |
| CSS Gradient (optional) | Only needed if you're not using a photo. Example: `linear-gradient(135deg, #C8102E 0%, #111 100%)` |

4. **Featured Image** — upload the actual photo (shown as the card thumbnail)
5. Click **Publish**

---

### In Memoriam

Each entry is a **Memorial** post. They appear on the In Memoriam page.

1. Go to **In Memoriam → Add New**
2. Set the **Title** to the person's full name
3. Fill in the **Memorial Details** meta box:

| Field | What to enter |
|---|---|
| Graduation Year | e.g., `2007` |
| Tribute / Bio | A short tribute or remembrance |

4. **Featured Image** — their photo (displayed as a circle headshot)
5. Click **Publish**

> Handle this section with care. Reach out to family members for approval before publishing.

---

### Hall of Fame

Each honoree is a **Hall of Raider** post. They appear on the Hall of Fame page.

1. Go to **Hall of Raiders → Add New**
2. Set the **Title** to the person's name
3. Fill in the meta box:

| Field | What to enter |
|---|---|
| Category | e.g., `Technology`, `Education`, `Military`, `Healthcare`, `Entertainment` |
| Tagline | Short punchy one-liner |
| Description | 1–2 sentence bio highlight |
| Initials | 2 letters for avatar placeholder |
| Avatar Color | Hex color, e.g., `#1a8b6b` |

4. **Featured Image** — their photo
5. Click **Publish**

---

### Senior Superlatives

Each category is a **Superlative** post. Add them before the reunion, then update winners afterward.

1. Go to **Superlatives → Add New**
2. Set the **Title** to the category, e.g., `Most Likely to Succeed`
3. Fill in the meta box:

| Field | What to enter |
|---|---|
| Icon (emoji) | e.g., `🏆` |
| Description | Short description of the category |
| Winner Name | Leave blank before the reunion. Fill in after voting closes. |

4. Click **Publish**

> If you don't add any Superlative posts, the page falls back to displaying 6 default categories from the original design.

---

## Customization

### School Name & Branding

Do a find-and-replace across all `.php` files in the theme folder for these strings:

| Find | Replace with |
|---|---|
| `Cardinal Ritter` | Your school's full name |
| `Class of 2007` | Your graduating class year |
| `Raiders` | Your school mascot/team name |
| `20 Year Reunion` | Your reunion milestone, e.g., `10 Year Reunion` |
| `July 18–20, 2027` | Your actual reunion dates |
| `Indianapolis, Indiana` | Your reunion city and state |
| `'07` | Your abbreviated class year, e.g., `'98` |
| `CLASS OF 2007 · 20 YEAR REUNION` | Your version of this footer tagline |

Most text editors (VS Code, Sublime, etc.) can do a project-wide find-and-replace — use that rather than opening each file individually.

---

### Colors & Fonts

All visual styles are controlled by **CSS custom properties** at the top of [assets/css/theme.css](assets/css/theme.css):

```css
:root {
  --cardinal-red: #C8102E;   /* Primary accent color — change to your school color */
  --raider-black: #111111;   /* Page background */
  --off-white:    #F7F7F7;   /* Primary text */
  --silver:       #BFC3C7;   /* Secondary/muted text */
  --charcoal:     #222222;   /* Card backgrounds */
  --red-dark:     #8B0000;   /* Darker accent for gradients */
  --gold:         #C9A44A;   /* Used for superlatives/awards */
  --font-display: 'Bebas Neue', sans-serif;  /* Headline font */
  --font-body:    'Inter', sans-serif;       /* Body text font */
}
```

**Common changes:**
- Swap `--cardinal-red` to your school's color (e.g., `#003087` for navy, `#006400` for green)
- Change `--font-display` to a different Google Font — update the import URL in `functions.php` too
- Change `--raider-black` to `#0a0f1e` for a navy-dark theme instead of pure black

---

### Reunion Date & Location

The countdown timer targets a hardcoded date. Open [assets/js/countdown.js](assets/js/countdown.js) and update line 2:

```js
// ISO format: YYYY-MM-DDTHH:MM:SS (local time of the reunion)
var REUNION_DATE = new Date('2027-07-19T18:00:00');
```

Then update the display text in these files (search for the old date):

- [front-page.php](front-page.php) — hero section date line
- [page-reunion-weekend.php](page-reunion-weekend.php) — schedule and logistics
- [footer.php](footer.php) — footer info column

---

### Spotify Playlist

The floating music player embeds a Spotify playlist. To change it:

1. Open your Spotify playlist and copy the **playlist ID** from its share URL:
   `https://open.spotify.com/playlist/`**`YOUR_PLAYLIST_ID_HERE`**
2. Open [footer.php](footer.php) and find the `<iframe>` near the bottom
3. Replace the existing ID in the `src` attribute with yours

```html
src="https://open.spotify.com/embed/playlist/YOUR_PLAYLIST_ID_HERE?utm_source=generator&theme=0"
```

To **remove the music player entirely**, delete the `<!-- Spotify Music Player -->` block from [footer.php](footer.php) and remove the `ritter-music` script enqueue from [functions.php](functions.php).

---

### Registration Form Email

Form submissions are emailed to your WordPress admin address (`Settings → General → Administration Email Address`). To use a different address, open [page-submit.php](page-submit.php) and replace:

```php
$admin_email = get_option( 'admin_email' );
```

With a specific address:

```php
$admin_email = 'yourreunion@gmail.com';
```

---

### Social Media Links

Footer social links are placeholder `#` links. Open [footer.php](footer.php) and update:

```html
<!-- Find these and update the href values -->
<a href="#" aria-label="Instagram" class="social-btn">
<a href="#" aria-label="Facebook" class="social-btn">
```

Replace `#` with your actual URLs:

```html
<a href="https://instagram.com/yourreunionpage" aria-label="Instagram" class="social-btn">
<a href="https://facebook.com/groups/yourreuniongroup" aria-label="Facebook" class="social-btn">
```

---

### School Logo

The mascot/logo image is at [assets/images/pirate-logo.png](assets/images/pirate-logo.png). Replace it with your school's mascot or logo.

**Tips for the logo file:**
- Use a **PNG with a transparent background**
- The theme applies `filter: brightness(0) invert(1)` via CSS, which renders it as a white silhouette — this works best with a solid or line-art logo
- If you want to show your logo in full color, remove that CSS filter from [assets/css/theme.css](assets/css/theme.css) (search for `brightness(0) invert(1)`)

---

## File Structure

```
class-reunion-wp/
│
├── style.css                  Theme registration (name, version, description)
├── functions.php              Setup, CPTs, meta boxes, script/style loading
├── index.php                  Fallback template
├── header.php                 Navbar (all pages)
├── footer.php                 Footer + Spotify player (all pages)
├── page.php                   Generic page fallback
├── front-page.php             Home — hero, countdown, stats, sections grid
├── 404.php                    404 error page
│
├── page-about.php             About the Reunion + timeline
├── page-directory.php         Class Directory (Classmate CPT + live search)
├── page-then-and-now.php      Then & Now photo pairs (Classmate CPT)
├── page-memory-lane.php       Memory Lane (Memory CPT + category filters)
├── page-roll-call.php         Roll Call map + classmate roster
├── page-in-memoriam.php       In Memoriam (Memorial CPT)
├── page-reunion-weekend.php   Weekend schedule + logistics
├── page-hall-of-raiders.php   Hall of Fame (Hall Raider CPT)
├── page-superlatives.php      Senior Superlatives (Superlative CPT)
├── page-submit.php            Registration form → wp_mail()
│
└── assets/
    ├── css/
    │   └── theme.css          Full design system — variables, layout, components
    ├── js/
    │   ├── nav.js             Scroll behavior + mobile hamburger menu
    │   ├── countdown.js       Live countdown to reunion date
    │   ├── music-player.js    Spotify player open/close toggle
    │   └── directory-search.js  Client-side search + state filter
    └── images/
        └── pirate-logo.png    School mascot/logo (replace with yours)
```

---

## Tips & FAQ

**Q: The homepage is showing my blog feed instead of the reunion page.**
Go to **Settings → Reading** → set "Your homepage displays" to "A static page" and select your `Home` page.

---

**Q: A page is showing a blank WordPress page instead of the reunion layout.**
The page slug doesn't match the template. Edit the page, open the **Permalink** section in the sidebar, and confirm the slug matches exactly what's in the [Create Pages](#create-pages) table above.

---

**Q: How do I find an attachment ID for Then & Now photos?**
Go to **Media → Library**, click the photo, and check the browser URL bar — the number in `post=1234` is the ID. Or install the free **[Show ID Column](https://wordpress.org/plugins/show-ids-by-cssllc/)** plugin which adds an ID column directly to the media library.

---

**Q: Entering attachment IDs manually feels clunky.**
Install the free **[Advanced Custom Fields (ACF)](https://wordpress.org/plugins/advanced-custom-fields/)** plugin. You can replace the manual ID fields in `functions.php` with ACF image fields, which give editors a proper photo picker in the dashboard. The theme works without it, but ACF makes content management much smoother.

---

**Q: Registration form submissions aren't arriving.**
Most shared hosts block PHP `mail()` by default. Install **[WP Mail SMTP](https://wordpress.org/plugins/wp-mail-smtp/)** and connect it to a real email provider (Gmail, SendGrid, Mailgun). This is the single most important plugin for any site with a contact form.

---

**Q: Can I accept photo uploads through the form?**
The built-in form doesn't support file uploads. The simplest workaround is adding a Google Drive or Dropbox upload link in the form page's text. For native WordPress uploads, replace the form with **[WPForms Lite](https://wordpress.org/plugins/wpforms-lite/)** which has a drag-and-drop file upload field.

---

**Q: How do I add a real interactive map to the Roll Call page?**
Open [page-roll-call.php](page-roll-call.php) and replace the placeholder `<div>` with a [Mapbox GL JS](https://docs.mapbox.com/mapbox-gl-js/guides/) embed. Pull classmate city data from post meta using `get_post_meta()` and convert city strings to coordinates via the Mapbox Geocoding API or a pre-built coordinate list.

---

**Q: How do I password-protect the site so only classmates can see it?**
Install **[Password Protected](https://wordpress.org/plugins/password-protected/)**. It adds a single-password gate to the entire site — share the password only with your class.

---

**Q: Can I add a page that isn't in the original template?**
Yes. Create a new file like `page-photos.php`, start it with `<?php get_header(); ?>` and end with `<?php get_footer(); ?>`, add your HTML/PHP content in between. Then create a WordPress page with slug `photos`. WordPress automatically matches the template.

---

**Recommended Free Plugins:**

| Plugin | Purpose |
|---|---|
| [WP Mail SMTP](https://wordpress.org/plugins/wp-mail-smtp/) | Reliable form email delivery |
| [Advanced Custom Fields](https://wordpress.org/plugins/advanced-custom-fields/) | Better image/field UX in dashboard |
| [Password Protected](https://wordpress.org/plugins/password-protected/) | Restrict site to classmates only |
| [WPForms Lite](https://wordpress.org/plugins/wpforms-lite/) | Enhanced registration form with file uploads |
| [Smush](https://wordpress.org/plugins/wp-smushit/) | Auto-compress uploaded photos |
| [Show ID Column](https://wordpress.org/plugins/show-ids-by-cssllc/) | Shows attachment IDs in Media Library |
