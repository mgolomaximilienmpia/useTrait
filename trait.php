<?


trait calcolator{

    public function sum($a, $b) {
        return $a + $b;
    }
    
    public function sub($a, $b) {
        return $a - $b;
    }
    
    public function mul($a, $b) {
        return $a * $b;
    }
    
    public function div($a, $b) {
        return $a / $b;
    }
    
    public function sqr($a){
        return sqrt($a);
    }
    
}

class rectangle{

    use calcolator;
    public $base;
    public $height;



    public function __construct($b, $h){
        $this->base = $b;
        $this->height = $h;
    }

    public function getsurfaceArea(){
        return $this->mul($this->base, $this->height);
    }

    public function getperimeter(){

        $sum= $this->sum($this->base, $this->height);
        $result = $this->mul($sum, 2);
        return $result;
        
    }

    public function getdiagonal(){

        $basesquare = $this->base**2;
        $heightsquare = $this->base**2;

        $sum = $this->sum($basesquare, $heightsquare);
        $result = $this->sqr($sum);
        return $result;

    }
}




$rectangolo = new rectangle(5,2);
echo $rectangolo-> getsurfaceArea() . "\n";
echo $rectangolo-> getperimeter() ."\n"; 
echo $rectangolo-> getdiagonal() ."\n";






?>