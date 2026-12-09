# Homepage campus videos — design

**Date:** 2026-12-09  
**Status:** Approved for implementation planning  
**Scope:** Replace the single homepage YouTube player with a campus-switchable player (one player, pill tabs).

## Goal

On the homepage “Life at Nasra School” section, visitors can watch a short video for each campus without leaving the page. One large player; campus choice via pill buttons underneath.

## Decisions (locked)

| Decision | Choice |
|----------|--------|
| Layout | One player + campus switcher (not grid / carousel) |
| Switcher style | Pill buttons (brand green active, outline inactive) |
| Default campus | Malir (first in list order) |
| Data source | `config.php` campus list |
| Local MP4 override | Removed for this section — YouTube campuses only |
| Start offsets (`t=`) | Not used; play from start |
| Per-campus posters / captions | Out of scope; shared poster + caption |

## Campus videos

| Campus | YouTube ID |
|--------|------------|
| Malir | `3G0XLEaSd2o` |
| Korangi | `9TaZqh2KUR0` |
| Saddar | `W4bmDweDJaU` |
| North Karachi | `GUWVagFGqnk` |

## Config shape

Replace the single `video.youtube_id` (+ unused local override for this UI) with:

```php
'video' => [
    'poster' => 'home/hero-banner.jpg',
    'campuses' => [
        ['name' => 'Malir', 'youtube_id' => '3G0XLEaSd2o'],
        ['name' => 'Korangi', 'youtube_id' => '9TaZqh2KUR0'],
        ['name' => 'Saddar', 'youtube_id' => 'W4bmDweDJaU'],
        ['name' => 'North Karachi', 'youtube_id' => 'GUWVagFGqnk'],
    ],
],
```

If `campuses` is empty or has no valid `youtube_id` entries, do not render the video section at all.

## UI behavior

1. Section header unchanged (“Experience Nasra” / “Life at Nasra School”).
2. Large player: shared poster, play control, shared script caption.
3. Below player: tablist of pill buttons for each campus; Malir `aria-selected` / active on load.
4. **Before play:** changing campus only updates the active tab and the YouTube ID the player will use; poster stays.
5. **On play:** lazy-load `youtube-nocookie` embed for the active campus (same pattern as today: autoplay, `rel=0`, modest branding).
6. **While playing:** changing campus tears down the current iframe and embeds the new campus with autoplay; active pill updates.
7. Mobile: pills wrap; comfortable tap targets.
8. A11y: `role="tablist"` / `role="tab"` / `aria-selected`; play control label includes active campus name (e.g. “Play Malir campus video”).

## Files to change

| File | Change |
|------|--------|
| `app/config/config.php` | Campus list + poster; drop single `youtube_id` / local override for homepage |
| `app/views/pages/home.php` | Render player + pills from config |
| `public/assets/js/app.js` | Extend `[data-video-player]` for campus tabs + switch-while-playing |
| `public/assets/css/app.css` | Pill tab styles using brand green / existing tokens |

## Out of scope

- Admin CMS for video URLs
- Per-campus poster images or captions
- Thumbnail strip / carousel layouts
- Hardcoding IDs in the view
- Changing Instagram or other homepage sections

## Success criteria

- All four campus videos play from the homepage via pill switch.
- Default selection is Malir.
- No YouTube iframe until the user presses play (or switches while already playing).
- Works on mobile and desktop; keyboard can activate tabs and play.
- Branding copy remains “Nasra School” (no ETNS labels).
