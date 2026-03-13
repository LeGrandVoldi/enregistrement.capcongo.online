let isExpanded3 = false;

function toggleBlock3() {
    const fileList3 = document.getElementById('file-list3');

    if (isExpanded3) {
        fileList3.style.maxHeight = '0';
    } else {
        fileList3.style.maxHeight = fileList3.scrollHeight + 'px';  // Fichiers
    }

    isExpanded3 = !isExpanded3;
}

let isExpanded4 = false;
function toggleBlock4() {
    const fileList4 = document.getElementById('file-list4');

    if (isExpanded4) {
        fileList4.style.maxHeight = '0';
    } else {
        fileList4.style.maxHeight = fileList4.scrollHeight + 'px';  // Conditions d'utilisation
    }

    isExpanded4 = !isExpanded4;
}

let isExpandedCC = false;
function toggleBlockCC() {
    const fileListCC = document.getElementById('file-listCC');

    if (isExpandedCC) {
        fileListCC.style.maxHeight = '0';
    } else {
        fileListCC.style.maxHeight = fileListCC.scrollHeight + 'px';  // Conditions d'utilisation
    }

    isExpandedCC = !isExpandedCC;
}

let isExpandedRP = false;
function toggleBlockRP() {
    const fileListRP = document.getElementById('file-listRP');

    if (isExpandedRP) {
        fileListRP.style.maxHeight = '0';
    } else {
        fileListRP.style.maxHeight = fileListRP.scrollHeight + 'px';  // Conditions d'utilisation
    }

    isExpandedRP = !isExpandedRP ;
}