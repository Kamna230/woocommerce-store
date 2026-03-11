# WooCommerce Store Theme

A custom WooCommerce WordPress theme demonstrating real e-commerce development skills — custom PHP hooks, WooCommerce template overrides, dynamic product grids, and cart customizations.

> Built with AI-assisted development (GitHub Copilot + ChatGPT).

---

## Features

- Full WooCommerce integration with `add_theme_support( 'woocommerce' )`
- Custom product grid (3-column responsive layout)
- Category tiles section on homepage
- Featured products + new arrivals sections
- Custom WooCommerce wrappers (no default WC divs)
- **Free shipping progress notice** in cart — hooks into `woocommerce_before_cart`
- Custom "Secure checkout" message — hooks into `woocommerce_before_checkout_form`
- Custom sale badge via `woocommerce_sale_flash` filter
- Custom product meta field: "Built With" tech label
- Cart icon with live item count in header navigation
- Responsive design — works on mobile, tablet, and desktop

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

| Hook | Purpose |
|------|---------|
| `woocommerce_before_main_content` | Custom wrapper start |
| `woocommerce_after_main_content` | Custom wrapper end |
| `loop_shop_columns` | Set 3 products per row |
| `woocommerce_sale_flash` | Custom sale badge text |
| `woocommerce_before_cart` | Free shipping progress notice |
| `woocommerce_before_checkout_form` | Secure checkout message |
| `woocommerce_single_product_summary` | Custom "Built With" meta |

---

## File Structure

```
woocommerce-store/
├── style.css       # Theme header + all CSS (WooCommerce overrides included)
├── index.php       # Home page (hero, categories, featured products)
├── header.php      # Header with WooCommerce cart icon
├── footer.php      # Footer
├── functions.php   # Theme setup, WooCommerce hooks, asset enqueueing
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
3. Install and activate **WooCommerce** plugin
4. Add products via **WooCommerce → Products → Add New**
5. Assign products to categories and mark some as "Featured"

---

## What I Learned

- WooCommerce theme integration requirements (`add_theme_support`)
- WooCommerce hooks and filters system
- Overriding default WooCommerce wrappers
- Custom product meta fields
- Cart URL and cart count via WooCommerce API
- WooCommerce shortcodes for product display

---

## Author

**Kamna Singh**
- GitHub: [@Kamna230](https://github.com/Kamna230)
- LinkedIn: [kamna-singh](https://www.linkedin.com/in/kamna-singh-b0339523a/)
- Email: singhkamna2323@gmail.com
