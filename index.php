<?php
/**
 * WordPress PostHog URL Distributor
 * Preview / Documentation page for the router-template.php WordPress theme template.
 */
$template_code = file_get_contents(__DIR__ . '/router-template.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WordPress PostHog URL Distributor</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0f1117;
            color: #e1e4e8;
            min-height: 100vh;
        }
        header {
            background: #161b22;
            border-bottom: 1px solid #30363d;
            padding: 24px 40px;
        }
        header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #f0f6ff;
        }
        header p {
            color: #8b949e;
            margin-top: 6px;
            font-size: 0.95rem;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            background: #1f6feb;
            color: #fff;
            margin-left: 10px;
            vertical-align: middle;
        }
        main {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 24px;
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }
        @media (max-width: 720px) { .grid { grid-template-columns: 1fr; } }
        .card {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 10px;
            padding: 24px;
        }
        .card h2 {
            font-size: 1rem;
            font-weight: 600;
            color: #58a6ff;
            margin-bottom: 14px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .card ul {
            list-style: none;
            padding: 0;
        }
        .card li {
            padding: 6px 0;
            border-bottom: 1px solid #21262d;
            font-size: 0.9rem;
            color: #c9d1d9;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .card li:last-child { border-bottom: none; }
        .card li::before { content: '→'; color: #3fb950; flex-shrink: 0; }
        .code-block {
            background: #161b22;
            border: 1px solid #30363d;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 32px;
        }
        .code-block-header {
            background: #21262d;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #30363d;
        }
        .code-block-header span {
            font-size: 0.85rem;
            color: #8b949e;
            font-family: monospace;
        }
        .code-block-header .filename {
            color: #f0f6ff;
            font-weight: 600;
        }
        pre {
            overflow-x: auto;
            padding: 20px;
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
            font-size: 0.82rem;
            line-height: 1.6;
            color: #c9d1d9;
        }
        .step-list {
            counter-reset: steps;
            list-style: none;
            padding: 0;
        }
        .step-list li {
            counter-increment: steps;
            display: flex;
            gap: 16px;
            padding: 14px 0;
            border-bottom: 1px solid #21262d;
            font-size: 0.9rem;
            color: #c9d1d9;
        }
        .step-list li:last-child { border-bottom: none; }
        .step-list li::before {
            content: counter(steps);
            background: #1f6feb;
            color: #fff;
            font-weight: 700;
            font-size: 0.8rem;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        code {
            background: #21262d;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.85em;
            color: #79c0ff;
        }
    </style>
</head>
<body>
<header>
    <h1>WordPress PostHog URL Distributor <span class="badge">PHP 8.2</span></h1>
    <p>A/B/n testing router template for WordPress themes with PostHog integration</p>
</header>
<main>
    <div class="grid">
        <div class="card">
            <h2>What it does</h2>
            <ul>
                <li>Routes visitors to variant landing page templates (control / test groups)</li>
                <li>Persists assignment via a signed, tamper-proof cookie (90 days)</li>
                <li>Supports weighted variant allocation</li>
                <li>Integrates with PostHog feature flags for analytics</li>
                <li>Zero redirect — serves the selected template in-place</li>
            </ul>
        </div>
        <div class="card">
            <h2>Installation into WordPress</h2>
            <ol class="step-list">
                <li>Copy <code>router-template.php</code> into your active WordPress theme folder</li>
                <li>Create the variant template files: <code>page-control.php</code> and <code>page-test-g01.php</code> in the same theme</li>
                <li>In WordPress admin, create or edit a Page and select <strong>URL Redirect Experiment with PostHog &amp; WP</strong> as its template</li>
                <li>Set <code>EXPERIMENT_FEATUREFLAG</code> to match your PostHog feature flag key</li>
                <li>Customise variant weights in <code>lp_router_variant_weights()</code></li>
            </ol>
        </div>
    </div>

    <div class="grid">
        <div class="card">
            <h2>Configuration constants</h2>
            <ul>
                <li><code>LP_ROUTER_COOKIE_TTL</code> — cookie lifetime in seconds (default 90 days)</li>
                <li><code>EXPERIMENT_FEATUREFLAG</code> — PostHog feature flag / experiment key</li>
                <li><code>LP_ROUTER_COOKIE_NAME</code> — derived cookie name</li>
            </ul>
        </div>
        <div class="card">
            <h2>Query vars exposed to templates</h2>
            <ul>
                <li><code>lp_variant</code> — the assigned variant key (e.g. <code>control</code>)</li>
                <li><code>lp_experiment_key</code> — the experiment / feature flag key</li>
                <li><code>$GLOBALS['lp_router_assignment']</code> — associative array with both values</li>
            </ul>
        </div>
    </div>

    <div class="code-block">
        <div class="code-block-header">
            <span class="filename">router-template.php</span>
            <span>WordPress Theme Template</span>
        </div>
        <pre><?php echo htmlspecialchars($template_code); ?></pre>
    </div>
</main>
</body>
</html>
