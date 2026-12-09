document.addEventListener('DOMContentLoaded',()=>{
 const spin=document.getElementById('spinBtn'),wheel=document.getElementById('wheel');
 if(spin&&wheel){spin.addEventListener('click',()=>{spin.disabled=true;wheel.classList.remove('spinning');void wheel.offsetWidth;wheel.classList.add('spinning');const prizes=['Diskon 5%','Diskon 10%','Gratis pewangi','Coba lagi','Diskon 15%','Bonus 1 kg'];setTimeout(()=>{document.getElementById('spinResult').textContent='Hadiah: '+prizes[Math.floor(Math.random()*prizes.length)];spin.disabled=false;},1200);});}
 const scratch=document.getElementById('scratchBtn');if(scratch){scratch.addEventListener('click',()=>{const p=['Diskon 5%','Diskon 10%','Gratis pewangi','Bonus 1 kg'];document.getElementById('scratch').textContent='✨ HADIAH TERBUKA ✨';document.getElementById('scratchResult').textContent='Hadiah: '+p[Math.floor(Math.random()*p.length)];scratch.disabled=true;});}
});


// Customer games: the server decides and stores every winning voucher.
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.game-play-form[data-animation="spin"]').forEach(form => {
    form.addEventListener('submit', event => {
      if (form.dataset.ready === '1') return;
      event.preventDefault();
      if (!form.reportValidity()) return;
      const wheel = document.getElementById('customerWheel');
      const button = form.querySelector('.game-submit');
      if (wheel) wheel.classList.add('spinning');
      if (button) { button.disabled = true; button.textContent = 'Roda sedang berputar...'; }
      form.dataset.ready = '1';
      window.setTimeout(() => HTMLFormElement.prototype.submit.call(form), 1450);
    });
  });

  const canvas = document.getElementById('scratchCanvas');
  const scratchForm = document.querySelector('.game-play-form[data-animation="scratch"]');
  if (canvas && scratchForm) {
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const button = scratchForm.querySelector('.game-submit');
    ctx.fillStyle = '#aab4d0';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = '#283451';
    ctx.font = 'bold  thirtypx sans-serif';
    ctx.textAlign = 'center';
    ctx.font = 'bold 28px sans-serif';
    ctx.fillText('GOSOK DI SINI', canvas.width / 2, canvas.height / 2);
    ctx.globalCompositeOperation = 'destination-out';
    let drawing = false;
    let submitted = false;
    const point = event => {
      const rect = canvas.getBoundingClientRect();
      return { x: (event.clientX - rect.left) * canvas.width / rect.width, y: (event.clientY - rect.top) * canvas.height / rect.height };
    };
    const scratch = event => {
      if (!drawing || submitted) return;
      const p = point(event);
      ctx.beginPath(); ctx.arc(p.x, p.y, 27, 0, Math.PI * 2); ctx.fill();
    };
    const checkProgress = () => {
      try {
        const pixels = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        let clear = 0;
        for (let i = 3; i < pixels.length; i += 4) if (pixels[i] < 40) clear++;
        const ratio = clear / (pixels.length / 4);
        if (ratio > .42 && !submitted) {
          submitted = true;
          canvas.style.transition = 'opacity .35s'; canvas.style.opacity = '0';
          if (button) { button.disabled = false; button.textContent = 'Hadiah terbuka — ambil voucher'; }
          window.setTimeout(() => HTMLFormElement.prototype.submit.call(scratchForm), 450);
        }
      } catch (e) { /* Canvas remains usable if pixel inspection is blocked. */ }
    };
    canvas.addEventListener('pointerdown', event => { drawing = true; canvas.setPointerCapture(event.pointerId); scratch(event); });
    canvas.addEventListener('pointermove', scratch);
    ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(name => canvas.addEventListener(name, () => { if (drawing) { drawing = false; checkProgress(); } }));
    if (button) { button.disabled = true; button.textContent = 'Gosok kartu di atas'; }
  }
});
