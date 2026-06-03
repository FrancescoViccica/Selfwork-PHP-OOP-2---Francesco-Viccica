<!-- SELFWORK PHP OOP 2 -->

<!-- 
Utilizza i principi di OOP ed Ereditarieta' per creare una struttura a classi come la seguente:
+-|Continent
+-----------|Country
+--------------------|Region
+---------------------------|Province
+------------------------------------|City
+------------------------------------------|Street

Ogni classe avra' un attributo public del tipo:
$nameContinent:
$nameCountry;
$nameRegion;
$nameProvince;
$nameCity;
$nameStreet;

La prima classe genitore avra' la seguente struttura:
class Continent
{
  public $nameContinent;
  
  public function __construct($continent)
  {
    $this->nameContinent = $continent;
  }
  
}

Istanzia un nuovo oggetto $myLocation, per poi richiamare un metodo chiamato getMyCurrentLocation() che stampi a schermo la seguente frase: “Mi trovo in Europa, Italia, Puglia, Ba, Bari, Strada San Giorgio Martire 2D“ -->

<?php


// Costruiamo la calsse genitore

class Continent {
    public $nameContinent;

    public function __construct($continent){
        $this->nameContinent = $continent;
    }
}

// Creaiamo la calsse figlia Country

class Country extends Continent{
    public $nameCountry;

    public function __construct($continent, $country){
        parent::__construct($continent);
        $this->nameCountry = $country;

    }
}

    // Creaiamo la classe figlia Region

    class Region extends Country{
    public $nameRegion;

    public function __construct($continent, $country, $region){
        parent::__construct($continent, $country);

        $this->nameRegion = $region;

    }
    }
    // Creaimo classe figlia Province

    class Province extends Region{
        public $nameProvince;

        public function __construct($continent, $country, $region, $province){
            parent::__construct($continent, $country,$region);
            $this->nameProvince = $province; 
        }
    }

    // Creaimo classe figlia City


    class City extends Province{
        public $nameCity;

        public function __construct($continent, $country, $region, $province, $city){
            parent::__construct($continent, $country,$region, $province);
            $this->nameCity = $city; 
        }
    }


    // Creaimo classe figlia Street

    class Street extends City{
        public $nameStreet;

        public function __construct($continent, $country, $region, $province, $city, $street){
            parent::__construct($continent, $country, $region, $province, $city, $street);
            $this->nameStreet = $street; 
            }

            // Creiamo la funzione per il nostro oggetto myLocation
            
        public function getMyCurrentLocation(){
            echo "Mi trovo in $this->nameContinent, $this->nameCountry, $this->nameRegion, $this->nameProvince, $this->nameCity, $this->nameStreet , ciao a tutti! ";
        }
    }


    // Creiamo l'oggetto myLocation e richiamamo la funzione

    $myLocation = new Street ('Europa', 'Italia', 'Emilia', 'Bologna', 'Bologna', 'Viale Alberato' );

    $myLocation->getMyCurrentLocation();





