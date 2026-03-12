# WordPress Landing Page Router for PostHog A/B Testing

A server-side WordPress template designed to dynamically route visitors to different landing page variants for A/B/n testing. It ensures consistent visitor assignment and low-latency performance using a cookie-first model, perfectly suited for PostHog experiment exposure.

## Key Features

- **Persistent Assignment**: Uses signed cookies (HMAC SHA256) to ensure returning visitors consistently see the same variant.
- **Zero Redirects**: Routes traffic to different template files without changing the URL or triggering client-side redirects, preserving SEO and improving speed.
- **Weighted Distribution**: Supports relative weights for each variant to control traffic allocation.
- **PostHog Ready**: Exposes experiment and variant data to the selected template, making it easy to bootstrap PostHog for server-side or client-side event tracking.
- **Security**: Cookie payloads are signed using WordPress salts to prevent tampering.
- **Low Latency**: Server-side logic avoids extra network roundtrips or reliance on JavaScript execution for the initial routing decision.

## How It Works

1. **Cookie Check**: The router looks for a valid, signed experiment cookie.
2. **Validation**: If found, it validates the signature against the `AUTH_SALT`.
3. **Assignment**: If no valid cookie exists, it performs a weighted random assignment and sets a new signed cookie.
4. **Template Resolution**: Based on the assigned variant, it locates the corresponding template file in the active theme.
5. **Data Exposure**: It sets query variables and global variables containing the experiment key and assigned variant.
6. **Template Inclusion**: It includes the selected template file and exits.

## Configuration

Modify these sections in `router-template.php` to suit your experiment:

### 1. Experiment Key
Set the unique identifier for your PostHog experiment:
```php
const EXPERIMENT_FEATUREFLAG = 'your-feature-flag-key';
```

### 2. Template Map
Map your variant keys to the corresponding PHP template files in your theme:
```php
function lp_router_template_map(): array {
    return [
        'control'       => 'page-control.php',
        'test-group-01' => 'page-variant-a.php',
    ];
}
```

### 3. Variant Weights
Assign relative weights to each variant. For a 50/50 split, use equal values:
```php
function lp_router_variant_weights(): array {
    return [
        'control'       => 1,
        'test-group-01' => 1,
    ];
}
```

## Usage in Templates

The assigned variant is exposed to the included template in two ways:

### Via Query Variables (Recommended)
```php
$variant = get_query_var('lp_variant');
$experiment = get_query_var('lp_experiment_key');
```

### Via Global Variable
```php
global $lp_router_assignment;
$variant = $lp_router_assignment['variant'];
$experiment = $lp_router_assignment['experiment'];
```

You can then use these values to bootstrap PostHog or track experiment exposure:

```javascript
posthog.capture('experiment_exposure', {
    '$feature/your-feature-flag-key': variant
});
```

## Requirements

- WordPress environment.
- Access to the active theme's directory.
- PHP 7.3+ (for SameSite cookie support).
