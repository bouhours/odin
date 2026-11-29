<?php
/*
 * Author: Cédric BOUHOURS
 * This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 * Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 * NonCommercial — You may not use the material for commercial purposes.
 * NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 * No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace perso\core;

use odin_v2\core\UcaAuthenticator;

class PersoAuthenticator extends UcaAuthenticator
{

    public function authenticate(): array|false
    {
        $casResult = parent::authenticate();
        if ($casResult === false) {
            return false;
        }
        $odinResult = parent::identification($casResult["user"]);
        foreach ($odinResult as $user) {
            define("CURRENT_ID", $user["ENS_ID"]);
            return $casResult;
        }
        define("CURRENT_ID", -2);
        return false;
    }
}
