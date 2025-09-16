<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Sign Up — Furniture Design</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <div class="container">
    <nav class="nav" style="margin-bottom:18px">
      <div class="brand">
        <div class="logo"><a class='headerlogo' href="/home">FD</a> </div>
        <div>
          <div style="font-weight:700;color:var(--cream)">Furniture</div>
        </div>
      </div>
      <div class="nav-actions">
        <a class="btn btn-ghost" href="/home">Home</a>
      </div>
    </nav>

    <main class="auth-card">
      <div class="auth-left">
        <h2>Create your account</h2>
        <p class="small-muted">Join our community to receive exclusive offers and design tips.</p>

        <form class="form" action="#" method="post" onsubmit="return false;" novalidate>
          <div class="input">
            <label for="name">Full name</label>
            <input id="name" name="name" type="text" required placeholder="Jane Doe" />
          </div>

          <div class="input">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required placeholder="you@example.com" />
          </div>

          <div class="input">
            <label for="password">Create password</label>
            <input id="password" name="password" type="password" required minlength="8" placeholder="At least 8 characters" />
            <div class="small-muted">Use at least 8 characters including letters & numbers</div>
          </div>

          <div style="display:flex; gap:10px; align-items:center; margin-top:6px;">
            <button class="btn btn-accent" type="submit" onclick="alert('Form submit simulated — plug server-side action here')">Create account</button>
            <a class="btn btn-ghost" href="/signup">sign Up</a>
          </div>
        </form>
      </div>

      <aside style="padding:12px;">
        <div style="border-radius:10px; padding:14px; background:linear-gradient(180deg,#f8f4ef,#efe7da);">
          <h4 style="margin:0;color:#222">Why join?</h4>
          <ul style="margin-top:10px; padding-left:16px; color:#4d4b48;">
            <li>Early access to new collections</li>
            <li>Exclusive member discounts</li>
            <li>Design tips & newsletters</li>
          </ul>
          <div style="margin-top:12px;">
            <a class="btn btn-accent" href="#">Learn more</a>
          </div>
        </div>
      </aside>
    </main>

    <footer class="footer">
      <div>
        <strong style="color:var(--cream)">Furniture Design</strong>
        <div class="small-muted">© <span id="yr2"></span></div>
      </div>
      <div class="small-muted">Already a member? <a href="#" style="color:var(--accent); text-decoration:none;">Sign in</a></div>
    </footer>
  </div>

<script>document.getElementById('yr2').textContent = new Date().getFullYear();</script>
</body>
</html>
