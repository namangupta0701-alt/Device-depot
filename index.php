<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
 include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>productdepot</title>
  
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- AOS CSS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
  
  <!-- Custom Animation CSS -->
  <style>
    @keyframes scroll-x {
      0% { transform: translateX(0%); }
      100% { transform: translateX(-50%); }
    }
    .animate-scroll-x {
      animation: scroll-x 25s linear infinite;
    }
  </style>
</head>
<body class="bg-white text-black font-sans">

 <!-- Navbar -->
<header class="fixed top-0 left-0 w-full z-50 backdrop-blur-xl bg-white/70 shadow-md">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    
    <!-- Logo -->
    <h1 class="text-2xl font-bold tracking-wider text-gray-800">
      PROUCT<span class="text-indigo-600">DEPOT</span>
    </h1>

    <!-- Desktop Nav -->
    <nav class="hidden md:flex space-x-8 text-sm font-medium text-gray-700">
      <a href="index.php" class="hover:text-indigo-600 transition relative group">
        Home
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span>
      </a>
      <a href="about.html" class="hover:text-indigo-600 transition relative group">
        About
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span>
      </a>
      <a href="catagory.php" class="hover:text-indigo-600 transition relative group">
      Catagory
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span>
      </a>
      <a href="customer_profile.php" class="hover:text-indigo-600 transition relative group">
        Account
        <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 transition-all duration-300 group-hover:w-full"></span>
      </a>
    </nav>
  </div>
</header>

<?php
  $activePage = basename($_SERVER['PHP_SELF']);
?>

<!-- Mobile Bottom Navbar -->
<nav class="fixed bottom-0 left-0 w-full bg-white shadow-t border-t md:hidden z-50">
  <div class="flex justify-around items-center text-gray-600 text-sm font-medium py-2">
    
    <!-- Home -->
    <a href="index.php" class="flex flex-col items-center <?= $activePage == 'index.php' ? 'text-indigo-600' : 'hover:text-indigo-600' ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7m-9 2v8" />
      </svg>
      Home
    </a>

    <!-- About -->
    <a href="about.html" class="flex flex-col items-center <?= $activePage == 'about.html' ? 'text-indigo-600' : 'hover:text-indigo-600' ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
      </svg>
      About
    </a>

    <!-- Category -->
    <a href="catagory.php" class="flex flex-col items-center <?= $activePage == 'category.php' ? 'text-indigo-600' : 'hover:text-indigo-600' ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h6v6m2 4H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v14a2 2 0 01-2 2z" />
      </svg>
      Category
    </a>

    <!-- Account -->
    <a href="customer_profile.php" class="flex flex-col items-center <?= $activePage == 'account.php' ? 'text-indigo-600' : 'hover:text-indigo-600' ?>">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 018 16h8a4 4 0 012.879 1.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
      </svg>
      Account
    </a>

  </div>
</nav>




  <!-- Spacer for fixed header -->
  <div class="h-16"></div>

<!-- Hero Section -->
<!-- Hero Section -->
<section class="relative overflow-hidden bg-white text-gray-900 py-5">
  <div class="container mx-auto px-6 lg:px-16 flex flex-col-reverse lg:flex-row items-center justify-between gap-20">

    <!-- Left Content -->
    <div class="max-w-2xl text-center lg:text-left" data-aos="fade-up">
      <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6 tracking-tight">
        Revolutionize Your <br class="hidden md:block" />
       Electronics <span class="text-blue-600">B2B</span> <br />
        <span class="bg-gradient-to-r from-blue-400 to-teal-400 bg-clip-text text-transparent">
          Supply Chain
        </span>
      </h1>
      <p class="text-lg text-gray-600 mb-8 leading-relaxed">
        Empower your business with smart, scalable, and efficient FMCG solutions tailored for industry leaders.
      </p>
      <a href="#contact" class="inline-block bg-gradient-to-r from-blue-500 to-teal-400 hover:brightness-110 px-8 py-4 font-semibold rounded-full shadow-md text-white transition transform duration-300 ease-in-out">
        Get Started
      </a>
    </div>

    <!-- Right Image -->
    <div class="relative w-full max-w-md lg:max-w-lg" data-aos="fade-left">
      <div class="absolute -top-10 -left-10 w-72 h-72 bg-blue-200 rounded-full opacity-30 blur-3xl animate-pulse mix-blend-multiply"></div>
      <img src="images/1686137572046.jfif" alt="FMCG Supply Chain" class="w-full rounded-3xl shadow-lg transform hover:scale-105 transition duration-500 ease-in-out" />
    </div>

  </div>
