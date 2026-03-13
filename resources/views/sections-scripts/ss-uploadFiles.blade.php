<script>
    const allowedExtensions = [
        'jpeg', 'jpg', 'png', 'gif', 'bmp', 'tiff', 'tif', 'heic', 'heif', 'webp', 'psd', 
        'raw', 'cr2', 'nef', 'arw', 'dng', 'orf', 'srf', 'svg', 'eps', 'ai', 'ico', 
        'icns', 'pdf', 'tga', 'xcf', 'dds', 'svgz', 'exr', 'hdr'
    ];
    let inputFile =  document.querySelectorAll('.inputFile');
    let btnUploadFile = document.querySelectorAll('.btnUploadFile');
    let pourPDF =  document.getElementById('pourPDF');
    let pourImage = document.getElementById('pourImage');
    let indexFiles = [0] ;
    let valueFiles = ['legrand'] ;
    let pdfDoc = null ;
    let pageNum = 1 ;
    let pageNumPending = null ;
    let recurIndice  = 0 ;
    let recurIndice1  = 0 ;
    let verif =  -1 ;
    let extension = '';
    let voirPP = -1 ;
    let voirRP = -1 ;

    let cercle_1R = document.querySelectorAll('.cercle_1R');
    let cercle_1V = document.querySelectorAll('.cercle_1V');
    function isAllowedExtension(extension) {
        return allowedExtensions.includes(extension.toLowerCase());
    }
    btnUploadFile.forEach((element,index) => {
        element.addEventListener('click',function(){
            inputFile[index].click();
        })
        inputFile[index].addEventListener('change',function(e){
            
            var file = e.target.files[0];
            extension = getFileExtension(file.name);
            var reader = new FileReader();
            if(isAllowedExtension(extension)){
                reader.onload = function(e) {
                    indexFiles[0] = index; // Définit la source de l'image sur le résultat du FileReader
                    valueFiles[0] = e.target.result ;

                    recurIndice  = index ;
                    verif = 0 ;
                    console.log(recurIndice)
                    for( let i = 0 ; i < cercle_1R.length ; i++ ){
                        if( i == index ){
                            cercle_1V[i].hidden = false;
                            cercle_1R[i].hidden = true;
                            recurIndice  = i ;
                        }else{
                            cercle_1V[i].hidden = true;
                            cercle_1R[i].hidden = false;
                        }
                    }
                    
                };
                reader.readAsDataURL(file);
                recurIndice1  = index ;
            }
            else if(extension == 'pdf' ){
                reader.onload = function() {
                    var typedarray = new Uint8Array(this.result);
                    indexFiles[0] = index ;
                    valueFiles[0] = typedarray ;
                    verif = 0 ;
                    for( let i = 0 ; i < cercle_1R.length ; i++ ){
                        if( i == index ){
                            cercle_1V[i].hidden = false;
                            cercle_1R[i].hidden = true;
                            recurIndice  = i ;
                        }else{
                            cercle_1V[i].hidden = true;
                            cercle_1R[i].hidden = false;
                        }
                    }
                    
                    console.log(indexFiles)
                    console.log(valueFiles)
                    console.log(recurIndice)
                    };
                    recurIndice1  = index ;
                    reader.readAsArrayBuffer(file);
            }else{
                messageFichier()
            }
            
        })

    });
    function getFileExtension(filename) {
    let dotIndex = filename.lastIndexOf('.');
    if (dotIndex === -1 || dotIndex === 0) {
        return ''; // Pas d'extension ou le point est en première position
    }
    return filename.substring(dotIndex + 1);
    }

    let btnYeux = document.querySelectorAll('.btnYeux');
    btnYeux.forEach((element,index) => {
        element.addEventListener('click',function(){
        if(extension != 'pdf'){
            pourImage.style.backgroundImage = "url('"+valueFiles[0]+"')"
            if(valueFiles[0] == 'legrand' ){
                document.getElementById('voirPDF').style.visibility = "hidden";
                document.getElementById('voirPDF').style.opacity = "0";
            }else if( recurIndice == index ){
                document.getElementById('b2').style.display = "block";
                document.getElementById('b1').style.display = "none";
    ;   
                pourPDF.style.visibility ='hidden';
                pourImage.style.visibility ='visible';
            }
        }else{
            
            valeur = valueFiles[0] ;

            pdfDoc = null;
            pageNumPending = null ;
            
            pdf(valeur);
            if(valueFiles[0] == 'legrand' ){
                document.getElementById('voirPDF').style.visibility = "hidden";
                document.getElementById('voirPDF').style.opacity = "0";
            }else if( recurIndice == index ){
                document.getElementById('b2').style.display = "block";
                document.getElementById('b1').style.display = "none"; 
                pourPDF.style.visibility ='visible'
                pourImage.style.visibility ='hidden'
            }
            console.log(indexFiles)
            console.log(valueFiles)
            console.log(recurIndice)
        }    
        
            

        })

    });

    let annulerIdent = document.querySelector('.annulerIdent');
    annulerIdent.addEventListener('click',function(e){
    e.stopImmediatePropagation()

        cercle_1V[recurIndice1].hidden = true;
        cercle_1R[recurIndice1].hidden = false;
        indexFiles[0] = 0 ;
        valueFiles[0] = 'legrand' ;
        verif = -1 ;
        document.getElementById('b1').style.display = "block";
        document.getElementById('b2').style.display = "none"; 
        pourImage.style.visibility ='hidden'
        pourPDF.style.visibility ='hidden'
    
    });

    function pdf(fichier){
        
        
        pageRendering = false ;
        let scale = 0 ;
        let largeurEcran = window.innerWidth
        if(largeurEcran <= 1080 && largeurEcran > 925 ){
            scale = 0.7 ;
        }else if(largeurEcran <= 925 && largeurEcran > 625){
            scale = 0.6 ;
        }else if(largeurEcran <= 625 && largeurEcran > 480){
            scale = 0.5 ;
        }else if(largeurEcran <= 480){
            scale = 0.5 ;
        }else{
            scale = 0.8 ;
        }
        
        canvas1 = document.getElementById('pdf_canvas');
        ctx = canvas1.getContext('2d');

        function renderPage(num){
            pageRendering = true ;
            pdfDoc.getPage(num).then((page) =>{
                var viewport = page.getViewport({scale:scale});
                canvas1.height = 500  ;
                canvas1.width = viewport.width ;

                var renderContext = {
                    canvasContext : ctx ,
                    viewport : viewport
                }
                var renderTask  = page.render(renderContext)
                renderTask.promise.then(()=>{
                    pageRendering = false ;
                    if(pageNumPending !== null){
                        renderPage(pageNumPending)
                        pageNumPending = null
                    }
                })
            } )
            document.getElementById('page_num').textContent = num ;
        }

        function queuRenderPage(num){
            if(pageRendering){
                pageNumPending = num ;
            }else{
                renderPage(num);
            }
        }

        function onPrevPage(e){
            e.stopImmediatePropagation()
            if(pageNum <= 1){
                return
            }
            pageNum--;
            queuRenderPage(pageNum)
        }
        document.getElementById('prev').addEventListener('click',onPrevPage);

        function onNextPage(e){
            e.stopImmediatePropagation()
            if(pageNum >= pdfDoc.numPages){
                return ;
            }
            pageNum += 1 ;
            queuRenderPage(pageNum);
            
        }
        document.getElementById('next').addEventListener('click',onNextPage);
        pdfjsLib.getDocument(fichier).promise.then((doc) => {
            pdfDoc = doc ;
            document.getElementById('page_count').textContent = doc.numPages ;
            renderPage(pageNum)
        })


    }


    function fermerVoirPDF(){
    pageNum = 1 ;
    document.getElementById('page_num').textContent = 1 ;
    document.getElementById('b1').style.display = "block";
    document.getElementById('b2').style.display = "none"; 
    pourImage.style.visibility ='hidden'
    pourPDF.style.visibility ='hidden'
    }

    function messageFichier(){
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
        title: "Veuillez sélectionner un fichier PDF ou une Image "
        });
    }
</script>