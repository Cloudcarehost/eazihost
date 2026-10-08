# CloudCareHost Design System

**Single source of truth:** `resources/css/design-tokens.css`

Change colours, fonts, spacing, and button styles there — they propagate site-wide.

## Theme

- **Background:** white (`#ffffff`) with light gray body (`#f8fafc`)
- **Accent / buttons / links:** sky blue `#0ea5e9` (hover `#0284c7`)
- **Font:** Poppins everywhere
- **Gradients:** subtle sky-blue washes (see `--gradient-*` tokens)

## Files

| File | Purpose |
|---|---|
| `resources/css/design-tokens.css` | All CSS variables (primitives → semantic → component) |
| `resources/css/site-components.css` | Plain CSS components (buttons, cards, FAQ, etc.) — served on public pages |
| `resources/css/app.css` | Vite entry: imports tokens + components + Tailwind (dashboard/auth via `@vite`) |
| `resources/views/partials/design-system-head.blade.php` | Shared `<link>` + Tailwind `@theme` block for CDN pages |

## Public assets

After editing CSS, copy to public:

```
copy resources\css\design-tokens.css public\css\design-tokens.css
copy resources\css\site-components.css public\css\site-components.css
npm run build
```

## Button colour

All buttons use `--color-primary` / `--btn-bg`:

- `.btn`, `.btn-accent`, `.btn-primary`, `.add-to-cart-btn`
- Tailwind: `bg-primary`, `hover:bg-primary-hover`, `text-primary`

## Tailwind classes (CDN pages)

Defined in `@theme` via `partials/design-system-head.blade.php`:

- `bg-primary`, `text-primary`, `border-primary`
- `bg-primary-hover`, `hover:bg-primary-hover`
- `from-sky-50`, `text-gray-900`, etc.
