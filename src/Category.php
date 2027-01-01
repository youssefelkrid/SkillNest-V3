<?php 
class Category {
    private string $name ;
    private int $id ;
    private string $description ;

     public function __construct(string $name ,int $id ,string $description){
        $this-> name = $name ;
        $this-> id = $id ;
        $this-> description = $description;
     }
    public function  afficher(): string {
         return "$this->name : $this->id : $this->description " ;
    }


}

 class Coursees {

    private int $id;
    private string $titre;
    private string $description;
    private string $formateur;
    private string $niveau;
    private string $langue;
    private float $duree_heures;
    private float $prix;
    private float $note;
    private int $nombre_inscrite;
    private string $statut;
    private DateTime $date_publication;
    private int $category_id;

    public function __construct(
        int $id,
        string $titre,
        string $description,
        string $formateur,
        string $niveau,
        string $langue,
        float $duree_heures,
        float $prix,
        float $note,
        int $nombre_inscrite,
        string $statut,
        DateTime $date_publication,
        int $category_id
    ) {
        $this->id = $id;
        $this->titre = $titre;
        $this->description = $description;
        $this->formateur = $formateur;
        $this->niveau = $niveau;
        $this->langue = $langue;
        $this->duree_heures = $duree_heures;
        $this->prix = $prix;
        $this->note = $note;
        $this->nombre_inscrite = $nombre_inscrite;
        $this->statut = $statut;
        $this->date_publication = $date_publication;
        $this->category_id = $category_id;
    }
   public function isFree(): bool {
    return $this->prix == 0;
}
public function getFormattedPrice(): string {

    if ($this->isFree()) {
        return "Gratuit";
    } else {
        return number_format($this->prix, 2) . " DH";
    }

}
}

?>