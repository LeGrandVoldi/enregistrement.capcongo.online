<script>                   
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const ctx3 = canvas.getContext('2d');
    const photoPreview = document.getElementById('photo-preview');
    const photoDataInput = document.getElementById('photo-data');
    const targetWidth = 300;
    const targetHeight = 400;
    // Accéder à la caméra frontale
    navigator.mediaDevices.getUserMedia({
    video: {
        facingMode: 'user', // Utiliser la caméra frontale
        width: targetWidth,
        height: targetHeight
    }
    }).then(stream => {
    video.srcObject = stream;
    }).catch(error => {
    console.error("Erreur d'accès à la caméra : ", error);
    document.getElementById('message').innerText = "Impossible d'accéder à la caméra.";
    document.getElementById('message').style.color = "red";
    });

    function takePhoto() {
    voirPP = 0 ;
    // Capturer l'image du flux vidéo
    canvas.width = targetWidth;
    canvas.height = targetHeight;
    ctx3.drawImage(video, 0, 0, targetWidth, targetHeight);

    // Générer l'image capturée en base64
    const dataURL = canvas.toDataURL('image/png');

    // Afficher l'image capturée dans la prévisualisation
    const img = document.createElement('img');
    img.src = dataURL;
    photoPreview.innerHTML = ''; // Supprimer tout contenu précédent
    photoPreview.appendChild(img);

    // Remplir le champ caché avec l'image en base64
    document.getElementById('photo-data').value = dataURL;
    console.log(document.getElementById('photo-data').value)
    // Message de confirmation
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
        title: "Capture d'image reussie "
        });
    }
</script>