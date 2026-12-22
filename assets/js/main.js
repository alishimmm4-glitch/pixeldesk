const $=s=>document.querySelector(s);
$('#menu').onclick=()=>$('nav').classList.toggle('open');
// 3D tilt on hover
document.querySelectorAll('.tilt').forEach(c=>{
  c.onmousemove=e=>{const r=c.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;
    c.style.transform=`perspective(700px) rotateY(${x*12}deg) rotateX(${-y*12}deg) translateY(-6px)`;};
  c.onmouseleave=()=>c.style.transform='';
});
const sv=$('#service');
if(sv){const show=()=>$('#price').textContent='Starting price: Rs '+Number(sv.selectedOptions[0]?.dataset.price||0).toLocaleString();sv.onchange=show;show();}
const d=$('#details');
if(d){const count=()=>$('#count').textContent=d.value.length+' / 2000 characters';d.oninput=count;count();}
document.querySelectorAll('.confirm').forEach(f=>f.onsubmit=e=>{if(e.submitter?.value==='delete'&&!confirm('Delete this project?'))e.preventDefault();});
// fade cards in while scrolling
if('IntersectionObserver' in window){
  const io=new IntersectionObserver(list=>list.forEach(x=>{if(x.isIntersecting){x.target.style.opacity=1;io.unobserve(x.target);}}));
  document.querySelectorAll('.card.tilt').forEach(c=>{c.style.opacity=0;io.observe(c);});
}
