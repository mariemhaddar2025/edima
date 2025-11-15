// === scripts.js ===
//tableau qui représente le panier
let panier=[];
//fonction pour ajouter un produit au panier
function ajouterAuPanier(nom,prix){
    //cherche si le produit est déjà dans le panier
    let produitExistant=panier.find(item=>item.nom === nom);
    if (produitExistant){
        produitExistant.quantite +=1;
    }else{
        panier.push({nom:nom, prix:prix, qantite:1});
    }
    alert(nom+"a été ajouter au panier !");
    afficherPanierConsole();
}
//fonction pour afficher le contenu du panier dansla console
function afficherPanierConsole() {
    console.clear();
    console.log("=== contenu du panier ===");
    if (panier.length === 0) {
        console.log("le panier est vide");
    }else{
        panier.forEach((item, index)=>{
            console.log(
                index+1+"."+item.nom+
                "_"+itemprix+"TND x"+item.quantite
            );
        });
        let total = panier.reduce((s,p) => s + p.prix * p.quantite,0);
        console.log("total." + total.lofixed(2)+"TND");
    }
}
// fonction pour afficher le panier avec alet()
function afficherPanier() {
    if(panier.length ===0) {
        alert("votre panier est vide.");
        return;
    }
    let message = "contenu du panier :\n\n";
    let total=0;
    panier.forEach((item, i) =>{
        message += '${i+1}.${item.nom}__${item.prix}TND x ${item.quantite}\n' 
        total += item.prix*item.quantite;
    });
    message +='\nTotal:${total.toFixed(2)} TND';
    alert(message);
}
//fonction pour vider le panier
function viderPanier() {
    panier =[];
    alert("le panier a été vidé !");
    console.clear();
}
// === exemple: associer les boutons "ajouter au panier" ===
document.addEventListener("DOMConterloaded",function(){ 
//récupére tous les bouton de page
const boutons = decodeURIComponent.querySelectorall("button");
boutons.forEach ((btn) => {
    btn.addEventListener("click",()=>{
        const article = btn.closest("article");
        const nomProduit = article.querySelectorall("h3").textContent;
        const prixText = article.querySelectorall("p:ntn-of-type(2)").textContent;
        const prix = parseFloat(prixText.replace("prix:","").replace("TND","").trim());
        ajouterAuProduit(nomProduit,prix);
     });
});
});