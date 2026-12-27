<?php

declare(strict_types=1);

/**
 * Composer bootstrap guard — per-module copy template for ksf_FA_Lead.
 *
 * @since 1.0.11
 */

namespace ksfraser\FrontAccounting\Lead\Utils;

$ksfModuleComposerDepsNamespace = __NAMESPACE__;
$ksfModuleComposerDepsClass = 'ComposerDependencies';
$ksfModuleComposerDepsSentinel = 'KSF_FA_COMPOSER_DEPENDENCIES_' . md5($ksfModuleComposerDepsNamespace);
$ksfModuleComposerDepsWasDeclared = class_exists($ksfModuleComposerDepsNamespace . '\\' . $ksfModuleComposerDepsClass, false);

if (!defined($ksfModuleComposerDepsSentinel) && !$ksfModuleComposerDepsWasDeclared) {
    define($ksfModuleComposerDepsSentinel, true);

    if ($ksfModuleComposerDepsNamespace === 'ksfraser\FrontAccounting\Common\Utils' && !defined('KSF_FA_COMMON_COMPOSER_DEPENDENCIES_DECLARED')) {
        define('KSF_FA_COMMON_COMPOSER_DEPENDENCIES_DECLARED', true);
    }

    final class ComposerDependencies
    {
        public static function ensure(string $moduleDir): bool
        {
            $autoloadPath = $moduleDir . '/vendor/autoload.php';
            if (file_exists($autoloadPath)) {
                return true;
            }

            $composerPath = $moduleDir . '/composer.json';
            if (!file_exists($composerPath)) {
                return false;
            }

            chdir($moduleDir);
            $output = [];
            $returnCode = 0;
            exec('composer install --no-dev --no-interaction --prefer-dist 2>&1', $output, $returnCode);
            if ($returnCode !== 0) {
                if (function_exists('hook_invoke_all')) {
                    $payload = [
                        'module' => 'ksf_FA_Lead',
                        'level' => 'error',
                        'message' => 'composer install failed',
                        'context' => ['output' => implode("\n", $output)],
                    ];
                    hook_invoke_all('ksf_log', $payload);
                }
            }

            return file_exists($autoloadPath);
        }
    }
}
