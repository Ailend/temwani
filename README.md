# Temwani

A custom WordPress plugin for a closed platform that connects **investors** and **companies**.

Users register as an Investor or a Company, confirm their email and wait for an administrator to approve their profile. Approved users publish offer cards. Users with the other role can browse the cards and apply to them, and the administrator decides who gets access to a card's full details.

The plugin is located at [`wp-content/plugins/temwani`](wp-content/plugins/temwani).

## Features

- **User roles.** Adds the `investor` and `company` roles, plus the profile fields `phone`, `roles` and `status` (Pending / Approved / NoApproved). Users are emailed when their status changes.
- **Front-end account.** Registration with email verification, login, password recovery, password change and a profile page. Non-admin users cannot open `/wp-admin`.
- **Offer cards.** Adds the `investor_post_list` and `company_post_list` post types, each with its own category taxonomy. A card has these ACF fields:
  - `mit`: Minimum Investment Threshold, in $
  - `po`: in %
  - `quotation`: in $

  Files can be attached to a card. A card is created or edited from the front end as a draft, and the administrator publishes it.
- **Apply flow.** On the Investor Offers and Company Offers pages, users with the other role can apply to a card. Applying emails the administrator and the card's author. The administrator grants access to a card through the "Users Data" meta box.
- **Admin pages.**
  - A Temwani page that checks the required plugins are active
  - A Temwani Users page that lists all investors and companies with their statuses
  - On the first admin visit, the plugin creates every front-end page it needs, each holding the right shortcode.

## Requirements

The plugin bundles these and installs them with TGM Plugin Activation (`plugins/`):

- Advanced Custom Fields
- Meta Box
- WP Mail SMTP
- WP User Avatar

The ACF field groups are in `data/acf-export-2020-09-11.json`. Import them in **Custom Fields → Tools**.

## Installation

1. Copy `wp-content/plugins/temwani` into your site's `wp-content/plugins/` folder.
2. Activate **Temwani plugin**, then install and activate the required plugins when prompted.
3. Import the ACF field groups.
4. Turn on **Settings → General → Anyone can register**.

## License

GPLv2 or later.
