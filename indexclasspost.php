<?php


abstract class Categoria {
    abstract public function getmycategory();
}


class Attualita extends Categoria {
    public function getmycategory() {
        return "Attualità";
    }
}

class Gossip extends Categoria {
    public function getmycategory() {
        return "Gossip";
    }
}

class Storia extends Categoria {
    public function getmycategory() {
        return "Storia";
    }
}

class Sport extends Categoria {
    public function getmycategory() {
        return "Sport";
    }
}


class Post {
    public $titolo;
    public $categoria;
    public $tag;

    
    public function __construct($titolo, categoria $categoria, $tag = []) {
        $this->titolo = $titolo;
        $this->categoria = $categoria;
        $this->tag = $tag;
    }

   
    public function mostraArticolo() {
        echo "Titolo: {$this->titolo}\n";
        echo "Categoria: " . $this->categoria->getmycategory() . "\n";
        echo "Tag: " . implode(", ", $this->tag) . "\n";
        echo "------------------------------\n";
    }
}


$post1 = new Post("Scalea va a fuoco causa Napoletani inferociti", new attualità(), ["AI", "Tecnologia", "Futuro"]);
$post2 = new Post("Ultimi pettegolezzi su Anna frank", new gossip(), ["Celebrità", "Intrattenimento"]);
$post3 = new Post("Sinner vs Batman", new sport(), ["Tennis?", "Serie DC", "Sport Aereo"]);


$post1->mostraArticolo();
$post2->mostraArticolo();
$post3->mostraArticolo();

?>