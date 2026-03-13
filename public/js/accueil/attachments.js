let isExpandedAttachments = false;

function toggleBlockAttachments(id) {
    const fileList = document.getElementById(id);

    if (isExpandedAttachments) {
        fileList.style.maxHeight = '0';
    } else {
        fileList.style.maxHeight = fileList.scrollHeight + 'px';  // Fichiers
    }

    isExpandedAttachments = !isExpandedAttachments;
}