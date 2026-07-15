<?php

use Phinx\Seed\AbstractSeed;

class ActiveMarketsSeeder extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeders is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     */
    public function run(): void
    {
	    $file = fopen(__DIR__ . '/../seed_files/active_markets.csv', 'r');
	    $count = 0;

	   /* $country = DB::table( 'wp_airoom_active_markets');

		echo ($country);*/

	    $data = [];

	    while(($row = fgetcsv($file)) !== false) {
		    if ( $count < 1 ) {
			    $count ++;
			    continue;
		    }

		    $data[] = [
			    'city' => $row[0],
			    'state' => $row[1],
		    ];

		    echo ("\e[91m".$row[0] . " - Location updated\r\n");

	    }

	    fclose($file);
	    $this->table('wp_airoom_active_markets')->insert($data)->save();

    }
}
