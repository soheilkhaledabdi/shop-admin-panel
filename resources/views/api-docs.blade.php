<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop API Docs</title>
    <style>
        body { font-family: Georgia, serif; margin: 0; background: #f7f4ef; color: #1f1a17; }
        header { padding: 48px 24px 24px; background: linear-gradient(135deg, #1f3b2c, #3d6b4f); color: #f7f4ef; }
        main { max-width: 960px; margin: 0 auto; padding: 24px; }
        h1, h2 { font-weight: 600; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 24px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: top; }
        th { background: #eee7dc; }
        code { background: #efe8dc; padding: 2px 6px; border-radius: 4px; }
        a { color: #245c3b; }
    </style>
</head>
<body>
<header>
    <h1>Shop Admin Panel API</h1>
    <p>Base path <code>/api/v1</code> · Auth header <code>Authorization: Bearer {token}</code></p>
    <p><a href="{{ url('/') }}" style="color:#fff;">Back to app</a></p>
</header>
<main>
    <h2>Public</h2>
    <table>
        <tr><th>Method</th><th>Path</th><th>Description</th></tr>
        <tr><td>POST</td><td><code>/login</code></td><td>Login (throttled)</td></tr>
        <tr><td>POST</td><td><code>/register</code></td><td>Register (throttled)</td></tr>
        <tr><td>GET</td><td><code>/payments/{reference}/demo</code></td><td>Demo payment info / pay / fail</td></tr>
        <tr><td>POST</td><td><code>/payments/callback/zarinpal</code></td><td>Zarinpal demo callback</td></tr>
        <tr><td>POST</td><td><code>/payments/webhook/stripe</code></td><td>Stripe demo webhook</td></tr>
    </table>

    <h2>Authenticated</h2>
    <table>
        <tr><th>Method</th><th>Path</th><th>Description</th></tr>
        <tr><td>POST</td><td><code>/logout</code></td><td>Revoke current token</td></tr>
        <tr><td>GET</td><td><code>/home</code></td><td>Home feed + real flash sale</td></tr>
        <tr><td>GET</td><td><code>/search?q=</code></td><td>Text + filter search</td></tr>
        <tr><td>GET</td><td><code>/product</code> / <code>/product/{id}</code></td><td>Catalog (+ variants)</td></tr>
        <tr><td>GET/POST</td><td><code>/basket</code>, <code>/basket/add</code>, <code>/basket/buy</code></td><td>Basket & checkout</td></tr>
        <tr><td>GET</td><td><code>/orders</code>, <code>/orders/{code}</code>, <code>/orders/{code}/invoice</code></td><td>Orders + invoice</td></tr>
        <tr><td>GET/POST</td><td><code>/profile</code>, <code>/address</code></td><td>Profile & addresses</td></tr>
        <tr><td>GET</td><td><code>/notifications</code></td><td>Inbox</td></tr>
    </table>

    <h2>Checkout payment drivers</h2>
    <p>Set <code>PAYMENT_DRIVER=zarinpal_demo</code> or <code>stripe_demo</code>. Checkout returns <code>payment.payment_url</code>; open it and call <code>?action=pay</code> to complete the demo flow.</p>

    <p>Postman: <a href="{{ asset('assets/Shoping.postman_collection.json') }}">collection JSON</a></p>
</main>
</body>
</html>
