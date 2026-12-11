<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Enums\TenantExamples;
use App\Validators\DocumentValidatorFactory;
use App\Services\ExecutionService;
use App\DTO\DocumentDTO;

$tenantId = isset($argv[1]) ? (int)$argv[1] : 1;
$document = new DocumentDTO(
    id: 10,
    tenantId: $tenantId,
    content: 'Buy cheap spa now spam',
    metadata: ['keyword' => 'Important', 'type' => 'Ads'],
);
$rules = TenantExamples::tryFrom($document->tenantId)?->getDemoData() ?? [];


$errors = [];


$validators = new DocumentValidatorFactory($rules);

try {
    $executor = new ExecutionService($validators->build());
} catch (\InvalidArgumentException $e) {
    echo "Configuration error: {$e->getMessage()}\n";
    exit(1);
}

$result = $executor->execute($document);

if ($result->isValid()) {
    echo "Document {$document->id} is valid\n";
} else {
    echo "Document {$document->id} is invalid:\n";
    foreach ($result->errors as $error) {
        echo " - {$error}\n";
    }
}



