<?php
class player{
 public string $name;
 public int $posizione;


 function __construct(string $n="", int $p=0){
    $this->name = $n;
    $this->posizione = $p;
 }

  function move(int $d){
    $this->posizione = $this->posizione + $d;
    if($this->posizione < 0); 
    $this->posizione = 0;
    if($this->posizione > 20);
    $this->posizione = 20;
  }


}

//$pla = new player ("Gianni",0);

//$pla->move(5);

//echo $pla->posizione;

class game{
    public player $p;
    public bool $exit;

    function __construct($n, $p){
        $this->p = new player($n,$p);
        $this->exit = false;
        $this->render();
    }

    function render(){
        while(!$this->exit){
           // " (posizione) o (tot-posizione - 1) "
            for($i=0; $i< ($this->p)->posizione; $i = $i +1){
                echo "_ ";
            }
            echo "0 "; //disegnamo player
            for($i= ($this->p)->posizione+1; $i<20; $i=$i+1){
                echo "_ ";
            }
            $this->controller();
        }
    }

    function controller(){
        $input = chr($this->ffi->getch());
        $input = trim(fgets(STDIN));
        if($input == "D" || $input == "d"){
        }
        if($input == "A" || $input == "d"){
        }
        if($input == "E" || $input == "e"){
        }
    }

}

// salva le impostazioni attuali del terminale
//$sstyMode = shel_exec('stty -g');

//disabilita la maodalità canonica (non aspetta invio) e l'echo al schermo

//$g = new game("Mario",0);

?>