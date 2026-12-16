<?php
/*
 *  Author: Cédric BOUHOURS
 *  This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 *  Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 *  NonCommercial — You may not use the material for commercial purposes.
 *  NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 *  No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace install\core;

use bfmw\core\Interceptor;
use bfmw\core\ParametersEncoder;
use Exception;
use install\Install;
use InvalidArgumentException;
use odin_v2\repository\Enseignants;
use Override;
use RuntimeException;

class InstallInterceptor extends Interceptor
{
    #[Override]
    function frontInterceptor(): bool
    {
        $route = $_GET['bfmw_orig_p'] ?? null;
        switch ($route) {
            case 'Accueil':
                if ($_POST['bfmw_orig_csrf_id'] ?? '' === 'nextStep') {
                    $_GET['Step'] = new ParametersEncoder()->getParams($_POST['bfmw_orig_encoded_parameters'])['step']??0;
                    if ($_GET['Step'] == 2) {
                        $accessBase = Install::$dataHelpers;
                        assert($accessBase instanceof InstallDB);
                        try {
                            new SystemInitialisation()->initializeSystem($accessBase, $_POST);
                            $_GET['Step'] = 3;
                        } catch(InvalidArgumentException $e) {
                            $_GET['Step'] = 1;
                            Install::$globalHelpers->makeMessage("error","Erreur de connexion à la base de données",$e->getMessage());
                            return false;
                        } catch(RuntimeException $e) {
                            $_GET['Step'] = 1;
                            Install::$globalHelpers->makeMessage("error","Erreur de création du fichier",$e->getMessage());
                            return false;
                        } catch(Exception $e) {
                            $_GET['Step'] = 1;
                            Install::$globalHelpers->makeMessage("error","Erreur générale",$e->getMessage());
                            return false;
                        }
                    }
                    return false;
                }
                break;
        }

        return false;
    }

    #[Override]
    function bindingInterceptor(): bool
    {
        $bindingInProgress = $_POST['bfmw_orig_bind'] ?? null;
        if ($bindingInProgress === "doing") {
            return true;
        }

        return false;
    }

}
