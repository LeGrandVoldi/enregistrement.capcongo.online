/**
    * @description      :
    * @author           : Lenovo
    * @group            :
    * @created          : 21/10/2024 - 14:08:10
    *
    * MODIFICATION LOG
    * - Version         : 1.0.0
    * - Date            : 21/10/2024
    * - Author          : Lenovo
    * - Modification    :
**/

let body = document.getElementById('body');
let bloc_identites = document.getElementById('bloc_identites');
let bloc_condition = document.getElementById('bloc_condition');
let bloc_photo = document.getElementById('bloc_photo');
let bloc_art = document.getElementById('bloc_art');
let bloc_artV = document.getElementById('bloc_artV');
let montrerArt = -1 ;

document.getElementById('bd').addEventListener('click',function(){
    bloc_artV.style.visibility = "visible"
    bloc_artV.style.opacity = "1";
    body.style.overflowY = "hidden";
    window.scrollTo({
        top: 0,
        behavior: 'smooth' // Pour un défilement en douceur
    });
})

document.getElementById('voirArt').addEventListener('click',function(){
    montrerArt  = 1 ;
    if(exampleCheck1.checked == false){
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: false,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
            });
            Toast.fire({
            icon: "info",
            title: "Veuillez accepter les conditions d'utilisation."
            });
            bloc_condition.style.visibility = "visible"
            bloc_condition.style.opacity = "1";
            body.style.overflowY = "hidden";
            window.scrollTo({
                top: 0,
                behavior: 'smooth' // Pour un défilement en douceur
            });
     }else{
        bloc_art.style.visibility = "visible"
        bloc_art.style.opacity = "1";
        body.style.overflowY = "hidden";
        window.scrollTo({
            top: 0,
            behavior: 'smooth' // Pour un défilement en douceur
        });
     }


})


document.getElementById('afficherFiles').addEventListener('click',function(){
    bloc_identites.style.visibility = "visible"
    bloc_identites.style.opacity = "1";
    body.style.overflowY = "hidden";
    window.scrollTo({
        top: 0,
        behavior: 'smooth' // Pour un défilement en douceur
    });
})
document.querySelector('.afficherFiles').addEventListener('click',function(){
    bloc_identites.style.visibility = "visible"
    bloc_identites.style.opacity = "1";
    body.style.overflowY = "hidden";
    window.scrollTo({
        top: 0,
        behavior: 'smooth' // Pour un défilement en douceur
    });
})

document.querySelector('.afficherFilesCond').addEventListener('click',function(){
    bloc_condition.style.visibility = "visible"
    bloc_condition.style.opacity = "1";
    body.style.overflowY = "hidden";
    window.scrollTo({
        top: 0,
        behavior: 'smooth' // Pour un défilement en douceur
    });
})

function fermerFiles(){
    bloc_identites.style.visibility = "hidden"
    bloc_identites.style.opacity = "0";
    body.style.overflowY = "visible";
}
function fermerFilesCond(){
    bloc_condition.style.visibility = "hidden"
    bloc_condition.style.opacity = "0";
    body.style.overflowY = "visible";
}
function fermerFilesPP(){
    bloc_photo.style.visibility = "hidden"
    bloc_photo.style.opacity = "0";
    body.style.overflowY = "visible";
}
function fermerArt(){
    bloc_condition.style.visibility = "hidden"
    bloc_condition.style.opacity = "0";

    bloc_art.style.visibility = "hidden"
    bloc_art.style.opacity = "0";
    body.style.overflowY = "visible";
}
function fermerArtV(){
    bloc_condition.style.visibility = "hidden"
    bloc_condition.style.opacity = "0";

    bloc_artV.style.visibility = "hidden"
    bloc_artV.style.opacity = "0";
    body.style.overflowY = "visible";
}
function clickAC(){

    if(montrerArt == 1 && exampleCheck1.checked == true ){
        bloc_condition.style.visibility = "hidden"
        bloc_condition.style.opacity = "0";

        bloc_art.style.visibility = "visible"
        bloc_art.style.opacity = "1";
        body.style.overflowY = "hidden";
        montrerArt = -1 ;
    }else if(exampleCheck1.checked == false){
        montrerArt = 1 ;
    }
}
