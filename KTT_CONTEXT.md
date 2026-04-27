# KFZ Testimonials — Full Plugin Context
> Paste this file at the start of any new chat to restore full context.

---

## Project Overview

**Plugin name:** KFZ Testimonials
**Plugin slug:** `kfz-testimonials`
**Author:** IbneHaider
**Version:** 1.0.0
**WordPress root:** `/var/www/gina`
**Site URL:** `http://gina.local`
**Plugin path:** `/var/www/gina/wp-content/plugins/kfz-testimonials/`
**Origin:** Built from the testimonials section of `/var/www/gina/kfz.html` (trimmed copy at `/var/www/gina/kfz-testimonials.html`). For a different KFZ-Sachverständiger site (the SV Performance shop widget is a separate plugin, `sv-shop`).

**Core concept:**
- Single Elementor widget — `KFZ Testimonials` — that renders an animated marquee of testimonial cards.
- **Tracks** = repeating columns (vertical layout) or rows (horizontal layout). User picks count.
- **Per-track** direction (forward / reverse), speed (seconds), and start offset (so they don't move in sync).
- **Testimonials** are individual cards manually assigned to a track number.
- Each track auto-duplicates its cards (set A + set B in the DOM) so the CSS `translate(-50%)` loop is seamless.

---

## Plugin File Structure

```
/var/www/gina/wp-content/plugins/kfz-testimonials/
├── kfz-testimonials.php             ← Bootstrap, constants, version guards, asset + widget registration
├── widgets/
│   └── kfz-testimonials-widget.php  ← Elementor widget class (controls + render)
├── assets/
│   └── css/
│       └── kfz-testimonials.css     ← Styles, scoped under .ktt-section, driven by --ktt-* CSS vars
└── KTT_CONTEXT.md                   ← This file
```

No JS file is needed — the marquee is pure CSS keyframe animation.

---

## How It Was Built (Step-by-Step)

The plugin reuses the same pattern as `quiz-finder` and `sv-shop`: bootstrap singleton + widget class + CSS-var-driven styles.

### 1. Bootstrap — `kfz-testimonials.php`

- Plugin header: `Plugin Name: KFZ Testimonials`, `Author: IbneHaider`, `Requires Plugins: elementor`.
- Constants: `KTT_VERSION`, `KTT_PATH`, `KTT_URL`.
- Singleton class `KFZ_Testimonials_Plugin` boots only on `plugins_loaded` after Elementor / PHP version checks.
- Hooks:
  - `elementor/frontend/after_enqueue_styles` → enqueue `kfz-testimonials.css`.
  - `elementor/widgets/register` → register `KFZ_Testimonials_Widget`.

### 2. Widget Class — `widgets/kfz-testimonials-widget.php`

`class KFZ_Testimonials_Widget extends \Elementor\Widget_Base`.

**Identity:**
- `get_name()` → `kfz_testimonials`
- `get_title()` → `KFZ Testimonials`
- `get_icon()` → `eicon-testimonial-carousel`
- `get_categories()` → `[ 'general' ]`

**Content tab — control sections:**

| Section | Controls |
|---|---|
| **Layout** | `layout_direction` (vertical/horizontal), `track_size` (col width / row height), `card_min_height` (horizontal only), `gap`, `mask_amount`, `max_height` (vertical only) |
| **Tracks** (REPEATER) | `track_direction` (forward/reverse), `track_speed` (seconds, lower = faster), `track_delay` (seconds, negative shifts loop forward — use 0, -3, -6 to desync) |
| **Testimonials** (REPEATER) | `track_id` (NUMBER 1–12, manual assignment), `rating` (1–5), `quote` (TEXTAREA), `avatar_text` (initials), `name`, `role` |

The Tracks repeater's row count IS the track count — the user adds/removes rows freely.

**Style tab — control sections:**

| Section | What it controls |
|---|---|
| **Colors** | 10 swatches piped into CSS custom properties on `.ktt-section`: section bg, card bg, card border, author divider, quote/name/role/star colors, avatar gradient start & end |
| **Typography** | Group_Control_Typography for `.ktt-card p`, `.ktt-n`, `.ktt-m` |
| **Card** | Padding, border radius, section padding (responsive) |

**`render()` flow:**

1. Read `layout_direction`, fall back to vertical.
2. Read `tracks` (fallback: one default track).
3. Bucket `testimonials` by `track_id` into `$by_track[ $i ]`.
4. Output `<section class="ktt-section">` → `<div class="ktt-tracks ktt-tracks--{vertical|horizontal}">`.
5. For each track index `$i = 1..N`:
   - Skip if no testimonials assigned to it.
   - Emit `<div class="ktt-track ktt-track-{i}">` with one inner `.ktt-track-inner` carrying inline `style="animation-duration:{speed}s; animation-delay:{delay}s;"` and `.ktt-rev` class when direction is reverse.
   - Render each testimonial **twice** (set A + set B) so the `translate(-50%)` loop is seamless.
6. `render_card()` helper escapes everything (`esc_html`) and prints N stars per the rating.

**Escaping:** `esc_html` for body text, `esc_attr` for attributes, all inputs are scalar (no inline HTML allowed in user fields).

### 3. Stylesheet — `assets/css/kfz-testimonials.css`

Ported from `kfz-testimonials.html` with these adjustments:

- Class names re-namespaced from `.testi-*` / `.quote-*` / `.avatar` / `.stars` etc. to `.ktt-*`.
- Two layout flavors: `.ktt-tracks--vertical` (current behavior — flex row of columns scrolling Y) and `.ktt-tracks--horizontal` (column of rows scrolling X). Each has its own keyframes (`ktt-scroll-y`, `ktt-scroll-x`) and its own mask gradient direction.
- All hardcoded colors replaced with `var(--ktt-*, fallback)` so the Style tab actually drives them.
- `.ktt-rev` modifier sets `animation-direction: reverse` — used for per-track forward/reverse.
- Pause on hover is configurable via the `pause_on_hover` Layout control (`track` default / `all` / `none`). The PHP render adds `ktt-pause-track|all|none` to the section element; the CSS uses those classes to scope the `:hover` pause selector.
- Responsive fallbacks: hides extra columns at <960px / <620px in vertical mode.
- `prefers-reduced-motion` disables the animation entirely.
- Google Fonts (Raleway + Plus Jakarta Sans) imported at the top so the widget renders correctly even without theme support.

---

## Patterns Reused From `quiz-finder` / `sv-shop`

| Pattern | Reference |
|---|---|
| Plugin bootstrap singleton w/ Elementor + PHP guards | `wp-content/plugins/sv-shop/sv-shop.php` |
| Repeater registration | `wp-content/plugins/sv-shop/widgets/sv-shop-widget.php` |
| CSS-var-driven Style tab | `wp-content/plugins/sv-shop/widgets/sv-shop-widget.php` (`render()` `$vars` block) |
| Group_Control_Typography on widget selectors | `wp-content/plugins/quiz-finder/widgets/quiz-finder-widget.php:203-250` |

---

## Build Status

| Item | Status |
|---|---|
| Bootstrap (`kfz-testimonials.php`) | ✅ Done — passes `php -l` |
| Widget class (`kfz-testimonials-widget.php`) | ✅ Done — passes `php -l` |
| Stylesheet (`kfz-testimonials.css`) | ✅ Done |
| JS asset | ⛔ Not needed — pure CSS animation |
| Tested in Elementor editor | ⏳ Pending — drag in & verify |

---

## What To Build Next

- Verify the widget end-to-end in Elementor: drag in, toggle vertical↔horizontal, add a 4th track, set tracks 1+3 forward / 2+4 reverse, assign testimonials, change colors.
- Optional polish:
  - Per-card link target.
  - "Pause on focus" for keyboard accessibility (currently only pauses on hover).
  - Lazy-render set B via JS clone instead of duplicate PHP loop, if testimonial counts get large.
- Optional `README.md` for non-technical users describing the field meanings.
