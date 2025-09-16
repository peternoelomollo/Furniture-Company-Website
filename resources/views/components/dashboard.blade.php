<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>{{ $heading }}Dashboard — Furniture Design</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <nav class="nav" style="margin-bottom:18px">
      <div class="brand">
        <div class="logo"><a class='headerlogo' href="/home">FD</a> </div>
        <div>
          <div style="font-weight:700;color:var(--cream)">{{ $heading }}</div>
          <div style="font-size:12px;color:var(--muted)">Dashboard</div>
        </div>
      </div>

      <div class="nav-actions">
        <a class="btn btn-ghost" href="/">View Site</a>
        <a class="btn btn-accent" href="/signup">Add User</a>
      </div>
    </nav>

    <main class="admin-root">
      <aside class="sidebar" aria-label="Sidebar">
        <div style="margin-bottom:16px;">
          <div style="font-weight:800;color:var(--cream); font-size:18px">Dashboard</div>
          <div class="small-muted" style="margin-top:6px">Welcome, {{ $heading }}</div>
        </div>

        <div class="nav-item active"><span>📊</span><span>Overview</span></div>
        <div class="nav-item"><span>🛒</span><span>Orders</span></div>
        <div class="nav-item"><span>📦</span><span>Products</span></div>
        <div class="nav-item"><span>👥</span><span>Customers</span></div>
        <div class="nav-item"><span>⚙️</span><span>Settings</span></div>

        <div style="position:absolute; bottom:18px; left:18px; right:18px;">
          <div class="small-muted">Signed in as <strong style="color:var(--cream)">admin@fd.com</strong></div>
        </div>
      </aside>

      <section class="dashboard-main" aria-live="polite">
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <h3 style="margin:0;color:#222">Overview</h3>
          <div class="small-muted">Last 7 days</div>
        </div>

        <div class="kpis" style="margin-top:14px;">
          <div class="kpi">
            <h4>Sales</h4>
            <div style="font-size:20px; font-weight:800; margin-top:6px;">$12,480</div>
            <div class="small-muted">+8.4% vs last week</div>
          </div>
          <div class="kpi">
            <h4>Orders</h4>
            <div style="font-size:20px; font-weight:800; margin-top:6px;">312</div>
            <div class="small-muted">+3.1% vs last week</div>
          </div>
          <div class="kpi">
            <h4>New Users</h4>
            <div style="font-size:20px; font-weight:800; margin-top:6px;">89</div>
            <div class="small-muted">+12% vs last week</div>
          </div>
        </div>

        <div class="table" role="region" aria-label="Recent orders">
          <table>
            <thead>
              <tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody>
              <tr><td>#1008</td><td>R. Johnson</td><td>2</td><td>$540</td><td>Shipped</td></tr>
              <tr><td>#1007</td><td>E. Park</td><td>1</td><td>$320</td><td>Processing</td></tr>
              <tr><td>#1006</td><td>G. Smith</td><td>4</td><td>$1,200</td><td>Delivered</td></tr>
              <tr><td>#1005</td><td>A. Patel</td><td>1</td><td>$220</td><td>Cancelled</td></tr>
            </tbody>
          </table>
        </div>

        <div style="display:flex; gap:20px; margin-top:18px; flex-wrap:wrap;">
          <div style="flex:1 1 320px; background:linear-gradient(180deg,#fff,#f7f2ea); padding:12px; border-radius:10px;">
            <h4 style="margin:0 0 8px 0">Top products</h4>
            <ol style="margin:0 0 6px 18px; color:#444">
              <li>Drop Chair — Yellow</li>
              <li>Modern Sofa — 3-seater</li>
              <li>Wooden Dining Chair</li>
            </ol>
          </div>

          <div style="flex:1 1 320px; background:linear-gradient(180deg,#fff,#f7f2ea); padding:12px; border-radius:10px;">
            <h4 style="margin:0 0 8px 0">Recent customers</h4>
            <ul style="margin:0 0 6px 18px;">
              <li>R. Johnson</li>
              <li>E. Park</li>
              <li>G. Smith</li>
            </ul>
          </div>
        </div>

      </section>
    </main>

    <footer class="footer" style="margin-top:18px;">
      <div style="color:var(--cream)">Noel · Furniture Design</div>
      <div class="small-muted">Need help? <a href="/" style="color:var(--accent); text-decoration:none;">Contact</a></div>
    </footer>
  </div>
</body>
</html>