</section>

<!-- Featured Products Section -->
<!-- ✅ Featured Products Section -->
<section class="py-10 bg-gradient-to-b from-white via-gray-50 to-white relative">
  <div class="max-w-7xl mx-auto px-6 lg:px-10">

    <!-- Heading -->
    <div class="text-center mb-16">
      <h2 class="text-4xl md:text-5xl font-extrabold text-gray-800 tracking-tight mb-4">
        🚀 Our Featured Electronics
      </h2>
      <p class="text-lg text-gray-600 max-w-2xl mx-auto">
        Browse top‑selling gadgets, accessories, and smart devices—handpicked for quality and unbeatable value.
      </p>
    </div>

    <!-- ✅ Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      <?php
      try {
          $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC ");

          while ($row = $stmt->fetch()):
      ?>
      <div class="bg-white rounded-3xl shadow-lg p-6 pt-10 relative overflow-hidden group hover:shadow-2xl hover:scale-[1.03] transition-transform duration-300 flex flex-col justify-between h-full">

        <!-- Badge -->
        <div class="absolute top-4 left-4 z-10">
          <span class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-xs font-medium px-4 py-1.5 rounded-xl shadow-md shadow-blue-200 backdrop-blur-sm border border-white/20">
            <?php echo htmlspecialchars($row['badge']); ?>
          </span>
        </div>

        <!-- Product Image -->
        <div class="h-48 w-full mb-6 rounded-xl overflow-hidden bg-gray-100 flex items-center justify-center">
          <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105" />
        </div>

        <!-- Product Content -->
        <div class="flex flex-col flex-grow">
          <h4 class="text-xl font-semibold text-gray-900 mb-2">
            <?php echo htmlspecialchars($row['title']); ?>
          </h4>

          <p class="text-gray-600 text-sm mb-4 flex-grow">
            <?php echo substr(htmlspecialchars($row['description']), 0, 80) . '...'; ?>
          </p>

          <div class="flex items-center justify-between mb-6">
           <!-- Get Best Deal Sticker (Small & Sticker-Style) -->
<div class="mb-4">
  <div class="inline-block px-3 py-1 text-xs font-semibold text-white bg-gradient-to-r from-yellow-400 via-orange-500 to-red-500 rounded-full shadow-md border border-white rotate-[-3deg] hover:rotate-0 transition-transform duration-300">
    🎉 Ask For Price
  </div>
</div>

            <div class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
       Save <?php echo ($row['original_price'] != 0) ? round((($row['original_price'] - $row['price']) / $row['original_price']) * 100) : '0'; ?>%

            </div>
          </div>
        </div>

        <!-- Button -->
        <a href="product.php?id=<?php echo $row['id']; ?>" class="block w-full py-3 text-center bg-gradient-to-r from-blue-500 to-teal-400 text-white rounded-xl font-semibold shadow-md hover:brightness-110 transition duration-300 mt-auto">
          View Details
        </a>
      </div>
      <?php endwhile; } catch (PDOException $e) {
        echo "<p class='text-red-500'>Database error: " . $e->getMessage() . "</p>";
      } ?>
    </div>
  </div>
