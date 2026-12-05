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


use bfmw\core\SimpleCAS;
use Exception;

/**
 * Authenticates users via the UCA CAS server, with a development fallback.
 */
class UcaAuthenticator extends OdinAuthenticator
{

    /**
     * Authenticates against the UCA CAS server or falls back to a local user
     * when running in a development environment.
     *
     * @return array|false An array containing the CAS login on success, false on failure.
     */
    public function authenticate(): array|false
    {
        if ($_SERVER['SERVER_NAME'] !== getenv("LOCALHOST")) {
            $cas_host = 'ent.uca.fr';
            $cas_context = '/cas';
            $cas_port = 443;
            $serviceUrl = getenv("APP_URL");

            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (isset($_SESSION['bfmw_cas_auth_result']) && is_array($_SESSION['bfmw_cas_auth_result'])) {
                $casUser = $_SESSION['bfmw_cas_auth_result'];
                unset($_SESSION['bfmw_cas_auth_result']);
                unset($_SESSION['WHOAMI']);
            } else {
                try {
                    $casUser = new SimpleCAS()->authenticate(
                        $cas_host,
                        $cas_port,
                        $cas_context,
                        $serviceUrl,
                        false
                    );

                } catch (Exception $e) {
                    return false;
                }
            }
        } else {
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            $casUser['user'] = getenv("USER_DEV");
            $casUser['attributes']['uid'] = getenv("USER_DEV");
            $casUser['attributes']['clientIpAddress'] = "DEV";
            $casUser['attributes']['supannEmpId'] = "DEV";
            $casUser['attributes']['mail'] = "DEV";
            $casUser['attributes']['givenName'] = "DEV";
            $casUser['attributes']['cn'] = "DEV";
            $casUser['attributes']['sn'] = "DEV";
            $casUser['attributes']['eduPersonPrimaryAffiliation'] = "DEV";
        }

        return $casUser;
    }
}
