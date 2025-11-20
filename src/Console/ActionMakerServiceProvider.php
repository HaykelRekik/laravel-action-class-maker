<?php

namespace App\Console\Commands;

use Illuminate\Console\GeneratorCommand;
use Symfony\Component\Console\Input\InputOption;

class MakeActionCommand extends GeneratorCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'make:action';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new Action class';

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = 'Action';

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub()
    {
        return base_path('stubs/action.stub');
    }

    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        $namespace = $rootNamespace . '\Actions';

        if ($this->option('folder')) {
            $folder = str_replace('/', '\\', $this->option('folder'));
            $namespace .= '\\' . trim($folder, '\\');
        }

        return $namespace;
    }

    /**
     * Build the class with the given name.
     *
     * @param  string  $name
     * @return string
     */
    protected function buildClass($name)
    {
        $stub = parent::buildClass($name);

        return $this->replaceTransactionWrapper($stub);
    }

    /**
     * Replace the transaction placeholders based on the option.
     *
     * @param  string  $stub
     * @return string
     */
    protected function replaceTransactionWrapper($stub)
    {
        if ($this->option('no-transaction')) {
            // Remove the transaction start and end markers and the closure
            $stub = str_replace('{{ transaction_start }}', '', $stub);
            $stub = str_replace('{{ transaction_end }}', '', $stub);
            
        } else {
            $transactionStart = 'return DB::transaction(function () {';
            $transactionEnd = '});';

            $stub = str_replace('{{ transaction_start }}', $transactionStart, $stub);
            $stub = str_replace('{{ transaction_end }}', $transactionEnd, $stub);
        }

        return $stub;
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [
            ['folder', null, InputOption::VALUE_OPTIONAL, 'The folder (sub-namespace) to place the action in'],
            ['no-transaction', null, InputOption::VALUE_NONE, 'Do not wrap the execution in a database transaction'],
        ];
    }
}