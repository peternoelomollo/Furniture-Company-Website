<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Nalu Foundation</title>

  <style>
     * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  }
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #fff;
      color: #333;
    }

    header {
      background-color: #000;
      color: #fff;
      text-align: center;
      padding: 2rem 1rem;
    }

    header h1 {
      margin: 0.5rem 0;
      font-size: 2.5rem;
    }

    header p {
      font-style: italic;
      margin-bottom: 1rem;
    }

    header img.hero {
      width: 100%;
      max-height: 300px;
      object-fit: cover;
    }

    section {
      padding: 2rem 1rem;
      border-bottom: 1px solid #ccc;
      max-width: 900px;
      margin: auto;
    }

    h2 {
      color: #000;
      margin-bottom: 1rem;
    }

    ul {
      list-style: none;
      padding: 0;
    }

    ul li {
      margin-bottom: 1rem;
    }

    .quote {
      background-color: #f5f5f5;
      text-align: center;
      font-style: italic;
      padding: 2rem 1rem;
    }

    .quote p:last-child {
      font-weight: bold;
      margin-top: 1rem;
    }

    .contact {
      background-color: #eee;
      padding: 2rem 1rem;
    }

    .contact p {
      margin: 0.5rem 0;
    }

    a {
      color: #000;
      text-decoration: none;
      font-style: inherit;
      color: inherit;
      text-decoration: none ;
    }

    a:hover {
      text-decoration: underline;
    }

    footer {
      text-align: center;
      padding: 1rem;
      font-size: 0.9rem;
      background-color: #000;
      color: #fff;
    }
  </style>
</head>
<body>

  <header>
    <h1>Nalu Foundation</h1>
    <p>Expertise. Collaboration. Commitment. Value.</p>
    <img src="architecture.jpg" alt="Architectural Background" class="hero" />
  </header>

  <section>
    <h2>Company Profile</h2>
    <p>Nalu Foundation is growing on the root of integrity, professionalism, and dedication to client business success. We offer tailored technological and financial solutions to meet the unique needs of businesses and individuals.</p>
  </section>

  <section>
    <h2>Our Services</h2>
    <ul>
      <li><strong>01. Cloud Developement:</strong> Accurate, timely, and stress-free AI Cloud intergration with Oracle fusion apps and or AWS  for your Company.</li>
      <li><strong>02. Web Package:</strong> Helping new businesses get off the ground with cutting edge Microservice websites and or Application for logical intergration of Managerial, Sales and  Accounting aspects for financial footing.</li>
      <li><strong>03. Entreprise Management:</strong> Strategic planning with AI to grow and protect your assets ,sales and resource .</li>
    </ul>
  </section>

  <section>
    <h2>THE STACK</h2>
    <ul>
      <li>AWS</li>
      <li>Laravel</li>
      <li>REACT</li>
      <li>Flutter</li>
      <li>My SQL</li>
    </ul>
  </section>

  <section>
    <h2>Our Client Roster</h2>
    <ul>
      <li>Smart World Technologies Ltd.</li>
      <li>Adventure Apparel</li>
      <li> <a href="/home">Furniture desgn</a> </li>
      <li>Portland Brewing Co.</li>
      <li>Horizon Architecture</li>
    </ul>
  </section>

  <section class="quote">
    <p> <i> "Software and AI is our expertise. We'll take care of it, so you can focus on yours."</i> </p>
    <p>— Noel Omollo, CEO</p>
  </section>

  <section class="contact">
    <h2>Let's work together...</h2>
    <p><strong>Address:</strong> 123 MOI Avenue, Nairobi, OR 0100</p>
    <p><strong>Phone:</strong> (+254) 11-33-23-000</p>
    <p><strong>Email:</strong> <a href="mailto:hello@stratford.com">pnmollo.g@gmail.com</a></p>
    <p><strong>REPO:</strong> <a href="#">github.com</a></p>
  </section>

  <footer>
    &copy; 2025 Nalu Foundation. All rights reserved.
  </footer>

</body>
</html>


{{-- <style>
    /* Reset and base styles */
 * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
 }

 body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #fff;
  color: #333;
  line-height: 1.6;
 }

/* Header styles */
 header {
  background-color: #000;
  color: #fff;
  text-align: center;
  padding: 2rem 1rem;
 }

 header h1 {
  font-size: 2.5rem;
  margin-bottom: 0.5rem;
 }

 header p {
  font-style: italic;
  font-size: 1.2rem;
  margin-bottom: 1rem;
 }

 header img.hero {
  width: 100%;
  max-height: 300px;
  object-fit: cover;
 }

/* Section styles */
 section {
  padding: 2rem 1rem;
  border-bottom: 1px solid #ccc;
  max-width: 900px;
  margin: auto;
 }

 h2 {
  font-size: 1.8rem;
  margin-bottom: 1rem;
  color: #000;
 }

 ul {
  list-style: none;
  padding-left: 0;
 }
 
 ul li {
  margin-bottom: 1rem;
  font-size: 1rem;
 }

/* Quote section */
 .quote {
  background-color: #f5f5f5;
  text-align: center;
  font-style: italic;
  padding: 2rem 1rem;
 }

 .quote p:last-child {
  font-weight: bold;
  margin-top: 1rem;
 }

/* Contact section */
 .contact {
  background-color: #eee;
  padding: 2rem 1rem;
 }

 .contact p {
  margin: 0.5rem 0;
  font-size: 1rem;
 }

 a {
  color: #000;
  text-decoration: none;
 }

 a:hover {
  text-decoration: underline;
 }

/* Footer styles */
 footer {
  text-align: center;
  padding: 1rem;
  font-size: 0.9rem;
  background-color: #000;
  color: #fff;
 }



</style> --}}