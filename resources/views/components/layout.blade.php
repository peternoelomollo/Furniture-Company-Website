<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Furniture Design  — {{$heading }}</title>
</head>
<body>
    <div class="container">
    <nav class="nav">
      <div class="brand">
        <div class="logo"><a class='headerlogo' href="/signin">FD</a> </div>
        <div>
          <div style="font-weight:700;color:var(--cream)">Furniture</div>
          <div style="font-size:12px;color:var(--muted)">Design Studio</div>
        </div>
      </div>

      <div class="nav-links" aria-hidden="true">
        <a href=".hero">Furniture</a>
        <a href="#">Designers</a>
        <a href="#">Trends</a>
        <a href="#">Blog</a>
        <a href="#">About</a>
      </div>

      <div class="nav-actions">
        <a class="btn btn-ghost" href="/signup">Sign up</a>
        <a class="btn btn-accent" href="#">Shop</a>
      </div>
    </nav>

    {{$slot}}




    <footer class="footer">
      <div>
        <strong style="color:var(--cream)">Furniture Design</strong>
        <div class="small-muted">© <span id="yr"></span> All rights reserved</div>
      </div>
      <div class="small-muted">Designed with care · <a href="admin.html" style="color:var(--accent); text-decoration:none;">NALU FOUNDATION</a></div>
    </footer>
</body>
</html>