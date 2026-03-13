let verificationEmail = true ; 
let verificationPW = true ; 


let btn_submit = document.getElementById('btn_submit');
btn_submit.addEventListener('click',function(e){
    e.preventDefault(); 
    let email = document.getElementById('email').value;
    let motacces = document.getElementById('motacces').value;  

    if(email == "" || motacces == "" ){
        messageInfo();
    }else{

        $.ajax({
            type: "GET",
            url: "/verifierEmail",
            data: {email:email,password:motacces},
            dataType: "json",
            success: function (datas) {
                $.each(datas, function (indexInArray, valueOfElement) {
                      if(valueOfElement.valeur == 1){
                        verificationEmail = true ;
                        verificationPW = true ;
                      }else{
                        verificationEmail = false ;
                        verificationPW = false ;
                      }
                });

                if(verificationEmail == true && verificationPW == true ){
                    document.getElementById('myForm').submit();
                }else{
                    
                    messageEmailUtiliser();
                    setTimeout(() => {
                        document.getElementById('email').style.borderColor="#FC0D0D";
                      }, 250);
                      document.getElementById('email').style.borderColor="#ECF0F1";
                }
               
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.table(jqXHR)
            }
        });

        
    }
    
    
})
function messageInfo(){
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
        title: "Veuiller remplir tout les champs"
        });
}
function messageEmailUtiliser(){
      // Message error code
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
        title: "E-mail ou mot de passe incorrecte"
        });
}