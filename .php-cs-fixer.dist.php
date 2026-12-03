<?php

$finder = PhpCsFixer\Finder::create()->in([__DIR__.'/app', __DIR__.'/routes', __DIR__.'/tests', __DIR__.'/public', __DIR__.'/bootstrap'])->exclude('cache');

return (new PhpCsFixer\Config())->setRules(['@PSR12' => true])->setFinder($finder);
