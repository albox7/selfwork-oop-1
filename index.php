<?php

class Company {

	// Attributi pubblici
	public $name;
	public $location;
	public $tot_employees = 0;

	// Attributi privati
	private $spese_istanza = []; // Spese di ogni istanza
	private static $all_companies = []; // Tuttle le istanze della classe

    // Costruttore
	public function __construct($_name , $_location , $_tot_employees) {
		$this->name = $_name;
		$this->location = $_location;
		$this->tot_employees = $_tot_employees;
		self::$all_companies[] = $this;
	}

	// Restituisce un messaggio in base al numero di dipendenti
		public function getMessage () {
		if ( $this->tot_employees > 0 ) {
			return "\nL'ufficio $this->name con sede in $this->location ha ben $this->tot_employees dipendenti. \n\n";
		} else {
		return "\nL'ufficio $this->name con sede in $this->location non ha dipendenti. \n\n";
		}
	}


	// Costi per azienda
	public function annualCosts(...$spese) {

		// Memorizza le spese nell'istanza
		foreach($spese as $n) {
			$this->spese_istanza[] = $n;
		}
		// Restituisce la somma delle spese che vengono passate
		return array_sum($spese);
	}


	// Costi per tutte le istanze create
	public static function globalCompaniesCosts() {
		
		$total = 0;

		foreach (self::$all_companies as $company) {
			// Passa tutte le spese accumulate da annualCosts()
			$total += $company->annualCosts(...$company->spese_istanza);
		}

		return $total;
	}

}


// Crea 5 istanze della classe Company √
$patagonia = new Company("Patagonia BC" , "Ventura, California - USA", 1000);
$black_diamond = new Company("Black Diamond Equipment, Ltd." , "Lake City, Utah - USA", 500);
$montura = new Company("Montura S.r.l." , "Zané, Vicenza - Italy", 500);
$taal = new Company("TAAL S.r.l." , "Rome - Italy", 200);
$aulab = new Company("Aulab S.r.l." , "Bari - Italy", 50);



// Invocazione del metodo relativo al numero dei dipendenti √
echo $aulab->getMessage();



// Somma delle spese annue per azienda √
$totale_spese_patagonia = $patagonia->annualCosts(1100, 1200, 1300);
$totale_spese_black_diamond = $black_diamond->annualCosts(800, 900, 1000);
$totale_spese_montura = $montura->annualCosts(500, 600, 700);
$totale_spese_taal = $taal->annualCosts(200, 300, 400);
$totale_spese_aulab = $aulab->annualCosts(100, 200, 300);

echo "$patagonia->name spese annue: $totale_spese_patagonia € \n";
echo "$black_diamond->name spese annue: $totale_spese_black_diamond € \n";
echo "$montura->name spese annue: $totale_spese_montura € \n";
echo "$taal->name spese annue: $totale_spese_taal € \n";
echo "$aulab->name spese annue: $totale_spese_aulab € \n\n";



// Restituisce il totale delle spese di tutte le istanze di Company √
echo "Il totale delle spese di tutte le aziende è di " . Company::globalCompaniesCosts() . " € \n\n";


