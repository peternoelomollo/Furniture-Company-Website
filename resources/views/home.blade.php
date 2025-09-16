<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>  HOME</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <x-layout>
<x-slot:heading>home</x-slot:heading>
  
    <header class="hero">
      <div class="hero-left">
        <div class="kicker">FURNITURE COLLECTION</div>
        <div class="h1">Modern furniture with timeless elegance</div>
        <p class="hero-lead">We craft comfortable and elegant furniture pieces with sustainably sourced materials — curated for modern living rooms, offices, and boutique spaces.</p>

        <div class="cta-row">
          <button class="btn btn-accent" type="button" s >Show More</button>
          <button class="btn btn-ghost">Explore Products</button>
        </div>
      </div>

      <div class="hero-right">
        <div class="sofa-card" role="img" aria-label="Hero sofa">
          <!-- Replace this .placeholder-img with your sofa image.
               Example: <img src="images/sofa.jpg" alt="Sofa" style="width:100%;border-radius:8px"> -->
          <div class="placeholder-img">Hero Image Placeholder</div>
        </div>
      </div>
    </header>

    <section class="products">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>Products</h2>
        <div class="small-muted">Curated selections</div>
      </div>

      <div class="product-grid">
        <div class="product">
          <div class="icon">🛋</div>
          <div>
            <div style="font-weight:700">Couches</div>
            <div class="small-muted">Comfortable sofas for relaxation</div>
          </div>
        </div>
        <div class="product">
          <div class="icon">🪑</div>
          <div>
            <div style="font-weight:700">Armchairs</div>
            <div class="small-muted">Cozy seating for corners</div>
          </div>
        </div>
        <div class="product">
          <div class="icon">🪑</div>
          <div>
            <div style="font-weight:700">Chairs</div>
            <div class="small-muted">Modern chairs for office & dining</div>
          </div>
        </div>
      </div>

      <div class="drop">
        <div class="chair-visual" aria-hidden="true">
          <!-- Replace with product image or <img> tag -->
          Drop Chair — Yellow Leather
        </div>

        <div class="chair-copy">
          <h3>Drop Chair</h3>
          <p class="small-muted">A stunning piece of furniture that combines modern design with timeless elegance. Its distinctive profile and warm tones make it a real eye-catcher while remaining comfortable and durable for everyday use.</p>
          <div style="margin-top:14px">
            <button class="btn btn-accent">Learn more</button>
            <button class="btn btn-ghost">Buy now</button>
          </div>
        </div>
      </div>
    </section>


  </div>
</x-layout>
<script>
  // small script for dynamic year
  document.getElementById('yr').textContent = new Date().getFullYear();
</script>

</body>
</html>