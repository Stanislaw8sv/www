const toastEl = document.querySelector('[data-toast]')
function toast(msg){
  if(!toastEl) return
  toastEl.textContent = msg
  toastEl.classList.add('show')
  clearTimeout(window.__toastTimer)
  window.__toastTimer = setTimeout(()=>toastEl.classList.remove('show'), 2200)
}
document.addEventListener('click', (e)=>{
  const a = e.target.closest('[data-add]')
  if(!a) return
  const name = a.getAttribute('data-name') || 'Товар'
  toast('Добавлено в корзину: ' + name)
})
const animEls = document.querySelectorAll('[data-reveal]')
const io = new IntersectionObserver((entries)=>{
  for(const en of entries){
    if(en.isIntersecting){
      en.target.style.transform = 'translateY(0)'
      en.target.style.opacity = '1'
      io.unobserve(en.target)
    }
  }
},{threshold:.12})
animEls.forEach(el=>{
  el.style.transform='translateY(10px)'
  el.style.opacity='0'
  el.style.transition='transform .35s ease, opacity .35s ease'
  io.observe(el)
})

const menuBtn = document.querySelector('[data-menu-btn]')
const navpanel = document.querySelector('[data-navpanel]')
function closeMenu(){
  if(!menuBtn || !navpanel) return
  navpanel.classList.remove('open')
  menuBtn.setAttribute('aria-expanded','false')
}
function toggleMenu(){
  if(!menuBtn || !navpanel) return
  const open = navpanel.classList.toggle('open')
  menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false')
}
if(menuBtn && navpanel){
  menuBtn.addEventListener('click', (e)=>{
    e.preventDefault()
    toggleMenu()
  })
  document.addEventListener('click', (e)=>{
    if(!navpanel.classList.contains('open')) return
    if(e.target.closest('[data-navpanel]') || e.target.closest('[data-menu-btn]')) return
    closeMenu()
  })
  window.addEventListener('resize', ()=>{
    if(window.innerWidth > 680) closeMenu()
  })
}
