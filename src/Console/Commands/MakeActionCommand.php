<?php

namespace YourName\ActionMaker\Console\Commands;

use Illuminate\Console\GeneratorCommand;
use Symfony\Component\Console\Input\InputOption;
use Illuminate\Support\Str;

class MakeActionCommand extends GeneratorCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = "make:action";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Create a new Action class with optional transaction wrapping and tests";

    /**
     * The type of class being generated.
     *
     * @var string
     */
    protected $type = "Action";

    /**
     * Execute the console command.
     *
     * @return bool|null
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function handle()
    {
        $result = parent::handle();

        if ($result === false) {
            return false;
        }

        if ($this->option("with-test")) {
            $this->createTest();
        }

        return $result;
    }

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub(): string
    {
        $customStub = base_path("stubs/action.stub");

        return file_exists($customStub)
            ? $customStub
            : __DIR__ . "/../../../stubs/action.stub";
    }

    /**
     * Get the Pest test stub file.
     *
     * @return string
     */
    protected function getPestStub(): string
    {
        $customStub = base_path("stubs/pest.stub");

        return file_exists($customStub)
            ? $customStub
            : __DIR__ . "/../../../stubs/pest.stub";
    }

    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace): string
    {
        $configNamespace = config("action-maker.namespace", "Actions");

        $namespace = $rootNamespace . "\\" . trim($configNamespace, "\\");

        if ($this->option("folder")) {
            $folder = str_replace("/", "\\", (string) $this->option("folder"));
            $namespace .= "\\" . trim($folder, "\\");
        }

        return $namespace;
    }

    /**
     * Get the desired class name from the input.
     * Overrides the parent method to apply the configured suffix.
     *
     * @return string
     */
    protected function getNameInput(): string
    {
        $name = trim($this->argument("name"));
        $suffix = config("action-maker.class_suffix");

        if (!empty($suffix) && !Str::endsWith($name, $suffix)) {
            $name .= $suffix;
        }

        return $name;
    }

    /**
     * Build the class with the given name.
     *
     * @param  string  $name
     * @return string
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    protected function buildClass($name): string
    {
        $stub = parent::buildClass($name);

        return $this->replaceTransactionWrapper($stub);
    }

    /**
     * Replace the transaction placeholders based on configuration and options.
     *
     * @param  string  $stub
     * @return string
     */
    protected function replaceTransactionWrapper(string $stub): string
    {
        $useTransaction = config("action-maker.use_transactions", true);

        if ($this->option("no-transaction")) {
            $useTransaction = false;
        }

        if ($useTransaction) {
            $transactionStart = "return DB::transaction(function () {";
            $transactionEnd = "});";

            $stub = str_replace(
                "{{ transaction_start }}",
                $transactionStart,
                $stub,
            );
            $stub = str_replace(
                "{{ transaction_end }}",
                $transactionEnd,
                $stub,
            );
        } else {
            $stub = str_replace("{{ transaction_start }}", "", $stub);
            $stub = str_replace("{{ transaction_end }}", "", $stub);
        }

        return $stub;
    }

    /**
     * Create a Pest unit test for the action.
     *
     * @return void
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    protected function createTest(): void
    {
        $actionClass = $this->qualifyClass($this->getNameInput());
        $className = class_basename($actionClass);

        $baseNamespace = $this->laravel->getNamespace(); // Usually "App\"
        $relativeNamespace = Str::replaceFirst(
            $baseNamespace,
            "",
            $actionClass,
        );

        $testPath = base_path(
            "tests/Unit/" .
                str_replace("\\", "/", $relativeNamespace) .
                "Test.php",
        );

        $this->makeDirectory($testPath);

        if ($this->files->exists($testPath)) {
            $this->components->error("Test file already exists: {$testPath}");
            return;
        }

        $stub = $this->files->get($this->getPestStub());
        $stub = str_replace(
            [
                "{{ full_action_class }}",
                "{{ action_class }}",
                "{{ action_name }}",
            ],
            [$actionClass, $className, Str::headline($className)],
            $stub,
        );

        $this->files->put($testPath, $stub);

        $this->components->info("Unit test created successfully: {$testPath}");
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions(): array
    {
        return [
            [
                "folder",
                null,
                InputOption::VALUE_OPTIONAL,
                "The folder (sub-namespace) to place the action in",
            ],
            [
                "no-transaction",
                null,
                InputOption::VALUE_NONE,
                "Do not wrap the execution in a database transaction",
            ],
            [
                "with-test",
                null,
                InputOption::VALUE_NONE,
                "Generate a Pest unit test for this action",
            ],
        ];
    }
}
