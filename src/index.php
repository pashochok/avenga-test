<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Enums\TenantExamples;
use App\Validators\DocumentValidatorFactory;
use App\Services\ExecutionService;
use App\DTO\DocumentDTO;

$document = new DocumentDTO(
    id: 10,
    tenantId: 10,
    content: 'Buy cheap spa now',
    metadata: ['keyword' => 'Important', 'type' => 'Ads'],
);
$rules = TenantExamples::tryFrom($document->tenantId)?->getDemoData()??[];


$errors = [];


$validators = new DocumentValidatorFactory($rules);
$executor = new ExecutionService($validators->build());
$result = $executor->execute($document);

if ($result->isValid()) {
    echo "Document {$document->id} is valid\n";
} else {
    echo "Document {$document->id} is invalid:\n";
    foreach ($result->errors as $error) {
        echo " - {$error}\n";
    }
}



