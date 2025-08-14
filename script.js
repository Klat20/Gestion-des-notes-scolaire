function fillFormFields(matricule, codemat, note) {
    document.getElementById('matricule').value = matricule;
    document.getElementById('codemat').value = codemat;
    document.getElementById('note').value = note;
}

function fillFormFieldsEtudiant(numEtudiant, nomEtudiant, telephone,sexe,niveau,filliere,année) {
    document.getElementById('matricule').value = numEtudiant;
    document.getElementById('nom').value = nomEtudiant;
    document.getElementById('telephone').value = telephone;
    document.getElementById('genre').value = sexe;
    document.getElementById('fillière').value = niveau;
    document.getElementById('niveau').value = filliere;
    document.getElementById('annee').value = année;
}
function fillFormFieldsMatiere(codemat, nomMatiere, coefficient) {
    document.getElementById('codemat').value = codemat;
    document.getElementById('libelle').value = nomMatiere;
    document.getElementById('coefficient').value = coefficient;
}