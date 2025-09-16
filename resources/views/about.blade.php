<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup - Forest Tours</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="navbar">
    <div class="logo">🌲Forest</div>
    <nav id="nav-menu">
      <a href="index.html">Home</a>
      <a href="signup.html" class="active">Signup</a>
      <a href="dashboard.html">Dashboard</a>
    </nav>
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>
  </header>

  <section class="form-section">
    <form class="signup-form">
      <h2>Create an Account</h2>
      <input type="text" placeholder="Full Name" required>
      <input type="email" placeholder="Email" required>
      <input type="password" placeholder="Password" required>
      <button type="submit" class="btn">Signup</button>
    </form>
  </section>

  <footer>
    <p>&copy; 2025 Forest Tours</p>
  </footer>

  <script>
    function toggleMenu(){
      document.getElementById("nav-menu").classList.toggle("active");
    }
  </script>
</body>
</html>

<style>
/* General Reset */
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: Arial, sans-serif; color: #fff; background: #111; }

/* Navbar */
.navbar { display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background: rgba(0,0,0,0.7); position: sticky; top: 0; z-index: 1000; }
.navbar .logo { font-weight: bold; font-size: 1.5rem; }
.navbar nav { display: flex; gap: 20px; }
.navbar nav a { color: #fff; text-decoration: none; transition: 0.3s; }
.navbar nav a:hover, .navbar nav a.active { color: #0f0; }
.menu-toggle { display: none; cursor: pointer; font-size: 1.8rem; }

/* Hero Section */
.hero { height: 90vh; background-size: cover; background-position: center; display: flex; align-items: center; justify-content: center; text-align: center; }
.hero-content { background: rgba(0,0,0,0.6); padding: 30px; border-radius: 10px; }
.hero h1 { font-size: 2.5rem; margin-bottom: 10px; }
.hero p { font-size: 1.2rem; margin-bottom: 20px; }
.btn { padding: 10px 20px; background: #0f0; color: #000; text-decoration: none; border-radius: 5px; font-weight: bold; }

/* Tours */
.tours { padding: 50px 20px; text-align: center; background: #222; }
.tour-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr)); gap: 20px; margin-top: 20px; }
.tour-card { height: 200px; background-size: cover; background-position: center; display: flex; flex-direction: column; justify-content: flex-end; padding: 20px; border-radius: 10px; position: relative; }
.tour-card h3 { margin-bottom: 10px; }

/* Testimonials */
.testimonials { padding: 50px 20px; background: #333; text-align: center; }
.testimonial-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr)); gap: 20px; margin-top: 20px; }
blockquote { background: rgba(0,0,0,0.5); padding: 20px; border-radius: 10px; }

/* Form */
.form-section { display: flex; justify-content: center; align-items: center; height: 80vh; background: url('<!-- Signup background -->') center/cover no-repeat; }
.signup-form { background: rgba(0,0,0,0.7); padding: 30px; border-radius: 10px; width: 100%; max-width: 400px; display: flex; flex-direction: column; gap: 15px; }
.signup-form input { padding: 10px; border: none; border-radius: 5px; }
.signup-form button { border: none; cursor: pointer; }

/* Dashboard */
.dashboard { padding: 50px 20px; background: #222; text-align: center; }
.cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap: 20px; margin-top: 20px; }
.card { background: #444; padding: 20px; border-radius: 10px; }

/* Footer */
footer { text-align: center; padding: 20px; background: #000; }

/* Mobile */
@media(max-width:768px){
  .navbar nav { display: none; flex-direction: column; background: rgba(0,0,0,0.9); position: absolute; top: 60px; right: 20px; padding: 20px; border-radius: 8px; }
  .navbar nav.active { display: flex; }
  .menu-toggle { display: block; }
}

</style>