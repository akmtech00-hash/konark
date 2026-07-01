$project = \App\Models\Project::firstOrCreate(
    ['name' => 'Self Test'],
    ['storage_path' => base_path(), 'type' => 'local']
);

$service = new \App\Services\ProjectContextService();
$context = $service->getContext($project, 'ProjectContextService extractKeywords getContext');

echo "Context Length: " . strlen($context) . "\n";
echo substr($context, 0, 500) . "...\n";
