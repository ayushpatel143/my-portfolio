const contactForm=document.getElementById('form'); if(contactForm){contactForm.addEventListener('submit',function(e){e.preventDefault();document.getElementById('msg').innerHTML='<p>✓ Thanks! Your message has been received. I will get back to you soon.</p>';this.reset();});}

// ===== SCROLL REVEAL ANIMATION =====
const revealItems = document.querySelectorAll(
    '.section .container, .project, .section article, .skill, .about-box, .pills, .cta .container'
);

revealItems.forEach((el) => el.classList.add('reveal'));

const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });

revealItems.forEach((el) => revealObserver.observe(el));

// ===== MOUSE PARALLAX FOR PORTRAIT =====
const portraitWrap = document.querySelector('.portrait-wrap');

if (portraitWrap && window.matchMedia('(pointer:fine)').matches) {
    portraitWrap.addEventListener('mousemove', (e) => {
        const r = portraitWrap.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        portraitWrap.style.transform =
            `translateY(-6px) rotateY(${x * 5}deg) rotateX(${y * -5}deg)`;
    });

    portraitWrap.addEventListener('mouseleave', () => {
        portraitWrap.style.transform = '';
    });
}
