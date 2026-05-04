function verifierForm() {
    let nom = document.querySelector('input[name="nom"]').value;
    let prenom = document.querySelector('input[name="prenom"]').value;

    if(nom === "" || prenom === "") {
        alert("Remplis tous les champs !");
        return false;
    }
    return true;
}