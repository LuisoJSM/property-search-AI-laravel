<?php

namespace App\Console\Commands;

use App\Services\DatabaseAssistant;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;

class AskDatabase extends Command
{
    protected $signature = 'db:ask {question?}';

    protected $description = 'Ask a natural language question to your database';

    public function handle(DatabaseAssistant $dbAssistant): int
    {
        $question = $this->argument('question');

        if (!$question) {
            $question = $this->ask('¿Qué te gustaría saber sobre tu base de datos?');
        }

        $this->line("Preguntando: $question");
        $this->newLine();

        $startTime = microtime(true);

        $result = $dbAssistant->ask($question);

        $endTime = microtime(true);
        $executionTime = round($endTime - $startTime, 2);

        $this->line('Consulta SQL generada:');
        $this->line($result['sql_query']);
        $this->newLine();

        $this->line('Resultados:');

        // Convert to JSON to ensure correct UTF-8 encoding
        $jsonResult = json_encode($result['results'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        // Print result
        echo $jsonResult . PHP_EOL;

        $this->line("Consulta ejecutada en $executionTime segundos");

        return CommandAlias::SUCCESS;
    }
}
