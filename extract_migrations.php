<?php
$files = glob(__DIR__ . '/database/migrations/*.php');
$output = "# Database Schema Documentation\n\nThis document contains the schema definitions extracted from the migration files.\n\n";

foreach ($files as $file) {
    $content = file_get_contents($file);
    if (preg_match("/Schema::create\('([^']+)',\s*function\s*\(([^)]+)\)\s*\{([^}]+)\}\);/s", $content, $matches)) {
        $tableName = $matches[1];
        $schemaContent = trim($matches[3]);
        
        $output .= "## Table: `{$tableName}`\n\n";
        $output .= "File: `" . basename($file) . "`\n\n";
        $output .= "### Columns\n\n";
        $output .= "```php\n{$schemaContent}\n```\n\n";
        $output .= "### Comments\n\n";
        $output .= "> Please add comments here for the `{$tableName}` schema.\n\n";
        $output .= "---\n\n";
    }
}

file_put_contents(__DIR__ . '/database_schema.md', $output);
echo "Written to database_schema.md\n";
