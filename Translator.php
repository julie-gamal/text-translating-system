<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="css/style.css">

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Translator</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">


</head>




<body>
<canvas id="bgCanvas"></canvas>


<header>
  <div style="display:flex;align-items:center;gap:15px;">
    <span class="menu-btn" id="menuBtn">☰</span>

    <div class="logo">
  <img src="images\Translate.png" alt="GlobeTranslate Logo" style="height:35px;vertical-align:middle;margin-right:5px;">
  <span>GlobeTranslate</span>
</div>

  </div>
  <div class="top-buttons">
    <button>Upgrade</button>
    <button onclick="openLogin()">Login</button>
    <button onclick="openSignup()">Signup</button>
    <label class="switch"><input type="checkbox" id="modeSwitch" onchange="toggleMode()"><span class="slider"></span></label>
  </div>
</header>

<div class="sidebar" id="sidebar">
  <ul>
    <li>Paraphraser</li>
    <li>Grammar Checker</li>
    <li>Plagiarism Checker</li>
    <li>Summarizer</li>
    <li>Translator</li>
    <li>Settings</li>
  </ul>
</div>


<!-- 🌟 Hero Section -->
<section id="hero" style="text-align:center;padding:120px 20px 100px;">
  <h1 style="font-size:48px;color:#00ffff;margin-bottom:15px;">Break the Language Barrier Instantly</h1>
  <p style="font-size:18px;color:#ccc;margin-bottom:35px;">Translate words, phrases, or entire documents with AI accuracy.</p>
  <button id="startBtn" style="background:linear-gradient(45deg,#00ffff,#00b3b3);color:#000;padding:15px 40px;border:none;border-radius:30px;font-weight:600;font-size:18px;cursor:pointer;box-shadow:0 0 15px #00ffff;">Start Translating</button>
</section>
<!-- ⚡ Key Features Section -->
<section id="features" class="features-section">
  <h2>Key Features</h2>
  <div class="features-grid">
   <div class="feature-card">
  <img src="images\icons8-flash-on-40.png" alt="Instant Translation Icon" style="width: 40px; height: 40px; margin-bottom: 10px;">
  <h3>Instant Translation</h3>
  <p>Get results in seconds with lightning-fast AI.</p>
</div>


   <div class="feature-card">
  <img src="images\earth-grid.png" alt="Instant Translation Icon" style="width: 40px; height: 40px; margin-bottom: 10px;">
      <h3>100+ Languages</h3>
      <p>Supports global communication effortlessly.</p>
    </div>

    <div class="feature-card">
  <img src="images\brainstorm.png" alt="Instant Translation Icon" style="width: 40px; height: 40px; margin-bottom: 10px;">
      <h3>AI-Powered Accuracy</h3>
      <p>Advanced models for natural translations.</p>
    </div>

    <div class="feature-card">
  <img src="images\padlock.png" alt="Instant Translation Icon" style="width: 40px; height: 40px; margin-bottom: 10px;">
      <h3>Secure & Private</h3>
      <p>Your text is never stored or shared.</p>
    </div>
  </div>
</section>










<section style="padding:100px 20px;text-align:center;">
  <h2 style="color:#00ffff;font-size:36px;margin-bottom:40px;">Why Choose MyTranslator?</h2>
  <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:30px;">
    <div style="max-width:280px; background:rgba(255,255,255,0.05); border-radius:15px; padding:25px;">
  <img src="images\light-bulb.png" alt="Smart Context Icon" style="width: 40px; height: 40px; margin-bottom: 10px;">
  <h3>Smart Context Understanding</h3>
  <p>Our AI doesn’t just translate words—it understands the meaning.</p>
</div>

    <div style="max-width:280px; background:rgba(255,255,255,0.05); border-radius:15px; padding:25px;">
  <img src="images\startup.png" alt="Smart Context Icon" style="width: 40px; height: 40px; margin-bottom: 10px;">
  <h3>Lightning Fast</h3>
      <p>Get your translations instantly with real-time processing.</p>
    </div>
        <div style="max-width:280px; background:rgba(255,255,255,0.05); border-radius:15px; padding:25px;">
  <img src="images\lock.png" alt="Smart Context Icon" style="width: 40px; height: 40px; margin-bottom: 10px;">
   <h3>Data Privacy</h3>
      <p>All translations happen securely — your data stays yours.</p>
    </div>
  </div>
</section>


