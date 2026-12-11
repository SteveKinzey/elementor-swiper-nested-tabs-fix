# Elementor Nested Tabs Swiper Drag Fix

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
![WordPress 5.0+](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)
![Elementor 4.2.0–4.3.4](https://img.shields.io/badge/Elementor-4.2.0%E2%80%934.3.4-orange.svg)

Restores drag/swipe on Swiper-based carousels (Loop Carousel, Image Carousel, Nested Carousel, etc.) placed inside **Elementor Nested Tabs**. Arrows and pagination keep working after a tab switch; drag does not. This plugin fixes that.

**Compatibility status (December 11, 2026):** WordPress.org lists [Elementor Core 4.4.3](https://wordpress.org/plugins/elementor/) as the latest stable release. The Nested Tabs regression was last confirmed on Core 4.3.4 with Pro 4.3.2. The workaround skips Core versions above 4.3.4, including 4.4.3. Regression was introduced between Core 4.1.5 and 4.2.0. Tracked upstream at [elementor/elementor#38057](https://github.com/elementor/elementor/issues/38057).

## About

SK America maintains this open-source WordPress plugin for sites that place Swiper-based Elementor carousels inside Nested Tabs. It restores mouse drag and touch swipe when visitors switch tabs, so they can browse the carousel in each panel.

The plugin works around a regression in Elementor Core 4.2.0 through 4.3.4. A version guard skips the repair on newer versions. Follow the [upstream issue](https://github.com/elementor/elementor/issues/38057) for Elementor’s progress.

## What's new in v1.0.2

The SK America **More To Explore** slider now places **Previous** at the left edge and **Next** at the right edge above the article cards. If you already use the same native-scroll controls, apply this layout rule to their wrapper:

```css
.sk-related-controls {
  display: flex;
  justify-content: space-between;
}
```

This optional CSS requires an existing controls wrapper with Previous and Next buttons. SK America’s article slider uses native horizontal scrolling. The button alignment change therefore provides no compatibility test for the Nested Tabs Swiper repair.

## The bug

Swiper binds its touch/pointer drag listeners once at init to a stored element reference. Nested Tabs' show/hide cycle leaves those bindings stale on every non-initial panel. `swiper.update()` recalculates layout but never rebinds events, so it can't repair it.

## The fix

On `elementor/nested-tabs/activate`, for each `.swiper` in the activated panel:

1. `detachEvents()` → `attachEvents()` → `update()` (cheap, usually enough)
2. Fallback: `destroy(true, false)` and re-init with `observer: true` / `observeParents: true`

A version guard (`MAX_BROKEN_VERSION` in `assets/js/fix.js`) makes the plugin a no-op on Elementor versions newer than the last one confirmed broken, so it retires itself once an official fix lands.

## Install

**Zip (recommended)**
1. Download the latest zip from [Releases](https://github.com/SteveKinzey/elementor-swiper-nested-tabs-fix/releases)
2. WordPress → Plugins → Upload Plugin → Activate

**Git**
```bash
cd wp-content/plugins
git clone https://github.com/SteveKinzey/elementor-swiper-nested-tabs-fix.git
```
Then activate in WordPress.

**No plugin? Use the snippet.** Paste `assets/js/fix.js` wrapped in `<script>` tags into Elementor → Custom Code, Location `</body>` End, Display Conditions: Entire Site.

**Purge page/JS cache before testing.** A stale bundle is the #1 reason this appears not to work.

## Verify

1. Page with Nested Tabs, a Swiper carousel in at least two panels
2. Switch to tab 2 → drag the carousel → it moves
3. Without the plugin, step 2 fails; arrows/dots still work

## Compatibility

| | Tested |
|---|---|
| Elementor Core | 4.2.0 – 4.3.4 |
| Elementor Pro | 4.2.0 – 4.3.2 |
| WordPress | 5.0+ |
| PHP | 7.4+ |
| Swiper | 8.x, 9.x |

## Maintenance

When a new Elementor release ships, re-test. Still broken → bump `MAX_BROKEN_VERSION` and cut a release. Fixed → add a deprecation note here; the guard already disables the plugin on that version.

Known caveat: Loop Carousel is a Pro widget but the guard reads the Core version. A one-release overlap is harmless (the repair is idempotent).

## Contributing

Open an [issue](https://github.com/SteveKinzey/elementor-swiper-nested-tabs-fix/issues) with WordPress, Elementor Core and Pro versions, steps, and a console screenshot if there are errors.

## License

MIT — see [LICENSE](LICENSE).

Not affiliated with Elementor. Community workaround for an upstream regression.