</section>







  <!-- Testimonials Section -->
  <section class="py-24 px-6 bg-gradient-to-tr from-slate-100 via-white to-slate-200 relative overflow-hidden">
  <div class="max-w-7xl mx-auto text-center">
    <h2 class="text-4xl font-bold text-gray-900 mb-4">What Our Clients Say</h2>
    <p class="text-gray-500 text-lg mb-16">Real words from real people who use our service every day.</p>

    <div class="grid gap-12 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 relative z-10">
      
      <!-- Testimonial 1 -->
      <div class="relative backdrop-blur-xl bg-white/60 border border-gray-200 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition duration-300">
        <svg class="absolute top-6 right-6 w-8 h-8 text-indigo-400 opacity-30" fill="currentColor" viewBox="0 0 24 24">
          <path d="M7.17 6A5.002 5.002 0 0 0 2 11v5a1 1 0 0 0 1 1h5v-6H5.5a.5.5 0 0 1-.5-.5V11a3.003 3.003 0 0 1 2.17-2.9zM18.17 6A5.002 5.002 0 0 0 13 11v5a1 1 0 0 0 1 1h5v-6h-2.5a.5.5 0 0 1-.5-.5V11a3.003 3.003 0 0 1 2.17-2.9z"/>
        </svg>
        <p class="text-gray-700 text-base leading-relaxed mb-6">“They truly understood my needs and delivered beyond expectations. Their team is brilliant and easy to work with.”</p>
        <div class="flex items-center gap-4">
          <img src="https://randomuser.me/api/portraits/women/44.jpg" class="w-12 h-12 rounded-full shadow-md border-2 border-white" alt="Client Image">
          <div class="text-left">
            <h4 class="text-sm font-semibold text-gray-800">Simran Kaur</h4>
            <span class="text-xs text-gray-500">Marketing Head, IndigoTech</span>
          </div>
        </div>
      </div>

      <!-- Testimonial 2 -->
      <div class="relative backdrop-blur-xl bg-white/60 border border-gray-200 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition duration-300">
        <svg class="absolute top-6 right-6 w-8 h-8 text-pink-400 opacity-30" fill="currentColor" viewBox="0 0 24 24">
          <path d="M7.17 6A5.002 5.002 0 0 0 2 11v5a1 1 0 0 0 1 1h5v-6H5.5a.5.5 0 0 1-.5-.5V11a3.003 3.003 0 0 1 2.17-2.9zM18.17 6A5.002 5.002 0 0 0 13 11v5a1 1 0 0 0 1 1h5v-6h-2.5a.5.5 0 0 1-.5-.5V11a3.003 3.003 0 0 1 2.17-2.9z"/>
        </svg>
        <p class="text-gray-700 text-base leading-relaxed mb-6">“Absolutely love the simplicity and the level of detail they put into their work. Highly professional!”</p>
        <div class="flex items-center gap-4">
          <img src="https://randomuser.me/api/portraits/men/75.jpg" class="w-12 h-12 rounded-full shadow-md border-2 border-white" alt="Client Image">
          <div class="text-left">
            <h4 class="text-sm font-semibold text-gray-800">Rahul Verma</h4>
            <span class="text-xs text-gray-500">Founder, PixelNest</span>
          </div>
        </div>
      </div>

      <!-- Testimonial 3 -->
      <div class="relative backdrop-blur-xl bg-white/60 border border-gray-200 rounded-3xl p-8 shadow-xl hover:shadow-2xl transition duration-300">
        <svg class="absolute top-6 right-6 w-8 h-8 text-green-400 opacity-30" fill="currentColor" viewBox="0 0 24 24">
          <path d="M7.17 6A5.002 5.002 0 0 0 2 11v5a1 1 0 0 0 1 1h5v-6H5.5a.5.5 0 0 1-.5-.5V11a3.003 3.003 0 0 1 2.17-2.9zM18.17 6A5.002 5.002 0 0 0 13 11v5a1 1 0 0 0 1 1h5v-6h-2.5a.5.5 0 0 1-.5-.5V11a3.003 3.003 0 0 1 2.17-2.9z"/>
        </svg>
        <p class="text-gray-700 text-base leading-relaxed mb-6">“One of the best platforms I’ve worked with. Fast, reliable and super helpful. Kudos to the team!”</p>
        <div class="flex items-center gap-4">
          <img src="https://randomuser.me/api/portraits/women/90.jpg" class="w-12 h-12 rounded-full shadow-md border-2 border-white" alt="Client Image">
          <div class="text-left">
            <h4 class="text-sm font-semibold text-gray-800">Drishti Jain</h4>
            <span class="text-xs text-gray-500">COO, BrightIdeas</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


  <!-- Contact Section -->
  <section id="contact" class="py-20 px-6 bg-white">
    <div class="max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="200">
      <h3 class="text-3xl font-semibold text-center mb-10">Contact Us</h3>
      <form class="space-y-6" onsubmit="event.preventDefault(); alert('Form submitted!');">
        <input type="text" placeholder="Your Name" aria-label="Your Name" required class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        <input type="email" placeholder="Email" aria-label="Email Address" required class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        <textarea rows="5" placeholder="Your Message" aria-label="Your Message" required class="w-full border border-gray-300 px-4 py-2 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
        <button type="submit" class="bg-black text-white px-6 py-3 rounded hover:bg-gray-800 transition">Send Message</button>
      </form>
    </div>
  </section>
 <!-- ✅ Floating WhatsApp Button (Higher Position) -->
