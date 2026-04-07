<?php

require __DIR__ . '/vendor/autoload.php';

use Filament\Pages\Page;
use App\Filament\Pages\Pos;

$refPage = new ReflectionProperty(Page::class, 'navigationGroup');
$refPos = new ReflectionProperty(Pos::class, 'navigationGroup');

echo "Parent Type: " . $refPage->getType() . "\n";
echo "Child Type:  " . $refPos->getType() . "\n";

$refPageIcon = new ReflectionProperty(Page::class, 'navigationIcon');
$refPosIcon = new ReflectionProperty(Pos::class, 'navigationIcon');

echo "Parent Icon Type: " . $refPageIcon->getType() . "\n";
echo "Child Icon Type:  " . $refPosIcon->getType() . "\n";
