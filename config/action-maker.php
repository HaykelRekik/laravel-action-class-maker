<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Action Namespace
    |--------------------------------------------------------------------------
    |
    | This value sets the default folder (sub-namespace) where your Action
    | classes will be generated relative to the app root.
    | Default: 'Actions' (e.g., App\Actions)
    |
    */
    "namespace" => "Actions",

    /*
    |--------------------------------------------------------------------------
    | Action Class Suffix
    |--------------------------------------------------------------------------
    |
    | The suffix to append to the class name automatically.
    | Example: If set to 'Action' and you run 'make:action CreateUser',
    | the class will be named 'CreateUserAction'.
    | Set to null or empty string to disable.
    |
    */
    "class_suffix" => "Action",

    /*
    |--------------------------------------------------------------------------
    | Database Transactions
    |--------------------------------------------------------------------------
    |
    | If set to true, the generated Action class will automatically wrap
    | the logic inside a DB::transaction block.
    |
    */
    "use_transactions" => true,

    /*
    |--------------------------------------------------------------------------
    | Generate Tests
    |--------------------------------------------------------------------------
    |
    | If set to true, a Pest unit test will be generated automatically for
    | every Action created. You can still use the --with-test flag to force
    | generation if this is set to false.
    |
    */
    'generate_tests' => false,
];
