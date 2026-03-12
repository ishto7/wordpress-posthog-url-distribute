# WordPress PostHog URL Distributor

## Overview
A WordPress theme template that routes traffic among A/B/n test variants using PostHog feature flags. The core file is `router-template.php`, which is designed to be dropped into a WordPress theme.

## Project Structure
- `router-template.php` — The main WordPress page template. Handles variant assignment, signed cookie persistence, weighted allocation, and in-place template inclusion.
- `index.php` — A standalone PHP documentation/preview page served in the Replit environment (not part of the WordPress theme itself).

## How It Works
1. When a visitor loads a WordPress page using this template, the router assigns them to a variant (e.g. `control` or `test-group-01`).
2. Assignment is persisted via a signed HMAC-SHA256 cookie valid for 90 days.
3. The selected variant template file is included in-place (no redirect, no URL change).
4. PostHog feature flag key and variant are exposed via `get_query_var()` and `$GLOBALS['lp_router_assignment']` for analytics.

## Configuration (in router-template.php)
- `EXPERIMENT_FEATUREFLAG` — PostHog feature flag / experiment key
- `LP_ROUTER_COOKIE_TTL` — Cookie lifetime in seconds (default: 90 days)
- `lp_router_template_map()` — Maps variant keys to theme template files
- `lp_router_variant_weights()` — Sets relative weights for variant allocation

## WordPress Installation
1. Copy `router-template.php` into the active WordPress theme directory.
2. Create the variant template files (`page-control.php`, `page-test-g01.php`) in the same theme.
3. In WordPress admin, create/edit a Page and assign the **URL Redirect Experiment with PostHog & WP** template.
4. Set `EXPERIMENT_FEATUREFLAG` to your PostHog feature flag key.

## Replit Environment
- **Language:** PHP 8.2
- **Server:** `php -S 0.0.0.0:5000` (built-in PHP dev server)
- **Port:** 5000
- **Workflow:** "Start application"
- **Deployment:** autoscale
