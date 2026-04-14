# WooCommerce Store Theme

A custom WooCommerce WordPress theme demonstrating real e-commerce development skills — custom PHP hooks, WooCommerce template overrides, dynamic product grids, AJAX mini-cart, and cart customizations.

> Built with AI-assisted development (GitHub Copilot + ChatGPT).

---

## Screenshots

> **Add screenshots here before pushing to GitHub.**
> Install the theme locally (Local by Flywheel + WooCommerce plugin), add sample products, then screenshot.

| Desktop — Shop | Mobile — Mini-Cart |
|---|---|
| _(add screenshot here)_ | _(add screenshot here)_ |

**How to add `screenshot.png` for WordPress Admin:**
1. Install theme on a local WP site with WooCommerce active
2. Screenshot the homepage at **880×660px**
3. Save as `screenshot.png` in the theme root
4. This image appears in WP Admin → Appearance → Themes

---

## Features

| Feature | Description |
|---------|-------------|
| 🛒 Slide-in mini-cart panel | AJAX-powered cart drawer — opens on cart icon click or after adding a product |
| 🔔 Toast notifications | "Item added to cart!" toast with bounce animation, auto-dismisses after 3s |
| ⚡ Animated cart button | Add-to-cart button shows loading → "Added!" → reverts — no page refresh |
| 📦 WooCommerce integration | Full `add_theme_support('woocommerce')` with gallery zoom, lightbox, slider |
| 🏗️ Custom WC wrappers | Overrides default WooCommerce divs with themed section/container |
| 📐 3-column product grid | Responsive grid via `loop_shop_columns` filter — stacks on mobile |
| 🏷️ Category tiles | Shop-by-category grid on homepage with category images |
| 🚚 Free shipping notice | Dynamic banner in cart: shows remaining amount needed, turns green on qualify |
| 🔒 Checkout message | "Secure checkout" notice above payment form via `woocommerce_before_checkout_form` |
| 🏷️ Custom sale badge | Overrides WC default badge via `woocommerce_sale_flash` filter |
| 🔧 "Built With" product meta | Custom field on product pages showing the tech stack used |
| 📌 Sticky header | Header shrinks smoothly after 80px scroll |
| 📱 Mobile nav | Hamburger toggle with smooth open/close |
| 🎞️ Scroll reveal | Category tiles and headings fade in via `IntersectionObserver` |

---

## Tech Stack

| Layer | Technology |
|-------|-----------|
| CMS | WordPress |
| E-Commerce | WooCommerce |
| Backend | PHP 8.x |
| Frontend | HTML5, CSS3, jQuery |
| Dev Tools | GitHub Copilot, Local by Flywheel |
| Version Control | Git / GitHub |

---

## WooCommerce Hooks Used

| Hook | Type | Purpose |
|------|------|---------|
| `woocommerce_before_main_content` | action | Custom wrapper start |
| `woocommerce_after_main_content` | action | Custom wrapper end |
| `loop_shop_columns` | filter | Set 3 products per row |
| `woocommerce_sale_flash` | filter | Custom sale badge text |
| `woocommerce_before_cart` | action | Free shipping progress notice |
| `woocommerce_before_checkout_form` | action | Secure checkout message |
| `woocommerce_single_product_summary` | action | Custom "Built With" meta |
| `wc_fragments_refreshed` | JS event | Refresh mini-cart on AJAX update |
| `added_to_cart` | JS event | Toast + open mini-cart + button animation |

---

## File Structure

```
woocommerce-store/
├── style.css           # Theme header + all CSS (WooCommerce overrides, mini-cart, toasts)
├── index.php           # Home page (hero, categories, featured products, new arrivals)
├── header.php          # Header with cart icon, mini-cart panel, mobile nav toggle
├── footer.php          # Footer
├── functions.php       # Theme setup, WooCommerce hooks, asset enqueueing
├── assets/
│   └── js/
│       └── store.js    # Mini-cart, toast notifications, button states, mobile nav,
│                       # header shrink, scroll reveal (jQuery + vanilla JS)
├── .gitignore
└── README.md
```

---

## Installation

1. Clone into your WordPress themes folder:
   ```bash
   cd wp-content/themes/
   git clone https://github.com/Kamna230/woocommerce-store.git
   ```
2. Activate the theme from **Appearance → Themes**
3. Install and activate the **WooCommerce** plugin
4. Add products via **WooCommerce → Products → Add New**
5. Assign products to categories and mark some as "Featured"

---

## Demo Content Setup

So the store isn't empty on a fresh install, add these sample products:

**Category 1: Digital Products**
- Product: "WordPress Starter Kit" — ₹299, mark as Featured
- Product: "WooCommerce Setup Guide" — ₹199 (sale from ₹399)

**Category 2: Templates**
- Product: "Portfolio Theme Template" — ₹499, mark as Featured
- Product: "Blog Starter Template" — ₹349

**Category 3: Resources**
- Product: "PHP Cheatsheet Bundle" — ₹149
- Product: "WP Hooks Reference" — ₹99

For each product, add `_built_with` as a custom field value (e.g., "WordPress, PHP, WooCommerce") to see the "Built With" meta on the product page.

---

## What I Learned

- WooCommerce theme integration requirements (`add_theme_support`)
- Difference between WooCommerce actions vs filters — and when to use each
- Overriding default WooCommerce wrappers without editing plugin files
- Custom product meta fields with `get_post_meta`
- Cart URL and live cart count via `WC()->cart`
- WooCommerce AJAX fragment system (`wc_fragments_refreshed`)
- Building a slide-in cart panel with CSS transforms and JS class toggling
- Toast notification pattern — dynamic DOM creation, requestAnimationFrame, auto-dismiss

---

## Author

**Kamna Singh**
- GitHub: [@Kamna230](https://github.com/Kamna230)
- LinkedIn: [kamna-singh](https://www.linkedin.com/in/kamna-singh-b0339523a/)
- Email: singhkamna2323@gmail.com
