let isExpanded = false;

function toggleBlock() {
    const fileList = document.getElementById('file-list');

    if (isExpanded) {
        fileList.style.maxHeight = '0';
    } else {
        fileList.style.maxHeight = fileList.scrollHeight + 'px';  // Fichiers
    }

    isExpanded = !isExpanded;
}

let isExpanded1 = false;
function toggleBlock1() {
    const fileList1 = document.getElementById('file-list1');

    if (isExpanded1) {
        fileList1.style.maxHeight = '0';
    } else {
        fileList1.style.maxHeight = fileList1.scrollHeight + 'px';  // Conditions d'utilisation
    }

    isExpanded1 = !isExpanded1;
}

let isExpanded2 = false;

function toggleBlock2() {
    const fileList2 = document.getElementById('file-list2');

    if (isExpanded2) {
        fileList2.style.maxHeight = '0';
    } else {
        fileList2.style.maxHeight = fileList2.scrollHeight + 'px';  // Prendre une photo passport
    }

    isExpanded2 = !isExpanded2;
}