<a href="https://wa.me/919461313963" target="_blank"
   class="fixed bottom-20 right-5 z-50 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg transition-all duration-300 animate-bounce"
   aria-label="Chat on WhatsApp">
  <!-- WhatsApp SVG Icon -->
  <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 32 32">
    <path d="M16.01 2.003a13.986 13.986 0 00-12.02 21.18L2.001 30l6.982-1.963a13.986 13.986 0 107.027-26.034zm0 25.97a11.936 11.936 0 01-6.13-1.69l-.438-.26-4.145 1.165 1.173-4.04-.285-.456a11.953 11.953 0 1110.2 5.28zm6.68-8.52c-.364-.183-2.152-1.064-2.486-1.185-.334-.12-.578-.183-.82.183s-.94 1.185-1.152 1.43c-.212.243-.394.274-.728.09-.334-.183-1.41-.519-2.683-1.652-1-.892-1.674-1.993-1.868-2.326-.194-.334-.02-.513.147-.678.15-.148.334-.384.5-.576.167-.193.222-.324.334-.54.112-.214.056-.406-.028-.59-.084-.183-.82-1.973-1.125-2.708-.296-.713-.596-.613-.82-.625l-.7-.013c-.244 0-.64.092-.974.46-.334.365-1.28 1.25-1.28 3.046s1.31 3.52 1.49 3.76c.183.243 2.56 3.914 6.203 5.488.867.374 1.544.598 2.072.764.87.276 1.66.237 2.29.144.7-.104 2.152-.878 2.455-1.726.3-.848.3-1.575.21-1.726-.09-.15-.334-.243-.7-.426z"/>
  </svg>
</a>



  <!-- Footer Section -->
<footer class="bg-gray-900 text-gray-300 pt-12 pb-8">
  <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
    
    <!-- Logo & About -->
    <div>
      <h2 class="text-2xl font-bold text-white mb-3" style="font-family: 'Montserrat', sans-serif;">
        PRODUCT<span class="text-indigo-500">DEPOT</span>
      </h2>
      <p class="text-sm leading-relaxed">
        Your one-stop destination for top quality products at unbeatable prices. Trusted by thousands of customers across India.
      </p>
    </div>

    <!-- Useful Links -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-3">Useful Links</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="index.html" class="hover:text-indigo-400 transition">Home</a></li>
        <li><a href="about.html" class="hover:text-indigo-400 transition">About</a></li>
        <li><a href="catagory.php" class="hover:text-indigo-400 transition">Category</a></li>
        <li><a href="#account" class="hover:text-indigo-400 transition">Account</a></li>
      </ul>
    </div>

    <!-- Customer Support -->
    <div>
      <h3 class="text-lg font-semibold text-white mb-3">Support</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="#" class="hover:text-indigo-400 transition">Help Center</a></li>
        <li><a href="#" class="hover:text-indigo-400 transition">Privacy Policy</a></li>
        <li><a href="#" class="hover:text-indigo-400 transition">Terms & Conditions</a></li>
        <li><a href="#" class="hover:text-indigo-400 transition">Contact Us</a></li>
      </ul>
    </div>

    <!-- ✅ Stay Connected -->
