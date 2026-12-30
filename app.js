// Uthibitisho kabla ya kufuta
document.querySelectorAll('form[data-confirm]').forEach(function (f) {
  f.addEventListener('submit', function (ev) {
    if (!confirm(f.dataset.confirm)) ev.preventDefault();
  });
});

// Kipimo cha nguvu ya password (register)
var pw = document.getElementById('password');
var out = document.getElementById('strength');
if (pw && out) {
  pw.addEventListener('input', function () {
    var v = pw.value, s = 0;
    if (v.length >= 8) s++;
    if (/[A-Z]/.test(v)) s++;
    if (/[a-z]/.test(v)) s++;
    if (/\d/.test(v)) s++;
    if (/[^A-Za-z0-9]/.test(v)) s++;
    var t = ['Dhaifu sana', 'Dhaifu', 'Wastani', 'Nzuri', 'Imara', 'Imara sana'][s];
    out.textContent = v ? 'Nguvu: ' + t : '';
    out.style.color = s < 3 ? '#b91c1c' : '#166534';
  });
}
