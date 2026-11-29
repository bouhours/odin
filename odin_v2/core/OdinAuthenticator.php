<?php
/*
 * Author: Cédric BOUHOURS
 * This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 * Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 * NonCommercial — You may not use the material for commercial purposes.
 * NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 * No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace odin_v2\core;

use bfmw\core\Authenticator;
use odin_v2\repository\Autorisations;

abstract class OdinAuthenticator extends Authenticator
{
    public function isAdmin(): bool
    {
        foreach (new Autorisations()->getIdentite() as $auth) {
            return $auth['AUTH_IS_ADMIN'] === true;
        }
    }

    public function isRegistered(): bool
    {
        return true;
    }

    public function identification(string $uid): array|false
    {
        return new Autorisations()->identifier($uid);
    }


    public function saveAsSession(array $data): void
    {
        parent::saveAsSession($data);
        $_SESSION["WHOAMI"]["LOGIN"] = $data['attributes']['uid'];
        $_SESSION["WHOAMI"]["CLIENT_IP"] = $data['attributes']['clientIpAddress'];
        $_SESSION["WHOAMI"]["EMPLOYEE_ID"] = $data['attributes']['supannEmpId'];
        $_SESSION["WHOAMI"]["MAIL"] = $data['attributes']['mail'];
        $_SESSION["WHOAMI"]["PRENOM"] = $data['attributes']['givenName'];
        $_SESSION["WHOAMI"]["NOM_COMPLET"] = $data['attributes']['cn'];
        $_SESSION["WHOAMI"]["NOM_FAMILLE"] = $data['attributes']['sn'];
        $_SESSION["WHOAMI"]["AFFILIATION"] = $data['attributes']['eduPersonPrimaryAffiliation'];
    }


}
