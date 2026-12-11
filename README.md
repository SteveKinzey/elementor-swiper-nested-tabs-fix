# Elementor Slider & Swiper Fix

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
![WordPress 5.0+](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)
![Legacy Swiper repair for Elementor 4.2.0–4.3.4](https://img.shields.io/badge/Elementor-4.2.0%E2%80%934.3.4-orange.svg)

Adds Previous and Next buttons to Elementor Posts widgets and restores drag/swipe on Swiper-based carousels (Loop Carousel, Image Carousel, Nested Carousel, etc.) placed inside **Elementor Nested Tabs**. Arrows and pagination keep working after a tab switch; drag does not. This plugin fixes that.

**Compatibility status (December 11, 2026):** WordPress.org lists [Elementor Core 4.4.3](https://wordpress.org/plugins/elementor/) as the latest stable release. The Nested Tabs regression was last confirmed on Core 4.3.4 with Pro 4.3.2. The workaround skips Core versions above 4.3.4, including 4.4.3. Regression was introduced between Core 4.1.5 and 4.2.0. Tracked upstream at [elementor/elementor#38057](https://github.com/elementor/elementor/issues/38057).

## About

SK America maintains this open-source WordPress plugin. It adds navigation to Elementor article sliders and restores mouse drag and touch swipe after tab switches on supported Swiper carousels.

The plugin works around a regression in Elementor Core 4.2.0 through 4.3.4. A version guard skips the repair on newer versions. Follow the [upstream issue](https://github.com/elementor/elementor/issues/38057) for Elementor’s progress.

## Why the plugin name changed

The WordPress display name changed from **Elementor Nested Tabs Swiper Drag Fix** to **Elementor Slider & Swiper Fix** in v1.1.0. The broader name reflects the addition of **Previous** and **Next** buttons for Elementor Posts widgets. The article controls use native horizontal scrolling and attach to the Posts widget itself. You can place the widget directly on a page, inside a container, or inside a tab panel in the Elementor structure. The controls require no specific Tabs widget or tab-switch event.

The GitHub repository and installed plugin folder retain the original `elementor-swiper-nested-tabs-fix` name. Existing repository links and in-place WordPress upgrades continue to use that name. The original Swiper repair still applies to carousels inside Nested Tabs on the versions listed below.

## Article slider controls

Version 1.1.0 creates **‹ Previous** on the left and **Next ›** on the right for Elementor Posts widgets. Readers can also scroll the cards horizontally by touch. The controls appear when more cards are available than fit in the viewport.

1. In **Elementor → Theme Builder → Single Post**, edit the shared blog post template. Select the **Posts** widget that displays additional articles and add `sk-article-slider` under **Advanced → CSS Classes**. Each post that uses the template inherits the controls. Elementor still selects and renders the articles.
2. Configure the widget to return at least three posts for desktop navigation. On mobile, one card is shown at a time.
3. Test both buttons on the published page.

SK America's shared Single Post template already has a **More To Explore** Posts widget that the plugin recognizes automatically. Version 1.1.0 was verified on the live Claude vs. ChatGPT and Get Phame posts with Elementor Core and Pro 4.4.3. Both buttons moved the cards during keyboard testing. If the standalone **SK America related article slider controls** snippet is active, disable it when switching over to the packaged controls. The plugin skips the widget if those controls are already present.

The article controls run independently of the legacy Swiper version guard. The existing Nested Tabs repair still uses its own guard, documented below.

## The bug

Swiper binds its touch/pointer drag listeners once at init to a stored element reference. Nested Tabs' show/hide cycle leaves those bindings stale on every non-initial panel. `swiper.update()` recalculates layout but never rebinds events, so it can't repair it.

## The fix

On `elementor/nested-tabs/activate`, for each `.swiper` in the activated panel:

1. `detachEvents()` → `attachEvents()` → `update()` (cheap, usually enough)
2. Fallback: `destroy(true, false)` and re-init with `observer: true` / `observeParents: true`

A version guard (`MAX_BROKEN_VERSION` in `assets/js/fix.js`) makes the legacy Swiper repair a no-op on Elementor versions newer than the last one confirmed broken, so it retires itself once an official fix lands.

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

**Legacy Swiper repair only.** Paste `assets/js/fix.js` wrapped in `<script>` tags into Elementor → Custom Code, Location `</body>` End, Display Conditions: Entire Site.

**Purge page/JS cache before testing.** A stale bundle is the #1 reason this appears not to work.

## Verify the legacy Swiper repair

1. Page with Nested Tabs, a Swiper carousel in at least two panels
2. Switch to tab 2 → drag the carousel → it moves
3. Without the plugin, step 2 fails; arrows/dots still work

## Legacy Swiper repair compatibility

| | Tested |
|---|---|
| Elementor Core | 4.2.0 – 4.3.4 |
| Elementor Pro | 4.2.0 – 4.3.2 |
| WordPress | 5.0+ |
| PHP | 7.4+ |
| Swiper | 8.x, 9.x |

## Maintenance

When a new Elementor release ships, re-test. Still broken → bump `MAX_BROKEN_VERSION` and cut a release. Fixed → add a deprecation note here; the guard already disables the plugin on that version.

Loop Carousel is an Elementor Pro widget. The legacy repair checks the Elementor Core version, so the guard can run or skip the repair at the wrong time when Core and Pro are on different release schedules. Test the exact Core and Pro versions together before expanding the supported range. The Posts widget’s Previous and Next buttons run independently of this guard.

## Contributing

Open an [issue](https://github.com/SteveKinzey/elementor-swiper-nested-tabs-fix/issues) with WordPress, Elementor Core and Pro versions, steps, and a console screenshot if there are errors.

## License

MIT — see [LICENSE](LICENSE).

Not affiliated with Elementor. Community workaround for an upstream regression.
