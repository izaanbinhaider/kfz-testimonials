# KFZ Testimonials

An Elementor widget that renders an animated testimonial marquee — N tracks (rows or columns), per-track direction / speed / start offset, manual testimonial-to-track assignment, and a configurable hover-pause behavior.

## Features

- **Layout direction** — vertical (columns scroll up/down) or horizontal (rows scroll left/right).
- **Tracks repeater** — add as many tracks as you need; each has its own:
  - direction (forward / reverse),
  - speed (seconds per loop),
  - start offset (negative seconds to desync tracks so they don't all begin together).
- **Testimonials repeater** — each card has stars (1–5), quote, avatar initials, name, role, and a manual **track number** assignment.
- **Pause on hover** — choose between *only the hovered track*, *all tracks*, or *disabled*.
- **Style controls** — 10 color swatches piped into CSS custom properties, three typography groups, card padding/radius, gap, mask gradient amount, max height, section padding.
- **Seamless looping** — each track's cards are duplicated in the DOM (set A + set B) so the `translate(-50%)` keyframe loop has no visual cut.
- **Accessibility** — respects `prefers-reduced-motion`.

## Requirements

- WordPress 5.9+
- PHP 7.4+
- Elementor 3.0+

## Installation

1. Download or clone this repo into `wp-content/plugins/kfz-testimonials/`.
2. WP Admin → Plugins → activate **KFZ Testimonials**.
3. Edit any page in Elementor, search the widget panel for **KFZ Testimonials**, drag in.

## Usage

1. **Layout** section — pick vertical or horizontal, set track size and gap.
2. **Tracks** section — add one row per track, set direction / speed / delay. Tip: for 3 tracks, use offsets `0, -3, -6` so they start out of sync.
3. **Testimonials** section — add cards, set each card's *Track #* to the track it belongs to.
4. **Style** tab — colors, typography, card and section spacing.

## File Structure

```
kfz-testimonials/
├── kfz-testimonials.php             # Bootstrap, version guards, asset + widget registration
├── widgets/
│   └── kfz-testimonials-widget.php  # Elementor widget class (controls + render)
├── assets/
│   └── css/
│       └── kfz-testimonials.css     # Styles, scoped under .ktt-section, driven by --ktt-* CSS vars
└── README.md
```

No JavaScript file is needed — the marquee is pure CSS keyframe animation.

## Author

**IbneHaider** — built as part of a KFZ-Sachverständiger website project.

## License

GPL-2.0-or-later (matches WordPress licensing).
