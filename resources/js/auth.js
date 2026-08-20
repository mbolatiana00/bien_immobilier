function showTab(tab){
  document.querySelectorAll('.auth-tabs button').forEach(function(b){
    b.classList.toggle('active', b.dataset.tab === tab);
  });
  document.getElementById('tab-login').classList.toggle('d-none', tab !== 'login');
  document.getElementById('tab-register').classList.toggle('d-none', tab !== 'register');
}

document.querySelectorAll('.auth-tabs button').forEach(function(btn){
  btn.addEventListener('click', function(){ showTab(btn.dataset.tab); });
});

function togglePwd(id, btn){
  var input = document.getElementById(id);
  var icon = btn.querySelector('i');
  if(input.type === 'password'){
    input.type = 'text';
    icon.classList.replace('bi-eye', 'bi-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.replace('bi-eye-slash', 'bi-eye');
  }
}

function checkStrength(value){
  var bars = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];
  var score = 0;
  if(value.length >= 8) score++;
  if(/[A-Z]/.test(value)) score++;
  if(/[0-9]/.test(value)) score++;
  if(/[^A-Za-z0-9]/.test(value)) score++;

  var colors = ['#A6402F', '#A9832E', '#A9832E', '#3E6B4F'];
  bars.forEach(function(bar, i){
    bar.style.background = i < score ? colors[score - 1] : 'var(--line)';
  });
}

// IMPORTANT : on ne fait plus e.preventDefault() ici.
// Le formulaire se soumet normalement en POST vers /login (route Laravel).
// On garde juste le nettoyage du message d'erreur affiché au chargement précédent.
document.getElementById('form-login').addEventListener('submit', function(){
  document.getElementById('login-error').classList.add('d-none');
});

// Pour register : on bloque UNIQUEMENT si les mots de passe ne correspondent pas.
// Sinon, le formulaire part normalement vers /register.
document.getElementById('form-register').addEventListener('submit', function(e){
  var pwd = document.getElementById('register-password').value;
  var confirm = document.getElementById('register-password-confirm').value;
  if(pwd !== confirm){
    e.preventDefault();
    alert("Les mots de passe ne correspondent pas.");
  }
});