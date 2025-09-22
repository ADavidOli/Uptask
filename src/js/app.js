const mobileMenuBtn = document.querySelector('#mobile-menu');
const cerraMenuBtn = document.querySelector('#cerrar-menu');
const sidebar = document.querySelector('.sidebar');

if(cerraMenuBtn){
    cerraMenuBtn.addEventListener('click', function(){
        sidebar.classList.add('ocultar');
        setTimeout(() => {
            sidebar.classList.remove('mostrar');
            sidebar.classList.remove('ocultar');
        }, 1000);

    });
}


if(mobileMenuBtn){
    mobileMenuBtn.addEventListener('click',function(){
        sidebar.classList.add('mostrar');
    });
}

//elimina la clase de mostrar el tamaño mayores.
const anchoPantalla = document.body.clientWidth;

window.addEventListener('resize',function(){
    if(anchoPantalla >= 768){
        sidebar.classList.remove('mostrar');
        
    }
});