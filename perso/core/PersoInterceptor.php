<?php
/*
 *  Author: Cédric BOUHOURS
 *  This code is provided under the terms of the Creative Commons Attribution-NonCommercial-NoDerivatives 4.0 International License.
 *  Attribution — You must give appropriate credit, provide a link to the license, and indicate if changes were made. You may do so in any reasonable manner, but not in any way that suggests the licensor endorses you or your use.
 *  NonCommercial — You may not use the material for commercial purposes.
 *  NoDerivatives — If you remix, transform, or build upon the material, you may not distribute the modified material.
 *  No additional restrictions — You may not apply legal terms or technological measures that legally restrict others from doing anything the license permits.
 */

namespace perso\core;

use bfmw\core\Interceptor;
use bfmw\core\ParametersEncoder;
use odin_v2\repository\Enseignants;
use Override;

/**
 * Intercepts application requests before normal routing and handles asynchronous
 * binding operations for personalized request processing.
 */
class PersoInterceptor extends Interceptor
{
    /**
     * Handles regular POST requests before page routing.
     *
     * @return bool True when the request has been fully handled.
     */
    #[Override]
    function frontInterceptor(): bool
    {
        $route = $_GET['bfmw_orig_p'] ?? null;
        switch ($route) {
            case 'Forms':
                break;
        }

        return false;
    }

    /**
     * Handles asynchronous parameter-binding requests.
     *
     * @return bool True when the binding response was sent.
     */
    #[Override]
    function bindingInterceptor(): bool
    {
        $bindingInProgress = $_POST['bfmw_orig_bind'] ?? null;
        if ($bindingInProgress === "doing") {
            $parameters = new ParametersEncoder()->getParams($_POST['bfmw_orig_encoded_parameters']) ?? null;
            $parameters["value"] = $_POST['bfmw_orig_binding_value'];
            $parameters["value_num"] = $_POST['bfmw_num_binding_value'];
            switch ($parameters['tag']) {
                case "ens_modification" :
                    parent::sendBindingResponse(new Enseignants()->bindEnseignant($parameters));
                    break;
            }
            return true;
        }

        return false;
    }

}
