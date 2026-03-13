let formulaire =  document.querySelectorAll('.formulaire');
let type = document.querySelectorAll('.type');


let exampleCheck1 = document.getElementById('exampleCheck1');



let btn_envois = document.querySelectorAll('.btn_envois');
let btn_submit = document.getElementById('main1');
let pourCliquer = 0 ;
let pourCliquer1 = 0 ;
let pourCliquer2 = 0 ;
let pourCliquerRP = 0 ;
let trueCond = true ;

btn_submit.addEventListener('submit',function(e){
    
    
    if(recurIndice1 == 0){
        for(let i = 0 ; i < type.length ; i++){
            type[i].value = "Carte_electeur"
        }
        
    }else if(recurIndice1 == 1){
        for(let i = 0 ; i < type.length ; i++){
            type[i].value = "Passport"
        }
    }else if(recurIndice1 == 2){
        for(let i = 0 ; i < type.length ; i++){
            type[i].value = "Certificat"
        }
    }
    else if(recurIndice1 == 3){
        for(let i = 0 ; i < type.length ; i++){
            type[i].value = "Carte_de_naissance"
        }
    }else if(recurIndice1 == 4){
        for(let i = 0 ; i < type.length ; i++){
            type[i].value = "Attestation"
        }
    }
    else if(recurIndice1== 5){
        for(let i = 0 ; i < type.length ; i++){
            type[i].value = "Premis_conduire"
        }
    }
    else if(recurIndice1== 6){
        for(let i = 0 ; i < type.length ; i++){
            type[i].value = "Casier_judiciaire"
        }
    }


    if(exampleCheck1.checked == false){
        e.preventDefault(); 
        trueCond = false ;
        if(pourCliquer == 0){
            document.getElementById('acceptCond').style.border = "1px solid #ffbcae"
            document.getElementById('clickCond').style.border = "1px solid #ffbcae"
            document.getElementById('clickCond').click();
            var div = document.getElementById("contenaire_condition");
            div.scrollTop = div.scrollHeight;
            
            setTimeout(() => {
                document.getElementById('clickCond').style.border = "0px solid white"
                document.getElementById('acceptCond').style.border = "0px solid white"
            }, 1000);
            pourCliquer =  1 ;
        }else{
            document.getElementById('clickCond').style.border = "1px solid #ffbcae"
            document.getElementById('acceptCond').style.border = "1px solid #ffbcae"
            setTimeout(() => {
                document.getElementById('clickCond').style.border = "0px solid white"
                document.getElementById('acceptCond').style.border = "0px solid white"
            }, 1000);
        }
        
        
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

     }
     else if( verif == -1){
        e.preventDefault(); 
            if(pourCliquer1 == 0){
                document.getElementById('clickFiles').style.border = "1px solid #ffbcae"
                setTimeout(() => {
                    document.getElementById('clickFiles').style.border = "0px solid white"
                }, 1000);
                document.getElementById('clickFiles').click();
                pourCliquer1 =  1 ;
            }else{
                document.getElementById('clickFiles').style.border = "1px solid #ffbcae"
                setTimeout(() => {
                    document.getElementById('clickFiles').style.border = "0px solid white"
                }, 1000);
            }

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
                title: "Veuillez importer un fichier."
                });
     }
     else if( voirPP == -1){
        e.preventDefault(); 
        if(pourCliquer2 == 0){
            document.getElementById('clickPhoto').style.border = "1px solid #ffbcae"
                setTimeout(() => {
                    document.getElementById('clickPhoto').style.border = "0px solid white"
                }, 1000);
            document.getElementById('clickPhoto').click();
            pourCliquer2 =  1 ;
        }else{

        }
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
            title: "Veuillez prendre une photo passeport."
            });
         }
         else if( document.getElementById('photoRP').files.length == 0){
                e.preventDefault(); 
                document.getElementById('clickMonProfil').style.border = "1px solid #ffbcae"
                    setTimeout(() => {
                        document.getElementById('clickMonProfil').style.border = "0px solid white"
                    }, 1000);
                document.getElementById('clickMonProfil').click();
             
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
                title: "Veuillez remplis votre profil."
                });
             }
     else if(document.getElementById('nom').value == '' || document.getElementById('postnom').value == '' || document.getElementById('prenom').value == '' || document.getElementById('pseudo').value == '' || document.getElementById('adresse').value == '' || document.getElementById('message').value == '' || document.getElementById('date').value == '' || document.getElementById('email').value == '' ){
        e.preventDefault(); 
          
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
                title: "Veuillez remplir tous les champs."
                });
            
             
        }else{
            
        
        
     }
    

    
})



function messageTitre(){
    // Message info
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
       icon: "error",
       title: "Nom de fichier déjà existant."
       });
}


// formulaire.forEach(element => {
//     element.addEventListener("submit",function(e) {
//         nomA[indexFiles[0]].value = document.getElementById('nom').value
//         postnomA[indexFiles[0]].value = document.getElementById('postnom').value
//         prenomA[indexFiles[0]].value = document.getElementById('prenom').value
//         pseudoA[indexFiles[0]].value = document.getElementById('pseudo').value
//         metierA[indexFiles[0]].value = document.getElementById('metier').value
//         coorporationA[indexFiles[0]].value = document.getElementById('coorporation').value
//         dateA[indexFiles[0]].value = document.getElementById('date').value
//         emailA[indexFiles[0]].value = document.getElementById('email').value
//         nationaliteA[indexFiles[0]].value = "congolais"
//         genreA[indexFiles[0]].value = document.getElementById('genre').value
//         phoneA[indexFiles[0]].value = document.getElementById('phone').value
//         enfantA[indexFiles[0]].value = document.getElementById('enfant').value
//         messageA[indexFiles[0]].value = document.getElementById('message').value
//         adresseA[indexFiles[0]].value =document.getElementById('adresse').value
//         pp[indexFiles[0]].value =document.getElementById('photo-data').value
//         lienRPA[indexFiles[0]].value =document.getElementById('lienRP').value

      
 
//   })
// });
    
