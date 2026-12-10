# Investors & Companies

A custom WordPress plugin for a closed platform that connects **investors** and **companies**.

Users register as an Investor or a Company, confirm their email and wait for an administrator to approve their profile. Approved users publish offer cards. Users with the other role can browse the cards and apply to them, and the administrator decides who gets access to a card's full details.

The plugin is located at [`wp-content/plugins/investors-companies`](wp-content/plugins/investors-companies). It does not depend on any other plugin.

## Features

- **User roles.** Adds the `investor` and `company` roles, plus the profile fields `phone`, `roles` and `status` (Pending / Approved / NoApproved). Users are emailed when their status changes.
- **Front-end account.** Registration with email verification, login, password recovery, password change, a profile page and avatar upload. Non-admin users cannot open `/wp-admin`.
- **Offer cards.** Adds the `investor_post_list` and `company_post_list` post types, each with its own category taxonomy. A card has three fields, which can be edited in the **Card Details** box in the admin:
  - `mit`: Minimum Investment Threshold, in $
  - `po`: in %
  - `quotation`: in $

  Files can be attached to a card. A card is created or edited from the front end as a draft, and the administrator publishes it.
- **Apply flow.** On the Investor Offers and Company Offers pages, users with the other role can apply to a card. Applying emails the administrator and the card's author. The **Applications** box on the card edit screen lists everyone who applied; the administrator ticks the users who get access to the card's full details.
- **Admin pages.**
  - **<Site name>** — settings for the Mandate and NDA documents shown on every profile page
  - **<Site name> Users** — lists all investors and companies with their statuses
  - On the first admin visit, the plugin creates every front-end page it needs, each holding the right shortcode.

## Requirements

- WordPress 6.0 or later
- PHP 8.0 or later (tested on PHP 8.3)
- Pretty permalinks
- An SMTP plugin is recommended, because the whole flow relies on email (verification, password reset, notifications). Any plugin that hooks into `wp_mail()` works.

## Installation

1. Copy `wp-content/plugins/investors-companies` into your site's `wp-content/plugins/` folder.
2. Activate **Investors & Companies**. Activation turns on user registration and refreshes the permalinks for the card post types.
3. Open the admin once, so the front-end pages are created.
4. Select the Mandate and NDA files in the **<Site name>** settings page.

### Nginx

WordPress needs the usual front controller rule:

```nginx
location / {
    try_files $uri $uri/ /index.php?$args;
}
```

## Upgrading from 1.x

Version 2.0 no longer needs Advanced Custom Fields, Meta Box, WP User Avatar or WP Mail SMTP. Existing data keeps working without changes:

- card fields are read from the same post meta;
- the Mandate and NDA files move from the Global Settings post to the plugin settings on the first admin visit;
- avatars uploaded with WP User Avatar are still shown.

## License

GPLv2 or later.
