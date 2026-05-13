
function openModal(){
    document.getElementById("modal-title").innerText = "Nouvel Enfant";
    document.getElementById("id_enfant").value = "";
    document.getElementById("btn-submit").innerText = "Enregistrer";
    
    document.getElementById("modal").style.display = "flex";
}

function openEditModal(button){
    document.getElementById("modal-title").innerText = "Modifier la fiche de l'enfant";
    document.getElementById("btn-submit").innerText = "Mettre à jour";

    // Extraction et injection des données vers le formulaire HTML
    document.getElementById("id_enfant").value = button.getAttribute("data-id");
    document.getElementById("nom").value = button.getAttribute("data-nom");
    document.getElementById("dateNaissance").value = button.getAttribute("data-date_naissance");
    document.getElementById("parent").value = button.getAttribute("data-nom_parent");
    document.getElementById("numero").value = button.getAttribute("data-contact_campeur");
    document.getElementById("classe").value = button.getAttribute("data-classe");
    document.getElementById("allergie").value = button.getAttribute("data-allergies");
    document.getElementById("maladie").value = button.getAttribute("data-nom_maladie");
    
    // Positionnement des listes déroulantes
    document.getElementById("sport").value = button.getAttribute("data-camp_iszap");
    document.getElementById("sexe").value = button.getAttribute("data-sexe");
    document.getElementById("participation").value = button.getAttribute("data-nbr_camp");
    document.getElementById("paroisse").value = button.getAttribute("data-paroisse");
    document.getElementById("Atelier").value = button.getAttribute("data-atelier");

    document.getElementById("modal").style.display = "flex";
}

function closeModal(){
    document.getElementById("modal").style.display = "none";
    // Nettoyer proprement sans toucher à id_moniteur ni au champ prénom masqué
    document.querySelectorAll("#modal input[type='text'], #modal input[type='date'], #modal input[type='tel'], #modal input[type='number']").forEach(el => {
        el.value = "";
    });
    document.querySelectorAll("#modal select").forEach(el => {
        el.selectedIndex = 0;
    });
}

function afficher() {
    let input = document.getElementById("search");
    let filter = input.value.toUpperCase();
    let table = document.getElementById("table");
    let tr = table.getElementsByTagName("tr");
    let visibleCount = 0;

    for (let i = 1; i < tr.length; i++) {
        if (tr[i].classList.contains('no-data')) continue;

        let displayRow = false;
        let tds = tr[i].getElementsByTagName("td");
        
        if (tds[0] && tds[4]) {
            let nomText = tds[0].textContent || tds[0].innerText;
            let paroisseText = tds[4].textContent || tds[4].innerText;
            
            if (nomText.toUpperCase().indexOf(filter) > -1 || paroisseText.toUpperCase().indexOf(filter) > -1) {
                displayRow = true;
            }
        }

        if (displayRow) {
            tr[i].style.display = "";
            visibleCount++;
        } else {
            tr[i].style.display = "none";
        }
    }
    document.getElementById("count").innerText = visibleCount + " inscrit(s)";
}

function deleteEnfant(id) {
    if (confirm("Voulez-vous vraiment supprimer cet enfant ?")) {
        window.location.href = "traitement/supprimeE.php?id=" + id;
    }
}