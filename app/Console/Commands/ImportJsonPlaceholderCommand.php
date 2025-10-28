<?php

namespace App\Console\Commands;

use App\Components\importDataClieent;
use Illuminate\Console\Command;

class ImportJsonPlaceholderCommand extends Command
{
    protected $signature = 'app:import-json-placeholder-command';

    protected $description = 'Get data from json-placeholder';

    public function handle()
    {
      $import= new importDataClieent();
      $response = $import->client->request('GET', 'posts');
        // Получаем сразу как массив
        $data = json_decode($response->getBody(), true);

        dd($data);
    }
}