<div>
  <h3 class="text-lg font-semibold text-white mb-3">Connect With Us</h3>
  <p class="text-sm mb-3">Follow us on social media for updates and offers.</p>
  <div class="flex space-x-4">

    <!-- 🌐 Facebook -->
    <a href="#" class="hover:text-indigo-500 transition" aria-label="Facebook">
      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M22.675 0H1.325C.593 0 0 .593 0 1.326v21.348C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.894-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.31h3.587l-.467 3.622h-3.12V24h6.116C23.407 24 24 23.407 24 22.674V1.326C24 .593 23.407 0 22.675 0z"/>
      </svg>
    </a>

    <!-- 📸 Instagram -->
    <a href="#" class="hover:text-indigo-500 transition" aria-label="Instagram">
      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M12 2.163c3.204 0 3.584.012 4.849.07 1.17.054 1.97.24 2.425.405a4.92 4.92 0 011.675 1.094 4.92 4.92 0 011.094 1.675c.165.455.351 1.255.405 2.425.058 1.265.07 1.645.07 4.849s-.012 3.584-.07 4.849c-.054 1.17-.24 1.97-.405 2.425a4.92 4.92 0 01-1.094 1.675 4.92 4.92 0 01-1.675 1.094c-.455.165-1.255.351-2.425.405-1.265.058-1.645.07-4.849.07s-3.584-.012-4.849-.07c-1.17-.054-1.97-.24-2.425-.405a4.92 4.92 0 01-1.675-1.094 4.92 4.92 0 01-1.094-1.675c-.165-.455-.351-1.255-.405-2.425C2.175 15.747 2.163 15.367 2.163 12s.012-3.584.07-4.849c.054-1.17.24-1.97.405-2.425a4.92 4.92 0 011.094-1.675A4.92 4.92 0 015.407 2.638c.455-.165 1.255-.351 2.425-.405C8.416 2.175 8.796 2.163 12 2.163zm0 1.837c-3.17 0-3.548.012-4.796.07-.918.042-1.417.196-1.746.326a3.09 3.09 0 00-1.117.725 3.09 3.09 0 00-.725 1.117c-.13.329-.284.828-.326 1.746-.058 1.248-.07 1.626-.07 4.796s.012 3.548.07 4.796c.042.918.196 1.417.326 1.746.165.426.397.797.725 1.117.32.328.691.56 1.117.725.329.13.828.284 1.746.326 1.248.058 1.626.07 4.796.07s3.548-.012 4.796-.07c.918-.042 1.417-.196 1.746-.326a3.09 3.09 0 001.117-.725 3.09 3.09 0 00.725-1.117c.13-.329.284-.828.326-1.746.058-1.248.07-1.626.07-4.796s-.012-3.548-.07-4.796c-.042-.918-.196-1.417-.326-1.746a3.09 3.09 0 00-.725-1.117 3.09 3.09 0 00-1.117-.725c-.329-.13-.828-.284-1.746-.326-1.248-.058-1.626-.07-4.796-.07zM12 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zm0 10.162a3.999 3.999 0 110-7.998 3.999 3.999 0 010 7.998zm6.406-11.845a1.44 1.44 0 11-2.88 0 1.44 1.44 0 012.88 0z"/>
      </svg>
    </a>

    <!-- 🔗 LinkedIn -->
    <a href="#" class="hover:text-indigo-500 transition" aria-label="LinkedIn">
      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.026-3.037-1.849-3.037-1.851 0-2.134 1.445-2.134 2.939v5.667H9.356V9h3.414v1.561h.049c.476-.899 1.637-1.848 3.369-1.848 3.598 0 4.263 2.368 4.263 5.448v6.291zM5.337 7.433a2.07 2.07 0 11.001-4.14 2.07 2.07 0 01-.001 4.14zM6.812 20.452H3.861V9h2.951v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.225.792 24 1.771 24h20.451C23.2 24 24 23.225 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/>
      </svg>
    </a>

  </div>
</div>

    </div>

  </div>

  <!-- Bottom -->
  <div class="mt-8 border-t border-gray-700 pt-4 text-center text-sm text-gray-500">
    &copy; 2025 PRODUCTDEPOT. All rights reserved.
  </div>
</footer>
<div id="leadPopup" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
  <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6 border-t-8 border-blue-600 relative">

    <!-- Close Button -->
    <button onclick="closePopup()" class="absolute top-3 right-4 text-blue-600 text-2xl hover:text-red-500">&times;</button>

    <!-- Title -->
    <h2 class="text-blue-700 text-2xl font-semibold mb-4 text-center">Quick Order Form</h2>

    <!-- Form -->
    <form class="space-y-4">
      <div>
        <label class="block text-sm text-gray-600 mb-1">Your Name</label>
        <input type="text" placeholder="Enter your name" required
          class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
      </div>

      <div>
        <label class="block text-sm text-gray-600 mb-1">Mobile Number</label>
        <input type="tel" placeholder="Enter your number" required
          class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
      </div>

      <div>
        <label class="block text-sm text-gray-600 mb-1">Product Name</label>
        <input type="text" placeholder="What product?" required
          class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
      </div>

      <div>
        <label class="block text-sm text-gray-600 mb-1">Quantity</label>
        <input type="number" placeholder="How many?" required
          class="w-full px-4 py-2 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
      </div>

      <button type="submit"
        class="w-full bg-green-600 text-white font-semibold py-2 rounded-md hover:bg-green-700 transition">
        Submit
      </button>
    </form>
  </div>
</div>

<!-- SCRIPT TO SHOW ON PAGE LOAD -->
<script>
  window.onload = function () {
    const popup = document.getElementById("leadPopup");
    popup.classList.remove("hidden");
    popup.classList.add("flex");
  };

  function closePopup() {
    const popup = document.getElementById("leadPopup");
    popup.classList.add("hidden");
    popup.classList.remove("flex");
  }
</script>


  <!-- AOS JS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true
      });
    });
  </script>
</body>
</html>