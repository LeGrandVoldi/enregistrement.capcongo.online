
<script>
    // let checkboxs = document.querySelectorAll('.checkboxs');

    // checkboxs.forEach((element,index) => {
    //     element.addEventListener('click',function(){
    //         if(element.checked == true){
    //             alert(index)
    //         }
    //     })
        
    // });
    const imgExtensions = [
        'jpeg', 'jpg', 'png', 'gif', 'bmp', 'tiff', 'tif', 'heic', 'heif', 'webp', 'psd', 
        'raw', 'cr2', 'nef', 'arw', 'dng', 'orf', 'srf', 'svg', 'eps', 'ai', 'ico', 
        'icns','tga', 'xcf', 'dds', 'svgz', 'exr', 'hdr'
    ];
    const documentExtensions = [
        'doc',
        'docx',
        'pdf',
        'txt',
        'rtf',
        'odt',
        'xls',
        'xlsx',
        'ppt',
        'pptx',
        'html',
        'xml',
        'tex',
        'csv',
        'epub',
        'md'
    ];
    const videoExtensions = [
        'mp4',
        'avi',
        'mov',
        'mkv',
        'wmv',
        'flv',
        'webm',
        'mpeg',
        'mpg',
        '3gp',
        'mts',
        'm4v',
        'f4v',
        'ogg'
    ];
    function imgAllowedExtension(extension) {
        return imgExtensions.includes(extension.toLowerCase());
    }
    function documentAllowedExtension(extension) {
        return documentExtensions.includes(extension.toLowerCase());
    }
    function videoAllowedExtension(extension) {
        return videoExtensions.includes(extension.toLowerCase());
    }
    function importIMGs(id,extensionTout,bc){
        document.getElementById(id).click();

        document.getElementById(id).addEventListener('change',function(e){
            var file = e.target.files[0];
            let extensionAll = getFileExtension(file.name);
            if(extensionTout != 'img' || imgAllowedExtension(extensionAll) == false )
            {
                messageFichierIMG();
                document.getElementById(id).value="";
                document.getElementById(bc).style.backgroundColor="white"
                document.getElementById(bc).style.color="black"
            }else{
                importationReussis()
                document.getElementById(bc).style.backgroundColor="#2e4053"
                document.getElementById(bc).style.color="white"
            }
        })
    }
    function importDOCs(id,extensionTout,bc){
        document.getElementById(id).click();

        document.getElementById(id).addEventListener('change',function(e){
        var file = e.target.files[0];
        let extensionAll = getFileExtension(file.name);
        if(extensionTout != 'doc' || documentAllowedExtension(extensionAll) == false )
        {
            messageFichierDocuments();
            document.getElementById(id).value="";
            document.getElementById(bc).style.backgroundColor="white"
            document.getElementById(bc).style.color="black"
        }else{
            importationReussis()
            document.getElementById(bc).style.backgroundColor="#2e4053"
            document.getElementById(bc).style.color="white"
        }
        })
    }
    function importVIDEOs(id,extensionTout,bc){
        document.getElementById(id).click();

        document.getElementById(id).addEventListener('change',function(e){
        var file = e.target.files[0];
        let extensionAll = getFileExtension(file.name);
        if(extensionTout != 'video' || videoAllowedExtension(extensionAll) == false )
        {
            messageFichierVideos();
            document.getElementById(id).value="";
            document.getElementById(bc).style.backgroundColor="white"
            document.getElementById(bc).style.color="black"
        }else{
            importationReussis()
            document.getElementById(bc).style.backgroundColor="#2e4053"
            document.getElementById(bc).style.color="white"
        }
        })
    }
    function deletes(id,bc){
        document.getElementById(id).value="";
        annulerFiles();
        document.getElementById(bc).style.backgroundColor="white"
        document.getElementById(bc).style.color="black"
    }

    function messageFichierIMG(){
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
        title: "Veuillez sélectionner une Image "
        });
    }
    function messageFichierDocuments(){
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
        title: "Veuillez sélectionner un document "
        });
    }
    function messageFichierVideos(){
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
        title: "Veuillez sélectionner une vidéo "
        });
    }
    function importationReussis(){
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
        title: "Importation Reussie avec succès"
        });
    }  
    function annulerFiles(){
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
        title: "Annulation Reussie avec succès"
        });
        
    }  
</script>