<main>
  <div class="translator-box">
  <div class="boxes">
    <!-- Left Box (Input) -->
    <div class="box">
      <div class="lang-select-container">
        <select id="fromLang" class="lang-select">
          <option value="en" selected>English</option>
          <option value="ar">Arabic</option>
          <option value="es">Spanish</option>
          <option value="fr">French</option>
          <option value="de">German</option>
          <option value="ru">Russian</option>
          <option value="ja">Japanese</option>
          <option value="zh">Chinese (Simplified)</option>
          <option value="it">Italian</option>
          <option value="pt">Portuguese</option>
          <option value="tr">Turkish</option>
          <option value="ko">Korean</option>
          <option value="hi">Hindi</option>
        </select>
      </div>
      <textarea id="inputText" placeholder="Enter text to translate..."></textarea>
    </div>

    <!-- Middle Swap Icon -->
    <div class="swap-btn" onclick="swapLanguages()">⇄</div>

    <!-- Right Box (Output) -->
    <div class="box">
      <div class="lang-select-container">
        <select id="toLang" class="lang-select">
          <option value="ar" selected>Arabic</option>
          <option value="en">English</option>
          <option value="es">Spanish</option>
          <option value="fr">French</option>
          <option value="de">German</option>
          <option value="ru">Russian</option>
          <option value="ja">Japanese</option>
          <option value="zh">Chinese (Simplified)</option>
          <option value="it">Italian</option>
          <option value="pt">Portuguese</option>
          <option value="tr">Turkish</option>
          <option value="ko">Korean</option>
          <option value="hi">Hindi</option>
        </select>
      </div>
      <div class="output" id="outputText">Translation will appear here...</div>
    </div>
  </div>

  <button class="translate-btn" onclick="translateText()">Translate</button>
</div>







  
</main>







<footer>
  <div>
    <h3>Product</h3>
    <a href="pages/features.php">Features</a>
    <a href="pages/pricing.php">Pricing</a>
    <a href="pages/api.php">API</a>
  </div>
  <div>
    <h3>Company</h3>
    <a href="pages/about.php">About Us</a>
    <a href="pages/careers.php">Careers</a>
    <a href="pages/press.php">Press</a>
  </div>
  <div>
    <h3>Support</h3>
    <a href="pages/help.php">Help Center</a>
    <a href="pages/contact.php">Contact</a>
    <a href="pages/terms.php">Terms & Privacy</a>
  </div>
  <div>
    <h3>Follow Us</h3>
    <a href="https://twitter.com">Twitter</a>
    <a href="https://facebook.com">Facebook</a>
    <a href="https://linkedin.com">LinkedIn</a>
  </div>
  <p>© 2025 MyTranslator. All rights reserved.</p>
</footer>

<!-- Popups -->
<!-- Login Popup -->
<div class="overlay" id="loginOverlay">
  <div class="popup-box">
    <span class="close-btn" onclick="closeLogin()">✕</span>
    <h2>Login</h2>

    <form id="loginForm">
  <input type="text" name="email" placeholder="Username or Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Login</button>
</form>


    <a href="#" class="forgot" style="display:block; margin-top:10px;">Forgot Password?</a>


    <div class="social-login">
      <p style="margin-top:15px;margin-bottom:8px;color:#ccc;">Or login with</p>
      <button class="google-btn">Continue with Google</button>
      <button class="facebook-btn">Continue with Facebook</button>
      <button class="apple-btn">Continue with Apple</button>
    </div>
  </div>
</div>

<!-- Signup Popup -->
<div class="overlay" id="signupOverlay">
  <div class="popup-box">
    <span class="close-btn" onclick="closeSignup()">✕</span>
    <h2>Sign Up</h2>

    <form action="signup.php" method="POST">
      <input type="text" name="username" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Sign Up</button>
    </form>

    <div class="social-login">
      <p style="margin-top:15px;margin-bottom:8px;color:#ccc;">Or sign up with</p>
      <button class="google-btn">Sign up with Google</button>
      <button class="facebook-btn">Sign up with Facebook</button>
      <button class="apple-btn">Sign up with Apple</button>
    </div>
  </div>
</div>


</div>


<script src="js/main.js"></script>




<div id="toast" style="position: fixed; bottom: 20px; left: 50%; transform: translateX(-50%);
                        background: #333; color: #fff; padding: 12px 20px; border-radius: 5px;
                        display: none; z-index: 9999;"></div>

<script>
function showToast(message, color = '#333') {
    const toast = document.getElementById('toast');
    toast.innerText = message;
    toast.style.background = color;
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 3000);
}

// LOGIN FORM
document.querySelector('#loginOverlay form').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);
    fetch('login.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        showToast(data.message, data.status === 'success' ? 'green' : 'red');
        if(data.status === 'success') {
            document.getElementById('loginOverlay').style.display = 'none';
        }
    });
});

// SIGNUP FORM
document.querySelector('#signupOverlay form').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);
    fetch('signup.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        showToast(data.message, data.status === 'success' ? 'green' : 'red');
        if(data.status === 'success') {
            document.getElementById('signupOverlay').style.display = 'none';
        }
    });
});
</script>

</body>
</html>
