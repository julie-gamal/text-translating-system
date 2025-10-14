document.getElementById("startBtn").addEventListener("click",()=>{
  document.querySelector(".translator-box").scrollIntoView({behavior:"smooth"});
});






function toggleSidebar(){document.getElementById('sidebar').classList.toggle('active');}
function toggleMode(){
  const body=document.body;
  const switchInput=document.getElementById("modeSwitch");
  if(switchInput.checked){body.classList.add("light");localStorage.setItem("theme","light");}
  else{body.classList.remove("light");localStorage.setItem("theme","dark");}
}
window.addEventListener("load",()=>{const t=localStorage.getItem("theme");const s=document.getElementById("modeSwitch");if(t==="light"){document.body.classList.add("light");s.checked=true;}});
function openLogin(){document.getElementById('loginOverlay').classList.add('active');}
function closeLogin(){document.getElementById('loginOverlay').classList.remove('active');}
function openSignup(){document.getElementById('signupOverlay').classList.add('active');}
function closeSignup(){document.getElementById('signupOverlay').classList.remove('active');}
async function translateText(){
  const input=document.getElementById("inputText").value.trim();
  const output=document.getElementById("outputText");
  if(!input){output.textContent="";return;}
  output.textContent="Translating...";
  try{
    const fromLang = document.getElementById("fromLang").value;
const toLang = document.getElementById("toLang").value;
const r = await fetch(`https://api.mymemory.translated.net/get?q=${encodeURIComponent(input)}&langpair=${fromLang}|${toLang}`);





    const d=await r.json();
    output.textContent=d.responseData.translatedText||"Translation failed.";
  }catch{output.textContent="Error connecting to translation service.";}
}
document.getElementById("inputText").addEventListener("input",function(){if(this.value.trim()===""){document.getElementById("outputText").textContent="";}});



// 🧠 Auto-Translate While Typing
let typingTimer;
const typingDelay = 800; // ms delay after user stops typing

document.getElementById("inputText").addEventListener("input", function() {
  clearTimeout(typingTimer);
  const text = this.value.trim();
  if (text) {
    typingTimer = setTimeout(() => {
      translateText();
    }, typingDelay);
  } else {
    document.getElementById("outputText").textContent = "";
  }
});



// 🌟 Glowing cursor trail
document.addEventListener("mousemove", e => {
  const sparkle = document.createElement("div");
  sparkle.className = "spark";
  sparkle.style.left = e.pageX + "px";
  sparkle.style.top = e.pageY + "px";
  document.body.appendChild(sparkle);
  setTimeout(()=>sparkle.remove(), 800);
});



const canvas = document.getElementById('bgCanvas');
const ctx = canvas.getContext('2d');
let particles = [];

function resize() {
  canvas.width = innerWidth;
  canvas.height = innerHeight;
}
window.addEventListener('resize', resize);
resize();

for (let i = 0; i < 80; i++) {
  particles.push({
    x: Math.random() * innerWidth,
    y: Math.random() * innerHeight,
    r: Math.random() * 2 + 1,
    dx: (Math.random() - 0.5) * 0.5,
    dy: (Math.random() - 0.5) * 0.5
  });
}

function draw() {
  ctx.clearRect(0,0,innerWidth,innerHeight);
  ctx.fillStyle = 'rgba(0,255,255,0.4)';
  for (let p of particles) {
    ctx.beginPath();
    ctx.arc(p.x, p.y, p.r, 0, Math.PI*2);
    ctx.fill();
    p.x += p.dx;
    p.y += p.dy;
    if (p.x < 0 || p.x > innerWidth) p.dx *= -1;
    if (p.y < 0 || p.y > innerHeight) p.dy *= -1;
  }
  requestAnimationFrame(draw);
}
draw();




const menuBtn = document.getElementById("menuBtn");
const sidebar = document.getElementById("sidebar");

menuBtn.addEventListener("mouseenter", () => {
  sidebar.classList.add("active");
});

sidebar.addEventListener("mouseleave", () => {
  sidebar.classList.remove("active");
});




function swapLanguages() {
  const from = document.getElementById("fromLang");
  const to = document.getElementById("toLang");
  const temp = from.value;
  from.value = to.value;
  to.value = temp;

  const input = document.getElementById("inputText");
  const output = document.getElementById("outputText");
  const tempText = input.value;
  input.value = output.textContent;
  output.textContent = tempText || "Translation will appear here...";
}




// Login form AJAX
document.getElementById('loginForm').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);

    fetch('login.php', { method: 'POST', body: formData })
        .then(res => res.text()) // <-- use text, not json
        .then(data => {
            if (data === 'admin_success') {
                window.location.href = 'admin.php'; // ✅ Redirect to admin page
            } else if (data === 'success') {
                showMessage('Login successful!', 'success');
                closeLogin();
            } else {
                showMessage(data, 'error');
            }
        })
        .catch(err => console.error(err));
});


// Toast function
function showMessage(msg, type='info'){
    const toast = document.createElement('div');
    toast.textContent = msg;
    toast.style.position = 'fixed';
    toast.style.bottom = '20px';
    toast.style.left = '50%';
    toast.style.transform = 'translateX(-50%)';
    toast.style.padding = '12px 20px';
    toast.style.borderRadius = '8px';
    toast.style.color = '#fff';
    toast.style.fontWeight = 'bold';
    toast.style.zIndex = 9999;
    toast.style.opacity = 0;
    toast.style.transition = 'opacity 0.5s';

    if(type==='success') toast.style.background = '#00c853';
    else if(type==='error') toast.style.background = '#ff1744';
    else toast.style.background = '#2196f3';

    document.body.appendChild(toast);
    setTimeout(()=> toast.style.opacity = 1, 50);
    setTimeout(()=> { toast.style.opacity = 0; setTimeout(()=>toast.remove(),500); }, 3000);
}























