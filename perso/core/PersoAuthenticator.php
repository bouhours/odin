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
use Override;

/**
 * Authenticates a user through the parent CAS authenticator and validates that
 * the authenticated account can be resolved to a valid ENS identifier.
 *
 * The authentication fails when the parent authenticator fails or when no valid
 * ENS identifier is found for the authenticated user.
 */
class PersoAuthenticator extends UcaAuthenticator
{

    /**
     * Authenticates the current user and resolves the associated ENS identifier.
     *
     * @return array|false Authentication result data on success, or false if authentication or identification fails.
     */
    #[Override]
    public function authenticate(): array|false
    {
        $casResult = parent::authenticate();
        if ($casResult === false) {
            return false;
        }
        define("CURRENT_ID", parent::identification($casResult["user"])["ENS_ID"]??-2);
        return CURRENT_ID==-2?false:$casResult;
    }
}
