$.ajaxSetup({
    headers :{
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
let voirRecherche = document.getElementById('voirRecherche');
function  recherche() { 
  
      let temp = "";
      let nom = document.getElementById('rechercheNom').value;
      $.ajax({
        type: "GET",
        url: "/recherche",
        data: {nom:nom},
        dataType: "json",
        success: function (datas) {
            $.each(datas, function (index, value) {
                temp +=`<p class='ligne'>
                        ${value.nom} ${value.postnom} ${value.prenom} @${value.pseudo}
                        <input type="text" value=${value.nom} class = 'nom' hidden>
                        <input type="text" value=${value.postnom} class = 'postnom' hidden>
                        <input type="text" value=${value.prenom} class = 'prenom' hidden>
                        <input type="text" value=${value.pseudo} class = 'pseudo' hidden>
                      </p>`;
            });
            if(temp == "" || nom == ""){
                voirRecherche.style.visibility = "hidden";
                voirRecherche.style.opacity = "0";
                voirRecherche.innerHTML = "<p class='ligne'></p>" ;
                
            }else{
                voirRecherche.innerHTML = temp ;
            }
            
            temp =""
            let ligne = document.querySelectorAll(".ligne");
            ligne.forEach(element => {
                element.addEventListener('click',function(){
                    let nom = element.querySelector('.nom').value ;
                    let postnom = element.querySelector('.postnom').value ;
                    let prenom = element.querySelector('.prenom').value ;
                    let pseudo = element.querySelector('.pseudo').value ;
                    document.getElementById('nom').value = nom ;
                    document.getElementById('postnom').value = postnom ;
                    document.getElementById('prenom').value = prenom ;
                    document.getElementById('pseudo').value = pseudo ;


                    document.getElementById('rechercheNom').value = "" ;
                    voirRecherche.style.visibility = "hidden";
                    voirRecherche.style.opacity = "0";
                    voirRecherche.innerHTML = "<p class='ligne'></p>" ;

                })
                
            });
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.table(jqXHR)
        }
      });
}

function  recherche1() { 
  
    let temp = "";
    let pseudo = document.getElementById('recherchePseudo').value;
    voirRecherche.style.visibility = "visible";
    voirRecherche.style.opacity = "1";
    $.ajax({
      type: "GET",
      url: "/recherche1",
      data: {pseudo:pseudo},
      dataType: "json",
      success: function (datas) {
          $.each(datas, function (index, value) {
              temp +=`<p class='ligne'>
                        ${value.nom} ${value.postnom} ${value.prenom} @${value.pseudo}
                        <input type="text" value=${value.nom} class = 'nom' hidden>
                        <input type="text" value=${value.postnom} class = 'postnom' hidden>
                        <input type="text" value=${value.prenom} class = 'prenom' hidden>
                        <input type="text" value=${value.pseudo} class = 'pseudo' hidden>
                      </p>`;
          });
          if(temp == "" || pseudo == ""){
              voirRecherche.style.visibility = "hidden";
              voirRecherche.style.opacity = "0";
              voirRecherche.innerHTML = "<p class='ligne'></p>" ;
          
          }else{
              voirRecherche.innerHTML = temp ;
          }
          
          temp =""

          let ligne = document.querySelectorAll(".ligne");
            ligne.forEach(element => {
                element.addEventListener('click',function(){
                    let nom = element.querySelector('.nom').value ;
                    let postnom = element.querySelector('.postnom').value ;
                    let prenom = element.querySelector('.prenom').value ;
                    let pseudo = element.querySelector('.pseudo').value ;
                    document.getElementById('nom').value = nom ;
                    document.getElementById('postnom').value = postnom ;
                    document.getElementById('prenom').value = prenom ;
                    document.getElementById('pseudo').value = pseudo ;


                    document.getElementById('recherchePseudo').value = "" ;
                    voirRecherche.style.visibility = "hidden";
                    voirRecherche.style.opacity = "0";
                    voirRecherche.innerHTML = "<p class='ligne'></p>" ;

                })
                
            });
      },
      error: function (jqXHR, textStatus, errorThrown) {
          console.table(jqXHR)
      }
    });
}

function valider(){
   let nom =  document.getElementById('nom').value  ;
   let postnom =  document.getElementById('postnom').value  ;
   let prenom =  document.getElementById('prenom').value  ;
   let pseudo =  document.getElementById('pseudo').value  ;
   let metier =  document.getElementById('metier').value  ;
   let coorporation =  document.getElementById('coorporation').value  ;
   let temp = "";
   if(nom == ""){
       messageInfo("nom")
   }else if(postnom ==""){
       messageInfo("postnom")
   }else if(prenom ==""){
       messageInfo("prenom")
   }else{
      if(nom.length < 3 ){
        messageInfo1("nom")
      }else if(postnom.length < 3){
        messageInfo1("postnom")
      }else if(prenom.length < 3){
        messageInfo1("prenom")
      }else{
        $.ajax({
            type: "GET",
            url: "/valider",
            data: {nom:nom,postnom:postnom,prenom:prenom,pseudo:pseudo,metier:metier,coorporation:coorporation},
            dataType: "json",
            success: function (datas) {
                $.each(datas, function (index, value) {
                     temp = value.valeur ;
                });

                if(temp == 1){
                    messageReussis();
                    document.getElementById('nom').value = "" ;
                    document.getElementById('postnom').value = "" ;
                    document.getElementById('prenom').value = "" ;
                    document.getElementById('pseudo').value = "" ;
                }
   
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.table(jqXHR)
            }
          });
      }
   }
}

function messageInfo(mot){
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
       icon: "info",
       title: "veillez remplir le "+mot+" svp"
       });
}

function messageInfo1(mot){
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
       icon: "info",
       title: "veillez saisir au moins 3 caractères pour le "+mot+" svp"
       });
}

function messageReussis(){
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
       icon: "success",
       title: "Enregistrement reussi avec succès"
       });
}

function dev(){
    
}