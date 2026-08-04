const hero=document.getElementById("heroBottle");

document.addEventListener("mousemove",(e)=>{

const x=(e.clientX-window.innerWidth/2)/45;

const y=(e.clientY-window.innerHeight/2)/45;

hero.style.translate=`${x}px ${y}px`;

});
