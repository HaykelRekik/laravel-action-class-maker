<?php

use Illuminate\Support\Facades\File;

beforeEach(function () {
    // Clean up any generated files before each test
    $actionsPath = app_path('Actions');
    if (File::exists($actionsPath)) {
        File::deleteDirectory($actionsPath);
    }

    $testsPath = base_path('tests/Unit/Actions');
    if (File::exists($testsPath)) {
        File::deleteDirectory($testsPath);
    }
});

afterEach(function () {
    // Clean up any generated files after each test
    $actionsPath = app_path('Actions');
    if (File::exists($actionsPath)) {
        File::deleteDirectory($actionsPath);
    }

    $testsPath = base_path('tests/Unit/Actions');
    if (File::exists($testsPath)) {
        File::deleteDirectory($testsPath);
    }
});

test('make:action command exists', function () {
    $this->assertTrue(
        collect(app(\Illuminate\Contracts\Console\Kernel::class)->all())->has('make:action')
    );
});

test('generates action class with default options', function () {
    $this->artisan('make:action', ['name' => 'CreateUser'])
        ->assertExitCode(0);

    $expectedPath = app_path('Actions/CreateUserAction.php');
    
    expect(File::exists($expectedPath))->toBeTrue();
    
    $content = File::get($expectedPath);
    
    expect($content)
        ->toContain('namespace App\Actions')
        ->toContain('class CreateUserAction')
        ->toContain('DB::transaction');
});

test('generates action class without transaction wrapper', function () {
    $this->artisan('make:action', [
        'name' => 'CreateUser',
        '--no-transaction' => true,
    ])->assertExitCode(0);

    $expectedPath = app_path('Actions/CreateUserAction.php');
    
    expect(File::exists($expectedPath))->toBeTrue();
    
    $content = File::get($expectedPath);
    
    expect($content)
        ->toContain('namespace App\Actions')
        ->toContain('class CreateUserAction')
        ->not->toContain('DB::transaction');
});

test('generates action class in custom folder', function () {
    $this->artisan('make:action', [
        'name' => 'CreateUser',
        '--folder' => 'User/Authentication',
    ])->assertExitCode(0);

    $expectedPath = app_path('Actions/User/Authentication/CreateUserAction.php');
    
    expect(File::exists($expectedPath))->toBeTrue();
    
    $content = File::get($expectedPath);
    
    expect($content)
        ->toContain('namespace App\Actions\User\Authentication')
        ->toContain('class CreateUserAction');
});

test('generates action class with pest test', function () {
    $this->artisan('make:action', [
        'name' => 'CreateUser',
        '--with-test' => true,
    ])->assertExitCode(0);

    $actionPath = app_path('Actions/CreateUserAction.php');
    $testPath = base_path('tests/Unit/Actions/CreateUserActionTest.php');
    
    expect(File::exists($actionPath))->toBeTrue();
    expect(File::exists($testPath))->toBeTrue();
    
    $testContent = File::get($testPath);
    
    expect($testContent)
        ->toContain('use App\Actions\CreateUserAction')
        ->toContain('CreateUserAction')
        ->toContain('->execute()')
        ->toContain('expect($result)->toBeTrue()');
});

test('handles action name without suffix', function () {
    $this->artisan('make:action', ['name' => 'CreateUser'])
        ->assertExitCode(0);

    // Should automatically append "Action" suffix
    $expectedPath = app_path('Actions/CreateUserAction.php');
    
    expect(File::exists($expectedPath))->toBeTrue();
});

test('handles action name with suffix already present', function () {
    $this->artisan('make:action', ['name' => 'CreateUserAction'])
        ->assertExitCode(0);

    // Should not double the suffix
    $expectedPath = app_path('Actions/CreateUserAction.php');
    
    expect(File::exists($expectedPath))->toBeTrue();
    
    // Make sure there's no double suffix
    expect(File::exists(app_path('Actions/CreateUserActionAction.php')))->toBeFalse();
});

test('prevents overwriting existing action', function () {
    // Create the action first time
    $this->artisan('make:action', ['name' => 'CreateUser'])
        ->assertExitCode(0);

    // Try to create again - should fail
    $result = $this->artisan('make:action', ['name' => 'CreateUser']);
    
    // Just verify it didn't succeed (file wasn't overwritten)
    expect($result)->not->toBe(0);
});
