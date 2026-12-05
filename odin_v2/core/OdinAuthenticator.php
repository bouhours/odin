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
use Override;

/**
 * Provides an abstract authentication adapter for Odin authorization data.
 *
 * Handles identity lookup, registration checks, administrator status detection,
 * and persistence of selected authenticated user attributes into the session.
 */
abstract class OdinAuthenticator extends Authenticator
{

    /**
     * Determines whether the current identity has administrator privileges.
     *
     * @return bool True when the current identity is marked as an administrator, false otherwise.
     */
    #[Override]
    public function isAdmin(): bool
    {
        return new Autorisations()->getIdentite()['AUTH_IS_ADMIN']??false === true;
    }


    /**
     * Determines whether an identity is currently registered.
     *
     * @return bool True when an identity is available, false otherwise.
     */
    #[Override]
    public function isRegistered(): bool
    {
        return !empty(new Autorisations()->getIdentite());
    }

    /**
     * Identifies the authorization data associated with the given unique identifier.
     *
     * @param string $uid Unique identifier used for identification.
     * @return array|false Authorization data as an array, or false if identification fails.
     */
    public function identification(string $uid): array|false
    {
        return new Autorisations()->identifier($uid);
    }


    /**
     * Stores authenticated user identity attributes in the session.
     *
     * @param array $data User data containing an attributes array with identity, contact, network, and affiliation values.
     * @return void
     */
    #[Override]
    public function saveAsSession(array $data): void
    {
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
